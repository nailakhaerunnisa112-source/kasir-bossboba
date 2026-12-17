<?php

namespace App\Http\Controllers;

use App\Services\Supabase;
use Illuminate\Http\Request;

class CashierController extends Controller
{
    public function index(Supabase $db)
    {
        $kategori = $db->select('categories', ['select' => 'id,name', 'is_active' => 'is.true', 'deleted_at' => 'is.null', 'order' => 'sort_order.asc,name.asc']);
        $urutan = array_flip(array_column($kategori, 'id'));
        $produk = collect($db->all('products', [
            'select' => 'id,category_id,name,size,price,variants,image_path,art_type,art_color,is_available,track_stock,stock,sort_order',
            'deleted_at' => 'is.null', 'order' => 'sort_order.asc,name.asc,id.asc',
        ]))->filter(fn ($p) => isset($urutan[$p['category_id']]))->sortBy(fn ($p) => $urutan[$p['category_id']])->values();

        return view('kasir.index', ['kategori' => $kategori, 'produk' => $produk, 'toko' => $db->first('store_settings')]);
    }

    /** Browser hanya mengirim ID, varian, dan jumlah. Harga dihitung ulang di database. */
    public function store(Request $request, Supabase $db)
    {
        $d = $request->validate([
            'client_ref' => 'required|uuid',
            'metode' => 'required|in:tunai,qris',
            'uang' => 'nullable|integer|min:0|max:100000000',
            'diskon' => 'nullable|integer|min:0',
            'catatan' => 'nullable|string|max:300',
            'items' => 'required|array|min:1|max:100',
            'items.*.product_id' => 'required|uuid',
            'items.*.quantity' => 'required|integer|min:1|max:999',
            'items.*.variant' => 'nullable|string|max:60',
            'items.*.note' => 'nullable|string|max:200',
        ]);

        return response()->json($db->rpc('create_transaction', [
            'p_client_ref' => $d['client_ref'],
            'p_items' => array_map(fn ($i) => [
                'product_id' => $i['product_id'], 'quantity' => (int) $i['quantity'],
                'variant' => $i['variant'] ?? '', 'note' => $i['note'] ?? '',
            ], array_values($d['items'])),
            'p_method' => $d['metode'],
            'p_cash' => $d['metode'] === 'tunai' ? ($d['uang'] ?? 0) : null,
            'p_discount' => $d['diskon'] ?? 0,
            'p_note' => $d['catatan'] ?? '',
        ]));
    }
}
