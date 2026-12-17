<?php

namespace App\Services;

use App\Exceptions\SupabaseException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Satu-satunya pintu ke Supabase (Auth, database, Storage).
 *
 * Permintaan database memakai token milik pengguna yang sedang login,
 * jadi aturan RLS di Supabase tetap berlaku untuk setiap data.
 */
class Supabase
{
    public function configured(): bool
    {
        return config('supabase.url') !== '' && config('supabase.publishable_key') !== '';
    }

    // ------------------------------------------------------------ AUTH

    public function signIn(string $email, string $password): array
    {
        $r = $this->send('POST', '/auth/v1/token?grant_type=password', ['email' => $email, 'password' => $password], token: false);
        if ($r->successful()) {
            return $r->json();
        }
        $kode = (string) ($r->json('error_code') ?? '');
        throw new SupabaseException(match (true) {
            $kode === 'email_not_confirmed' => 'Email belum dikonfirmasi. Centang "Auto Confirm User" saat membuat akun di Supabase.',
            $r->status() === 429 => 'Terlalu banyak percobaan. Tunggu sebentar lalu coba lagi.',
            in_array($r->status(), [400, 422], true) => 'Email atau password salah.',
            default => 'Supabase menolak permintaan. Periksa URL dan publishable key di file .env.',
        }, 422, $kode);
    }

    public function refresh(string $refreshToken): ?array
    {
        $r = $this->send('POST', '/auth/v1/token?grant_type=refresh_token', ['refresh_token' => $refreshToken], token: false);
        if ($r->serverError()) {
            throw new SupabaseException('Supabase sedang tidak bisa dihubungi. Coba lagi sebentar.', 503);
        }

        return $r->successful() ? $r->json() : null;
    }

    public function signOut(): void
    {
        try {
            $this->send('POST', '/auth/v1/logout?scope=local');
        } catch (SupabaseException) {
            // Sesi lokal tetap dihapus walau internet putus.
        }
    }

    /** Membuat akun memakai secret key. Hanya dipanggil dari halaman admin. */
    public function createUser(string $email, string $password): string
    {
        $r = $this->admin('POST', '/auth/v1/admin/users', ['email' => $email, 'password' => $password, 'email_confirm' => true]);

        return (string) $r->json('id');
    }

    public function setPassword(string $id, string $password): void
    {
        $this->admin('PUT', '/auth/v1/admin/users/'.rawurlencode($id), ['password' => $password]);
    }

    // -------------------------------------------------------- DATABASE

    /**
     * Baca tabel. Contoh: select('products', ['deleted_at' => 'is.null', 'order' => 'name.asc']).
     * Nilai berupa array menghasilkan filter ganda pada kolom yang sama.
     */
    public function select(string $table, array $query = [], bool $publik = false): array
    {
        return $this->check($this->send('GET', "/rest/v1/{$table}".$this->query($query), token: ! $publik))->json() ?? [];
    }

    public function first(string $table, array $query = [], bool $publik = false): ?array
    {
        return $this->select($table, ['limit' => 1] + $query, $publik)[0] ?? null;
    }

    /** @return array{0: array, 1: int} data halaman ini dan jumlah semua baris */
    public function page(string $table, array $query, int $halaman, int $ukuran): array
    {
        $query += ['limit' => $ukuran, 'offset' => ($halaman - 1) * $ukuran];
        $r = $this->send('GET', "/rest/v1/{$table}".$this->query($query), headers: ['Prefer' => 'count=exact']);
        if ($r->status() === 416) { // nomor halaman melebihi jumlah data
            return [[], (int) Str::after($r->header('Content-Range') ?: '/0', '/')];
        }
        $this->check($r);

        return [$r->json() ?? [], (int) Str::after($r->header('Content-Range') ?: '/0', '/')];
    }

    /** Baca semua baris walau lebih dari 1000 (batas sekali ambil Supabase). */
    public function all(string $table, array $query): array
    {
        for ($semua = [], $i = 0; $i < 200; $i++) {
            $bagian = $this->select($table, ['limit' => 1000, 'offset' => $i * 1000] + $query);
            array_push($semua, ...$bagian);
            if (count($bagian) < 1000) {
                break;
            }
        }

        return $semua;
    }

    public function insert(string $table, array $data): array
    {
        $r = $this->send('POST', "/rest/v1/{$table}", $data, ['Prefer' => 'return=representation']);

        return $this->check($r)->json()[0] ?? [];
    }

    public function update(string $table, string $id, array $data): array
    {
        $r = $this->send('PATCH', "/rest/v1/{$table}".$this->query(['id' => "eq.{$id}"]), $data, ['Prefer' => 'return=representation']);
        $baris = $this->check($r)->json()[0] ?? null;
        if ($baris === null) {
            throw new SupabaseException('Data tidak ditemukan atau kamu tidak punya izin.', 404);
        }

        return $baris;
    }

    public function rpc(string $fungsi, array $data = []): mixed
    {
        return $this->check($this->send('POST', "/rest/v1/rpc/{$fungsi}", $data))->json();
    }

    // --------------------------------------------------------- STORAGE

