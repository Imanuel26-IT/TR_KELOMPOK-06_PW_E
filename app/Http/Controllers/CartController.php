<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    /**
     * Tampilkan halaman keranjang belanja
     */
    public function index()
    {
        $keranjang = session('keranjang', []);
        $items = [];
        $total = 0;

        foreach ($keranjang as $id => $item) {
            $stokMax = (int) (DB::table('produk')->where('id', $id)->value('stok') ?? 0);
            $subtotal = $item['harga'] * $item['qty'];
            $total += $subtotal;

            $items[$id] = array_merge($item, [
                'stok_max' => $stokMax,
                'subtotal' => $subtotal,
            ]);
        }

        return view('pages.keranjang', compact('items', 'total'));
    }

    /**
     * Tambah produk ke keranjang dengan validasi stok database
     */
    public function tambah(Request $request)
    {
        $request->validate([
            'id_produk' => 'required|integer',
            'qty'       => 'required|integer|min:1',
        ]);

        $id = (int) $request->id_produk;
        $produk = DB::table('produk')->where('id', $id)->first();
        if (!$produk) {
            return redirect()->route('home')->with('error', 'Produk tidak ditemukan.');
        }

        $keranjang = session('keranjang', []);
        $qtySekarang = $keranjang[$id]['qty'] ?? 0;
        $totalQty = $qtySekarang + (int) $request->qty;

        if ($totalQty > (int) $produk->stok) {
            return redirect()->route('keranjang.index')
                ->with('error', 'Gagal! Jumlah melebihi sisa stok di toko.');
        }

        $gambar = !empty($produk->gambar_url)
            ? asset('uploads/' . $produk->gambar_url)
            : 'https://via.placeholder.com/400x500/eee/999?text=No+Image';

        $keranjang[$id] = [
            'id'     => $id,
            'nama'   => $produk->nama_parfum,
            'harga'  => (float) $produk->harga,
            'gambar' => $gambar,
            'qty'    => $totalQty,
        ];

        session(['keranjang' => $keranjang]);

        return redirect()->route('keranjang.index');
    }

    /**
     * Update qty produk di keranjang dengan batas stok
     */
    public function update(Request $request)
    {
        $keranjang = session('keranjang', []);
        $clamped = false;

        foreach ((array) $request->input('qty_update', []) as $id => $newQty) {
            if (!isset($keranjang[$id])) {
                continue;
            }

            $newQty = (int) $newQty;
            $stok = (int) (DB::table('produk')->where('id', $id)->value('stok') ?? 0);

            if ($newQty <= 0) {
                unset($keranjang[$id]);
            } elseif ($newQty <= $stok) {
                $keranjang[$id]['qty'] = $newQty;
            } else {
                $keranjang[$id]['qty'] = $stok;
                $clamped = true;
            }
        }

        session(['keranjang' => $keranjang]);

        if ($clamped) {
            return redirect()->route('keranjang.index')
                ->with('warning', 'Beberapa jumlah dikembalikan ke batas maksimal stok.');
        }

        return redirect()->route('keranjang.index')
            ->with('success', 'Keranjang diperbarui.');
    }

    /**
     * Kosongkan keranjang belanja
     */
    public function kosongkan()
    {
        session()->forget('keranjang');
        return redirect()->route('keranjang.index');
    }

    /**
     * Hapus satu produk dari keranjang
     */
    public function hapus($id)
    {
        $keranjang = session('keranjang', []);
        unset($keranjang[$id]);
        session(['keranjang' => $keranjang]);
        return redirect()->route('keranjang.index')->with('success', 'Produk dihapus dari keranjang.');
    }
}
