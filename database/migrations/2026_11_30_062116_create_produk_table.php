<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel produk, admin, dan transaksi sesuai db_toko_parfum.sql
     */
    public function up(): void
    {
        if (!Schema::hasTable('produk')) {
            Schema::create('produk', function (Blueprint $table) {
                $table->id();
                $table->string('nama_parfum', 100);
                $table->string('merk', 50);
                $table->decimal('harga', 10, 2);
                $table->integer('stok')->default(0);
                $table->text('deskripsi')->nullable();
                $table->string('kategori', 30)->nullable();
                $table->string('gambar_url', 255)->nullable();
            });
        }

        if (!Schema::hasTable('admin')) {
            Schema::create('admin', function (Blueprint $table) {
                $table->id();
                $table->string('username', 50)->unique();
                $table->string('password', 255);
                $table->string('nama_lengkap', 100);
            });
        }

        if (!Schema::hasTable('transaksi')) {
            Schema::create('transaksi', function (Blueprint $table) {
                $table->id();
                $table->string('kode_pesanan', 20)->unique()->nullable();
                $table->string('nama_pelanggan', 100);
                $table->string('no_telepon', 15);
                $table->text('alamat_pengiriman');
                $table->decimal('total_bayar', 10, 2)->nullable();
                $table->string('metode_pembayaran', 50)->nullable();
                $table->enum('status', ['pending', 'diproses', 'selesai', 'batal'])->default('pending');
                $table->timestamp('tanggal')->useCurrent()->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi');
        Schema::dropIfExists('admin');
        Schema::dropIfExists('produk');
    }
};
