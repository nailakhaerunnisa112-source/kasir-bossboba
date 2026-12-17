<?php

use App\Services\Supabase;
use Illuminate\Support\Carbon;

if (! function_exists('rupiah')) {
    function rupiah(int|float|string|null $n): string
    {
        return ($n < 0 ? '-' : '').'Rp'.number_format(abs((float) $n), 0, ',', '.');
    }
}
if (! function_exists('waktu')) {
    function waktu(?string $utc, string $format = 'j M Y, H.i'): string
    {
        return $utc ? Carbon::parse($utc)->timezone('Asia/Jakarta')->translatedFormat($format) : '-';
    }
}
if (! function_exists('foto')) {
    function foto(?string $path): ?string
    {
        return Supabase::fileUrl($path);
    }
}
if (! function_exists('aset')) {
    /** Alamat file di folder public + penanda versi, supaya browser tidak memakai file lama. */
    function aset(string $path): string
    {
        return asset($path).'?v='.(@filemtime(public_path($path)) ?: 1);
    }
}
