<?php

namespace App\Http\Controllers;

use App\Services\Supabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SettingController extends Controller
{
    public function index(Supabase $db)
    {
        return view('pengaturan', ['s' => $db->first('store_settings')]);
    }

    public function update(Request $request, Supabase $db)
    {
        $d = $request->validate([
            'store_name' => 'required|string|max:80', 'tagline' => 'nullable|string|max:120', 'address' => 'nullable|string|max:250',
            'opening_hours' => 'nullable|string|max:120', 'whatsapp' => ['nullable', 'regex:/^(\+?62|0)8[0-9 \-]{7,15}$/'],
            'instagram' => ['nullable', 'regex:/^@?[A-Za-z0-9._]{1,30}$/'], 'maps_url' => 'nullable|url:https|max:500',
            'receipt_footer' => 'nullable|string|max:200', 'receipt_width' => 'required|in:58,80', 'max_discount_percent' => 'required|integer|min:0|max:100',
            'qris' => 'nullable|file|mimetypes:image/jpeg,image/png,image/webp|max:2048',
        ], ['whatsapp.regex' => 'Nomor WhatsApp harus diawali 08 atau 62.']);
        $s = $db->first('store_settings', ['select' => 'id,qris_image_path']);
        abort_if(! $s, 404, 'Baris pengaturan belum ada. Jalankan 02_data_menu.sql.');

        $wa = preg_replace('/\D/', '', $d['whatsapp'] ?? '');
        $data = [
            'store_name' => $d['store_name'], 'tagline' => $d['tagline'] ?? '', 'address' => $d['address'] ?? '', 'opening_hours' => $d['opening_hours'] ?? '',
            'whatsapp' => str_starts_with($wa, '0') ? '62'.substr($wa, 1) : $wa, 'instagram' => ltrim($d['instagram'] ?? '', '@'), 'maps_url' => $d['maps_url'] ?? '',
            'receipt_footer' => $d['receipt_footer'] ?? '', 'receipt_width' => (int) $d['receipt_width'], 'max_discount_percent' => (int) $d['max_discount_percent'],
            'discount_enabled' => $request->boolean('discount_enabled'), 'landing_enabled' => $request->boolean('landing_enabled'),
        ];
        if ($request->hasFile('qris')) {
            $data['qris_image_path'] = $db->upload($request->file('qris'), 'qris');
        }
        $db->update('store_settings', $s['id'], $data);
        if (isset($data['qris_image_path'])) {
            $db->removeFile($s['qris_image_path']);
        }
        Cache::forget('beranda');

        return back()->with('ok', 'Pengaturan disimpan.');
    }
}
