<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class MemberAuthMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $memberId = $request->session()->get('member_id');

        if (! $memberId) {
            $redirect = $request->isMethod('GET')
                ? redirect()->guest(route('member.login'))
                : redirect()->route('member.login');

            return $redirect->with('warning', 'Login atau daftar sebagai member untuk mulai berbelanja.');
        }

        if (! DB::table('members')->where('id', $memberId)->exists()) {
            $request->session()->forget(['member_id', 'member_nama', 'member_email']);
            $request->session()->regenerate();

            return redirect()->route('member.login')->with('error', 'Akun member tidak ditemukan. Silakan login kembali.');
        }

        return $next($request);
    }
}