    public function upload(UploadedFile $file, string $folder): string
    {
        $path = $folder.'/'.Str::uuid().'.'.match ($file->getMimeType()) {
            'image/png' => 'png', 'image/webp' => 'webp', default => 'jpg',
        };
        $this->check($this->kirim(fn () => Http::withHeaders($this->headers())
            ->timeout(30)->withBody($file->getContent(), $file->getMimeType())
            ->post(config('supabase.url').'/storage/v1/object/'.config('supabase.bucket').'/'.$path)));

        return $path;
    }

    public function removeFile(?string $path): void
    {
        if (! $path) {
            return;
        }
        try {
            $this->check($this->send('DELETE', '/storage/v1/object/'.config('supabase.bucket').'/'.$path));
        } catch (SupabaseException $e) {
            Log::warning('Foto lama gagal dihapus: '.$e->getMessage());
        }
    }

    public static function fileUrl(?string $path): ?string
    {
        return $path ? config('supabase.url').'/storage/v1/object/public/'.config('supabase.bucket').'/'.$path : null;
    }

    // -------------------------------------------------------- INTERNAL

    private function headers(bool $token = true): array
    {
        $key = config('supabase.publishable_key');

        return ['apikey' => $key, 'Authorization' => 'Bearer '.(($token ? session('sb.access_token') : null) ?: $key)];
    }

    private function send(string $method, string $path, array $data = [], array $headers = [], bool $token = true): Response
    {
        if (! $this->configured()) {
            throw new SupabaseException('SUPABASE_URL dan SUPABASE_PUBLISHABLE_KEY di file .env belum diisi.', 503);
        }

        return $this->kirim(function () use ($method, $path, $data, $headers, $token) {
            $http = Http::withHeaders($headers + $this->headers($token))->acceptJson()->connectTimeout(8)->timeout(20);

            return $http->send($method, config('supabase.url').$path, $data === [] ? [] : ['json' => $data]);
        });
    }

    private function admin(string $method, string $path, array $data): Response
    {
        $key = config('supabase.secret_key');
        if ($key === '') {
            throw new SupabaseException('SUPABASE_SECRET_KEY di file .env belum diisi, jadi akun belum bisa dibuat dari sini.', 422);
        }
        $r = $this->kirim(fn () => Http::withHeaders(['apikey' => $key, 'Authorization' => 'Bearer '.$key])
            ->acceptJson()->timeout(20)->send($method, config('supabase.url').$path, ['json' => $data]));
        if ($r->failed()) {
            throw new SupabaseException(match ((string) $r->json('error_code')) {
                'email_exists', 'user_already_exists' => 'Email ini sudah punya akun.',
                'weak_password' => 'Password terlalu lemah. Pakai minimal 8 karakter, campur huruf dan angka.',
                default => 'Supabase menolak perubahan akun. Periksa SUPABASE_SECRET_KEY di file .env.',
            }, 422);
        }

        return $r;
    }

    private function kirim(callable $aksi): Response
    {
        try {
            return $aksi();
        } catch (ConnectionException $e) {
            Log::error('Supabase tidak terhubung: '.$e->getMessage());
            throw new SupabaseException(str_contains($e->getMessage(), 'cURL error 60')
                ? 'Sertifikat SSL di PHP laptop ini belum diatur (cURL error 60). Lihat bagian Masalah Umum di panduan.'
                : 'Tidak bisa terhubung ke Supabase. Periksa internet dan SUPABASE_URL di file .env.', 503);
        }
    }

    private function check(Response $r): Response
    {
        if ($r->successful()) {
            return $r;
        }
        $kode = (string) ($r->json('code') ?? '');
        $pesan = (string) ($r->json('message') ?? '');
        if ($kode !== 'P0001') {
            Log::error('Supabase '.$r->status(), ['kode' => $kode, 'pesan' => $pesan]);
        }
        if ($r->status() === 401 && ! session('sb')) {
            throw new SupabaseException('Supabase menolak kuncinya. Periksa SUPABASE_PUBLISHABLE_KEY di file .env.', 503, $kode);
        }
        throw new SupabaseException(match (true) {
            $kode === 'P0001' => $pesan,
            $kode === '23505' => 'Nama atau data itu sudah ada. Pakai yang lain.',
            $kode === '42501' => 'Kamu tidak punya izin untuk tindakan ini.',
            in_array($kode, ['PGRST205', 'PGRST202', '42P01'], true) => 'Tabel belum ada di Supabase. Jalankan dulu file SQL di folder supabase.',
            in_array($kode, ['23514', '22P02', '23502', '22003'], true) => 'Ada isian yang tidak valid. Periksa lagi.',
            $r->status() === 401 => 'Sesi berakhir. Silakan masuk lagi.',
            default => 'Supabase gagal memproses permintaan. Detailnya ada di storage/logs/laravel.log.',
        }, match (true) {
            $kode === '42501' => 403, $r->status() === 401 => 401, $r->serverError() => 503, default => 422,
        }, $kode);
    }

    private function query(array $query): string
    {
        $q = [];
        foreach ($query as $k => $v) {
            foreach ((array) $v as $nilai) {
                $q[] = rawurlencode($k).'='.rawurlencode((string) $nilai);
            }
        }

        return $q ? '?'.implode('&', $q) : '';
    }
}
