<?php

namespace App\Http\Controllers;

use App\Services\Supabase;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index(Supabase $db)
    {
        return view('stok', [
            'produk' => $db->all('products', ['select' => 'id,name,price,stock,low_stock', 'track_stock' => 'is.true', 'deleted_at' => 'is.null', 'order' => 'stock.asc,name.asc,id.asc']),
            'mutasi' => $db->select('inventory_movements', ['order' => 'created_at.desc', 'limit' => 50]),
        ]);
    }

    public function store(Request $request, Supabase $db)
    {
        $d = $request->validate(['product_id' => 'required|uuid', 'jenis' => 'required|in:masuk,keluar', 'jumlah' => 'required|integer|min:1|max:100000', 'alasan' => 'nullable|string|max:200']);
        $baru = $db->rpc('adjust_stock', ['p_product' => $d['product_id'], 'p_type' => $d['jenis'], 'p_quantity' => (int) $d['jumlah'], 'p_reason' => $d['alasan'] ?? '']);

        return back()->with('ok', "Stok diperbarui. Sekarang {$baru}.");
    }
}
