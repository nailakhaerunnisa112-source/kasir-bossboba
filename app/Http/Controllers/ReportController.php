<?php

namespace App\Http\Controllers;

use App\Services\Supabase;
use App\Support\Rentang;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request, Supabase $db)
    {
        $r = Rentang::dari($request, '30hari');

        return view('laporan', ['rentang' => $r,
            'lap' => $db->rpc('sales_report', ['p_from' => $r->dari->toDateString(), 'p_to' => $r->sampai->toDateString()])]);
    }

    public function csv(Request $request, Supabase $db)
    {
        $r = Rentang::dari($request, '30hari');
        $data = $db->all('transactions', ['select' => 'trx_number,completed_at,cashier_name,item_count,subtotal,discount,total,payment_method',
            'status' => 'eq.selesai', 'completed_at' => $r->filter(), 'order' => 'completed_at.asc,id.asc']);

        return response()->streamDownload(function () use ($data) {
            $f = fopen('php://output', 'w');
            fwrite($f, "\xEF\xBB\xBF"); // supaya Excel membaca huruf dengan benar
            $tulis = fn (array $b) => fputcsv($f, array_map(
                // Cegah teks yang diawali = + - @ dijalankan sebagai rumus di Excel.
                fn ($v) => is_string($v) && preg_match('/^[=+\-@\t\r]/', $v) ? "'".$v : $v, $b), ';', '"', '');
            $tulis(['Nomor', 'Tanggal', 'Jam', 'Kasir', 'Jumlah item', 'Subtotal', 'Diskon', 'Total', 'Metode']);
            foreach ($data as $t) {
                $tulis([$t['trx_number'], waktu($t['completed_at'], 'Y-m-d'), waktu($t['completed_at'], 'H:i'), $t['cashier_name'], (int) $t['item_count'],
                    (int) $t['subtotal'], (int) $t['discount'], (int) $t['total'], strtoupper($t['payment_method'])]);
            }
            fclose($f);
        }, 'penjualan_'.$r->dari->format('Ymd').'-'.$r->sampai->format('Ymd').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
