<?php

namespace App\Providers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer(['partials.navbar', 'pages.lihat_produk'], function ($view) {
            $memberId = session('member_id');
            $adaNotifPesanan = $memberId
                ? DB::table('transaksi')
                    ->where('member_id', (int) $memberId)
                    ->where('notif_user', true)
                    ->exists()
                : false;

            $view->with('adaNotifPesanan', $adaNotifPesanan);
        });
    }
}
