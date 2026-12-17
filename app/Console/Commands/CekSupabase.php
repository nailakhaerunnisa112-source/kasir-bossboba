<?php

namespace App\Console\Commands;

use App\Services\Supabase;
use Illuminate\Console\Command;
use Throwable;

class CekSupabase extends Command
{
    protected $signature = 'kasir:cek';

    protected $description = 'Memeriksa apakah aplikasi sudah tersambung ke Supabase';

    public function handle(Supabase $db): int
    {
        $ok = true;
        $cek = function (string $nama, callable $uji) use (&$ok) {
            try {
                $hasil = $uji();
                $this->line("  <fg=green>OK</>     {$nama}".($hasil ? " ({$hasil})" : ''));
            } catch (Throwable $e) {
                $ok = false;
                $this->line("  <fg=red>GAGAL</>  {$nama}");
                $this->line('         '.$e->getMessage());
            }
        };
        $gagal = fn (string $m) => throw new \RuntimeException($m);

        $this->newLine();
        $cek('APP_KEY', fn () => config('app.key') ? null : $gagal('Jalankan: php artisan key:generate'));
        $cek('SUPABASE_URL', fn () => preg_match('#^https?://[^/]+$#', config('supabase.url')) ? null : $gagal('Isi di .env, contoh: https://abcdefgh.supabase.co (tanpa /rest/v1 di belakang)'));
        $cek('SUPABASE_PUBLISHABLE_KEY', fn () => match (true) {
            config('supabase.publishable_key') === '' => $gagal('Isi di .env. Biasanya diawali sb_publishable_'),
            str_starts_with(config('supabase.publishable_key'), 'sb_secret_') => $gagal('Kunci tertukar. Yang ini harus publishable, bukan secret.'),
            default => null,
        });
        if ($ok) {
            $cek('Terhubung ke database', fn () => $db->first('store_settings', ['select' => 'store_name'], true)['store_name'] ?? $gagal('Data awal belum ada. Jalankan supabase/02_data_menu.sql di SQL Editor.'));
            $cek('Data menu', fn () => count($db->select('products', ['select' => 'id'], true)).' produk');
        }
        if (config('supabase.secret_key') === '') {
            $this->line('  <fg=yellow>INFO</>   SUPABASE_SECRET_KEY kosong. Aplikasi tetap jalan, tapi akun kasir harus dibuat lewat Supabase.');
        }
        $this->newLine();
        $ok ? $this->info('  Siap! Jalankan: php artisan serve') : $this->error('  Perbaiki dulu yang GAGAL di atas, lalu jalankan lagi: php artisan kasir:cek');
        $this->newLine();

        return $ok ? self::SUCCESS : self::FAILURE;
    }
}
