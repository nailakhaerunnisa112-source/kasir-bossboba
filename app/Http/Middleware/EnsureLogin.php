<?php

namespace App\Http\Middleware;

use App\Services\Supabase;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Pastikan sudah login, token masih berlaku, dan akunnya masih aktif. */
class EnsureLogin
{
    public function __construct(private Supabase $db) {}

    public function handle(Request $request, Closure $next, string $role = ''): Response
    {
        $sb = $request->session()->get('sb');
        if (! $sb) {
            return $this->keluar($request, 'Silakan masuk dulu.');
        }

        // Token Supabase berlaku sekitar 1 jam. Perbarui sebelum kedaluwarsa.
        if ($sb['expires_at'] < time() + 60) {
            $baru = $this->db->refresh($sb['refresh_token']);
            if (! $baru) {
                return $this->keluar($request, 'Sesi berakhir. Silakan masuk lagi.');
            }
            $sb = self::sesi($baru);
            $request->session()->put('sb', $sb);
        }

        // Cek ulang role dan status aktif setiap menit.
        $user = $request->session()->get('user');
        if (! $user || ($user['dicek'] ?? 0) < time() - 60) {
            $user = $this->db->first('profiles', ['id' => 'eq.'.$sb['user_id'], 'select' => 'id,email,full_name,role,is_active']);
            if (! $user || ! $user['is_active']) {
                return $this->keluar($request, 'Akunmu belum aktif. Minta admin mengaktifkannya.');
            }
            $request->session()->put('user', $user + ['dicek' => time()]);
        }

        if ($role !== '' && $user['role'] !== $role) {
            abort_if($request->expectsJson(), 403, 'Halaman ini khusus admin.');

            return redirect()->route('kasir')->with('error', 'Halaman itu khusus admin.');
        }

        return $next($request);
    }

    public static function sesi(array $token): array
    {
        return [
            'access_token' => $token['access_token'],
            'refresh_token' => $token['refresh_token'],
            'expires_at' => $token['expires_at'] ?? time() + (int) $token['expires_in'],
            'user_id' => $token['user']['id'],
        ];
    }

    private function keluar(Request $request, string $pesan): Response
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return $request->expectsJson()
            ? response()->json(['message' => $pesan], 401)
            : redirect()->route('login')->with('error', $pesan);
    }
}
