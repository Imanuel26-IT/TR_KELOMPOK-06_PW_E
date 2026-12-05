<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('transaksi', 'notif_user')) {
            Schema::table('transaksi', function (Blueprint $table) {
                $table->boolean('notif_user')->default(false);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('transaksi', 'notif_user')) {
            Schema::table('transaksi', function (Blueprint $table) {
                $table->dropColumn('notif_user');
            });
        }
    }
};
