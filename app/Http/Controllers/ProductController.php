<?php

namespace App\Http\Controllers;

use App\Services\Supabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    public function index(Supabase $db)
    {
        $kategori = $db->select('categories', ['select' => 'id,name', 'deleted_at' => 'is.null', 'order' => 'sort_order.asc,name.asc']);
        $urutan = array_flip(array_column($kategori, 'id'));

        return view('produk', ['kategori' => $kategori,
            'produk' => collect($db->all('products', ['deleted_at' => 'is.null', 'order' => 'sort_order.asc,name.asc,id.asc']))
                ->sortBy(fn ($p) => $urutan[$p['category_id']] ?? 999)->values()]);
    }

    public function store(Request $request, Supabase $db)
    {
        $data = $this->data($request);
        if ($request->hasFile('foto')) {
            $data['image_path'] = $db->upload($request->file('foto'), 'produk');
        }
        $db->insert('products', $data);
        Cache::forget('beranda');

        return redirect()->route('produk')->with('ok', $data['name'].' ditambahkan.');
    }

    public function update(Request $request, string $id, Supabase $db)
    {
        $data = $this->data($request);
        $lama = $db->first('products', ['id' => "eq.{$id}", 'select' => 'image_path']);
        abort_if(! $lama, 404);
        if ($request->hasFile('foto')) {
            $data['image_path'] = $db->upload($request->file('foto'), 'produk');
        } elseif ($request->boolean('hapus_foto')) {
            $data['image_path'] = null;
        }
        $db->update('products', $id, $data);
        if (array_key_exists('image_path', $data)) {
            $db->removeFile($lama['image_path']);
        }
        Cache::forget('beranda');

        return redirect()->route('produk')->with('ok', $data['name'].' disimpan.');
    }

    public function toggle(Request $request, string $id, Supabase $db)
    {
        $p = $db->update('products', $id, ['is_available' => $request->boolean('tersedia')]);
        Cache::forget('beranda');

        return response()->json(['message' => $p['name'].($p['is_available'] ? ' tersedia lagi.' : ' ditandai habis.')]);
    }

    /** Soft delete: produk hilang dari kasir, tapi riwayat transaksi tetap utuh. */
    public function destroy(string $id, Supabase $db)
    {
        $p = $db->update('products', $id, ['deleted_at' => now()->utc()->toIso8601ZuluString()]);
        Cache::forget('beranda');

        return redirect()->route('produk')->with('ok', $p['name'].' dihapus. Riwayat transaksinya tetap ada.');
    }

    private function data(Request $request): array
    {
        $d = $request->validate([
            'name' => 'required|string|max:120', 'category_id' => 'required|uuid', 'description' => 'nullable|string|max:300',
            'size' => 'nullable|string|max:20', 'price' => 'required|integer|min:0|max:10000000',
            'art_type' => 'required|in:cup,boba,cone,snack', 'art_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'sort_order' => 'nullable|integer|min:0|max:9999', 'low_stock' => 'nullable|integer|min:0|max:100000',
            'varian_nama' => 'array|max:12', 'varian_nama.*' => 'nullable|string|max:40',
            'varian_harga' => 'array|max:12', 'varian_harga.*' => 'nullable|integer|min:0|max:10000000',
            'foto' => 'nullable|file|mimetypes:image/jpeg,image/png,image/webp|max:2048|dimensions:max_width=6000,max_height=6000',
        ]);
        $varian = [];
        foreach ($d['varian_nama'] ?? [] as $i => $nama) {
            $nama = trim((string) $nama);
            $harga = $d['varian_harga'][$i] ?? null;
            if ($nama === '' && $harga === null) {
                continue;
            }
            if ($nama === '' || $harga === null) {
                throw ValidationException::withMessages(['varian' => 'Isi nama dan harga untuk setiap varian.']);
            }
            if (isset($varian[strtolower($nama)])) {
                throw ValidationException::withMessages(['varian' => "Varian {$nama} dobel."]);
            }
            $varian[strtolower($nama)] = ['name' => $nama, 'price' => (int) $harga];
        }

        return [
            'name' => trim($d['name']), 'category_id' => $d['category_id'], 'description' => $d['description'] ?? '', 'size' => $d['size'] ?? '',
            'price' => (int) $d['price'], 'variants' => array_values($varian), 'art_type' => $d['art_type'], 'art_color' => $d['art_color'],
            'sort_order' => (int) ($d['sort_order'] ?? 0), 'low_stock' => (int) ($d['low_stock'] ?? 5),
            'is_available' => $request->boolean('is_available'), 'is_featured' => $request->boolean('is_featured'), 'track_stock' => $request->boolean('track_stock'),
        ];
    }
}
