<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminAuthController extends Controller
{
    public function showLogin()
    {
        if (session('admin_logged_in')) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $admin = DB::table('admin')->where('username', $request->username)->first();

        if (!$admin) {
            return back()->withErrors(['login' => 'Username admin tidak ditemukan!'])->withInput();
        }

        $passwordMatches = $request->password === $admin->password
            || password_verify($request->password, $admin->password);

        if (!$passwordMatches) {
            return back()->withErrors(['login' => 'Password salah!'])->withInput();
        }

        session([
            'admin_logged_in' => true,
            'admin_username'  => $admin->username,
            'admin_nama'      => $admin->nama_lengkap,
        ]);

        return redirect()->route('admin.dashboard');
    }

    public function logout()
    {
        session()->forget(['admin_logged_in', 'admin_username', 'admin_nama']);
        return redirect()->route('admin.login')->with('success', 'Anda berhasil logout.');
    }
}
