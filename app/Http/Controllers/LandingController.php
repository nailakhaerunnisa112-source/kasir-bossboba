<?php

namespace App\Http\Controllers;

use App\Services\Supabase;
use Illuminate\Support\Facades\Cache;

class LandingController extends Controller
{
    public function index(Supabase $db)
    {
        if (! $db->configured()) {
            return redirect()->route('login');
        }
        $data = Cache::remember('beranda', 60, fn () => [
            'toko' => $db->first('store_settings', ['select' => 'store_name,tagline,address,opening_hours,whatsapp,instagram,maps_url,landing_enabled'], true),
            'kategori' => $db->select('categories', ['select' => 'id,name,description', 'order' => 'sort_order.asc,name.asc'], true),
            'produk' => $db->select('products', ['select' => 'id,category_id,name,description,price,variants,image_path,art_type,art_color,is_available,is_featured', 'order' => 'sort_order.asc,name.asc'], true),
        ]);
        if (! ($data['toko']['landing_enabled'] ?? false)) {
            return redirect()->route('login');
        }

        return view('beranda', $data);
    }

    public function sitemap()
    {
        return response('<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"><url><loc>'.e(route('beranda')).'</loc></url></urlset>', 200, ['Content-Type' => 'application/xml']);
    }

    public function robots()
    {
        return response("User-agent: *\nAllow: /\nSitemap: ".route('sitemap')."\n", 200, ['Content-Type' => 'text/plain']);
    }
}
