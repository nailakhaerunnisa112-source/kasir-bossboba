<?php

namespace App\Http\Controllers;

use App\Services\Supabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class CategoryController extends Controller
{
    public function index(Supabase $db)
    {
        return view('kategori', [
            'kategori' => $db->select('categories', ['deleted_at' => 'is.null', 'order' => 'sort_order.asc,name.asc']),
            'jumlah' => array_count_values(array_column($db->all('products', ['select' => 'category_id', 'deleted_at' => 'is.null', 'order' => 'id.asc']), 'category_id')),
        ]);
    }

    public function store(Request $request, Supabase $db)
    {
        $k = $db->insert('categories', $this->data($request));
        Cache::forget('beranda');

        return back()->with('ok', 'Kategori '.$k['name'].' ditambahkan.');
    }

    public function update(Request $request, string $id, Supabase $db)
    {
        $k = $db->update('categories', $id, $this->data($request));
        Cache::forget('beranda');

        return back()->with('ok', 'Kategori '.$k['name'].' disimpan.');
    }

    public function destroy(string $id, Supabase $db)
    {
        if ($db->first('products', ['select' => 'id', 'category_id' => "eq.{$id}", 'deleted_at' => 'is.null'])) {
            return back()->with('error', 'Kategori ini masih punya produk. Pindahkan produknya dulu, atau nonaktifkan saja.');
        }
        $db->update('categories', $id, ['deleted_at' => now()->utc()->toIso8601ZuluString()]);
        Cache::forget('beranda');

        return back()->with('ok', 'Kategori dihapus.');
    }

    private function data(Request $request): array
    {
        $d = $request->validate(['name' => 'required|string|max:60', 'description' => 'nullable|string|max:200', 'sort_order' => 'required|integer|min:0|max:999']);

        return ['name' => trim($d['name']), 'description' => $d['description'] ?? '', 'sort_order' => (int) $d['sort_order'], 'is_active' => $request->boolean('is_active')];
    }
}
