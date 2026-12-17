<?php

namespace App\Exceptions;

use Illuminate\Http\Request;
use RuntimeException;

/** Kesalahan dari Supabase. getMessage() aman ditampilkan ke pengguna. */
class SupabaseException extends RuntimeException
{
    public function __construct(string $message, public int $status = 500, public string $kode = '')
    {
        parent::__construct($message);
    }

    /** Penolakan biasa (password salah, stok habis) tidak perlu memenuhi laravel.log. */
    public function report(): bool
    {
        return $this->status < 500;
    }

    public function render(Request $request)
    {
        if ($this->status === 401) {
            $request->session()->invalidate();

            return $request->expectsJson()
                ? response()->json(['message' => 'Sesi berakhir. Silakan masuk lagi.'], 401)
                : redirect()->route('login')->with('error', 'Sesi berakhir. Silakan masuk lagi.');
        }

        $http = in_array($this->status, [403, 404, 409, 422, 503], true) ? $this->status : ($this->kode === 'P0001' ? 422 : 500);

        if ($request->expectsJson()) {
            return response()->json(['message' => $this->getMessage()], $http);
        }
        if (! $request->isMethod('GET')) {
            return back()->withInput($request->except('password', 'foto', 'qris'))->with('error', $this->getMessage());
        }

        return response()->view('errors.supabase', ['pesan' => $this->getMessage()], $http);
    }
}
