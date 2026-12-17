<?php

namespace App\Http\Controllers;

use App\Services\Supabase;
use App\Support\Rentang;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class TransactionController extends Controller
{
    private const KOLOM = 'id,trx_number,cashier_name,status,payment_method,item_count,total,created_at';

    /** Transaksi hari ini + QRIS yang masih menunggu verifikasi (dari hari apa pun). */
    public function today(Request $request, Supabase $db)
    {
        return view('transaksi.hari', [
            'menunggu' => $db->select('transactions', ['select' => self::KOLOM, 'status' => 'eq.menunggu', 'order' => 'created_at.asc', 'limit' => 100]),
            'daftar' => $db->select('transactions', ['select' => self::KOLOM, 'status' => 'neq.menunggu',
                'created_at' => Rentang::dari(new Request)->filter(), 'order' => 'created_at.desc', 'limit' => 200]),
        ]);
    }

    public function index(Request $request, Supabase $db)
    {
        $f = $request->validate([
            'cari' => 'nullable|string|max:40', 'status' => 'nullable|in:menunggu,selesai,batal',
            'metode' => 'nullable|in:tunai,qris', 'page' => 'nullable|integer|min:1|max:100000',
        ]);
        $rentang = Rentang::dari($request, '30hari');
        $q = ['select' => self::KOLOM, 'created_at' => $rentang->filter(), 'order' => 'created_at.desc,id.asc'];
        if ($cari = preg_replace('/[^A-Za-z0-9-]/', '', $f['cari'] ?? '')) {
            $q['trx_number'] = "ilike.*{$cari}*";
        }
        if (! empty($f['status'])) {
            $q['status'] = 'eq.'.$f['status'];
        }
        if (! empty($f['metode'])) {
            $q['payment_method'] = 'eq.'.$f['metode'];
        }
        $hal = (int) ($f['page'] ?? 1);
        [$data, $jumlah] = $db->page('transactions', $q, $hal, 20);

        return view('transaksi.riwayat', ['rentang' => $rentang, 'f' => $f,
            'daftar' => new LengthAwarePaginator($data, $jumlah, 20, $hal, ['path' => route('riwayat'), 'query' => $request->query()])]);
    }

    public function show(string $id, Supabase $db)
    {
        return view('transaksi.detail', ['t' => $this->ambil($db, $id)]);
    }

    public function receipt(string $id, Supabase $db)
    {
        $t = $this->ambil($db, $id);
        abort_if($t['status'] === 'menunggu', 409, 'Pembayaran QRIS belum diverifikasi, jadi struk belum bisa dicetak.');

        return view('transaksi.struk', ['t' => $t, 'toko' => $db->first('store_settings')]);
    }

    public function confirm(Request $request, string $id, Supabase $db)
    {
        $d = $request->validate(['referensi' => 'required|string|max:40']);
        $t = $db->rpc('confirm_qris', ['p_id' => $id, 'p_reference' => $d['referensi']]);

        return $request->expectsJson() ? response()->json($t) : redirect()->route('transaksi.detail', $id)->with('ok', 'Pembayaran QRIS terverifikasi.');
    }

    public function cancel(Request $request, string $id, Supabase $db)
    {
        $d = $request->validate(['alasan' => 'required|string|min:5|max:300']);
        $t = $db->rpc('cancel_transaction', ['p_id' => $id, 'p_reason' => $d['alasan']]);

        return $request->expectsJson() ? response()->json($t) : redirect()->route('transaksi.detail', $id)->with('ok', 'Transaksi dibatalkan.');
    }

    private function ambil(Supabase $db, string $id): array
    {
        $t = $db->first('transactions', ['id' => "eq.{$id}"]);
        abort_if(! $t, 404, 'Transaksi tidak ditemukan.');
        $t['items'] = $db->select('transaction_items', ['transaction_id' => "eq.{$id}", 'order' => 'line_no.asc']);
        $t['payment'] = $db->first('payments', ['transaction_id' => "eq.{$id}"]);

        return $t;
    }
}
