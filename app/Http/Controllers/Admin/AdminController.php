<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    /**
     * Dashboard Admin - tampilkan semua produk, stok, dan transaksi masuk
     */
    public function index()
    {
        $produk = DB::table('produk')->orderBy('id', 'desc')->get();
        $transaksi = DB::table('transaksi')->orderBy('id', 'desc')->get();
        $detailTransaksi = DB::table('detail_transaksi')->get()->groupBy('transaksi_id');

        return view('admin.index', compact('produk', 'transaksi', 'detailTransaksi'));
    }

    /**
     * Ubah status pesanan transaksi
     */
    public function updateStatusTransaksi(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,diproses,selesai,batal'],
        ]);

        DB::table('transaksi')->where('id', $id)->update([
            'status'     => $validated['status'],
            'notif_user' => true,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Status pesanan berhasil diperbarui!');
    }
}
