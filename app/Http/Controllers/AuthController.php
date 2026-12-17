<?php

namespace App\Http\Controllers;

use App\Http\Middleware\EnsureLogin;
use App\Services\Supabase;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function form(Request $request, Supabase $db)
    {
        if ($user = $request->session()->get('user')) {
            return redirect()->route($user['role'] === 'admin' ? 'dashboard' : 'kasir');
        }

        return view('auth.login', ['siap' => $db->configured()]);
    }

    public function login(Request $request, Supabase $db)
    {
        $data = $request->validate(['email' => 'required|email|max:190', 'password' => 'required|string|max:200']);
        $token = $db->signIn(strtolower($data['email']), $data['password']);

        $request->session()->regenerate();
        $request->session()->put('sb', EnsureLogin::sesi($token));
        $user = $db->first('profiles', ['id' => 'eq.'.$token['user']['id'], 'select' => 'id,email,full_name,role,is_active']);

        if (! $user || ! $user['is_active']) {
            $db->signOut();
            $request->session()->invalidate();

            return redirect()->route('login')->with('error', 'Akun ini belum aktif. Minta admin mengaktifkannya, atau jalankan 03_jadikan_admin.sql untuk admin pertama.');
        }
        $request->session()->put('user', $user + ['dicek' => time()]);

        return redirect()->route($user['role'] === 'admin' ? 'dashboard' : 'kasir')->with('ok', 'Selamat datang, '.$user['full_name'].'!');
    }

    public function logout(Request $request, Supabase $db)
    {
        if ($request->session()->has('sb')) {
            $db->signOut();
        }
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('ok', 'Kamu sudah keluar.');
    }
}
