<?php

namespace App\Http\Controllers;

use App\Services\Supabase;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Supabase $db)
    {
        return view('pengguna', ['pengguna' => $db->select('profiles', ['order' => 'role.asc,full_name.asc']), 'bisaTambah' => config('supabase.secret_key') !== '']);
    }

    public function store(Request $request, Supabase $db)
    {
        $d = $request->validate(['full_name' => 'required|string|min:2|max:80', 'email' => 'required|email|max:190', 'password' => 'required|string|min:8|max:72', 'role' => 'required|in:admin,kasir']);
        $this->pastikanAdmin($db);
        $id = $db->createUser(strtolower($d['email']), $d['password']);
        $db->rpc('update_staff', ['p_id' => $id, 'p_name' => $d['full_name'], 'p_role' => $d['role'], 'p_active' => true]);

        return back()->with('ok', 'Akun '.$d['full_name'].' dibuat dan sudah aktif.');
    }

    public function update(Request $request, string $id, Supabase $db)
    {
        $d = $request->validate(['full_name' => 'required|string|min:2|max:80', 'role' => 'required|in:admin,kasir', 'password' => 'nullable|string|min:8|max:72']);
        $db->rpc('update_staff', ['p_id' => $id, 'p_name' => $d['full_name'], 'p_role' => $d['role'], 'p_active' => $request->boolean('is_active')]);
        if (! empty($d['password'])) {
            $this->pastikanAdmin($db);
            $db->setPassword($id, $d['password']);
        }
        if ($id === session('user.id')) {
            session()->put('user.full_name', $d['full_name']);
        }

        return back()->with('ok', 'Data '.$d['full_name'].' disimpan.');
    }

    /** Secret key melewati RLS, jadi role dicek langsung ke database, bukan dari sesi. */
    private function pastikanAdmin(Supabase $db): void
    {
        $saya = $db->first('profiles', ['id' => 'eq.'.session('sb.user_id'), 'select' => 'role,is_active']);
        abort_unless($saya && $saya['is_active'] && $saya['role'] === 'admin', 403, 'Khusus admin.');
    }
}
