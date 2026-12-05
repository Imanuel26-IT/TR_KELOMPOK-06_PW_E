<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class MemberAuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (session()->has('member_id')) {
            return redirect()->route('home');
        }

        return view('auth.member-login');
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:100'],
            'password' => ['required', 'string'],
        ]);

        $member = DB::table('members')->where('email', $validated['email'])->first();

        if (! $member || ! Hash::check($validated['password'], $member->password)) {
            return back()
                ->withErrors(['email' => 'Email atau password salah.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();
        $request->session()->put([
            'member_id' => (int) $member->id,
            'member_nama' => $member->nama_lengkap,
            'member_email' => $member->email,
        ]);

        return redirect()->intended(route('home'))->with('success', 'Berhasil login.');
    }

    public function showRegister(): View|RedirectResponse
    {
        if (session()->has('member_id')) {
            return redirect()->route('home');
        }

        return view('auth.member-register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', 'unique:members,email'],
            'no_telepon' => ['required', 'regex:/^[0-9+]{8,15}$/', 'max:15'],
            'alamat' => ['required', 'string', 'max:5000'],
            'password' => ['required', 'string', 'min:6', 'same:konfirmasi_password'],
            'konfirmasi_password' => ['required', 'string'],
        ]);

        DB::table('members')->insert([
            'nama_lengkap' => $validated['nama_lengkap'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'no_telepon' => $validated['no_telepon'],
            'alamat' => $validated['alamat'],
            'created_at' => now(),
        ]);

        return redirect()->route('member.login')->with('success', 'Pendaftaran berhasil. Silakan login.');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget(['member_id', 'member_nama', 'member_email', 'url.intended']);
        $request->session()->regenerate();

        return redirect()->route('home')->with('success', 'Anda berhasil logout.');
    }

    public function showProfile(): View
    {
        $memberId = (int) session('member_id');
        $member = DB::table('members')->where('id', $memberId)->first();

        abort_unless($member, 404);

        $pesanan = DB::table('transaksi')
            ->where('member_id', $memberId)
            ->orderBy('id', 'desc')
            ->get();

        $detailPesanan = $pesanan->isNotEmpty()
            ? DB::table('detail_transaksi')
                ->whereIn('transaksi_id', $pesanan->pluck('id'))
                ->get()
                ->groupBy('transaksi_id')
            : collect();

        DB::table('transaksi')
            ->where('member_id', $memberId)
            ->where('notif_user', true)
            ->update(['notif_user' => false]);

        return view('auth.member-profile', compact('member', 'pesanan', 'detailPesanan'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $memberId = (int) $request->session()->get('member_id');
        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', Rule::unique('members', 'email')->ignore($memberId)],
            'no_telepon' => ['required', 'regex:/^[0-9+]{8,15}$/', 'max:15'],
            'alamat' => ['required', 'string', 'max:5000'],
        ]);

        DB::table('members')->where('id', $memberId)->update([
            'nama_lengkap' => $validated['nama_lengkap'],
            'email' => $validated['email'],
            'no_telepon' => $validated['no_telepon'],
            'alamat' => $validated['alamat'],
        ]);

        $request->session()->put([
            'member_nama' => $validated['nama_lengkap'],
            'member_email' => $validated['email'],
        ]);

        return redirect()->route('member.profil')->with('success', 'Biodata berhasil diperbarui.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'password_lama' => ['required', 'string'],
            'password_baru' => ['required', 'string', 'min:6', 'same:konfirmasi_baru'],
            'konfirmasi_baru' => ['required', 'string'],
        ]);

        $member = DB::table('members')->where('id', $request->session()->get('member_id'))->first();

        if (! $member || ! Hash::check($validated['password_lama'], $member->password)) {
            throw ValidationException::withMessages([
                'password_lama' => 'Password lama salah.',
            ]);
        }

        DB::table('members')->where('id', $member->id)->update([
            'password' => Hash::make($validated['password_baru']),
        ]);

        $request->session()->regenerate();

        return redirect()->route('member.profil')->with('success', 'Password berhasil diganti.');
    }
}
