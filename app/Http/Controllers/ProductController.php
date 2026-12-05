<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    /**
     * Halaman utama - tampilkan semua produk dengan fitur pencarian
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->get('cari', ''));

        $query = DB::table('produk');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama_parfum', 'LIKE', "%{$search}%")
                  ->orWhere('merk', 'LIKE', "%{$search}%");
            });
        }

        $produk = $query->get();
        $jumlah_keranjang = $this->getCartCount();

        return view('index', compact('produk', 'search', 'jumlah_keranjang'));
    }

    /**
     * Detail produk
     */
    public function show($id)
    {
        $produk = DB::table('produk')->where('id', $id)->first();
        if (!$produk) {
            return redirect()->route('home');
        }

        $jumlah_keranjang = $this->getCartCount();

        return view('pages.lihat_produk', compact('produk', 'jumlah_keranjang'));
    }

    /**
     * Halaman penawaran 1
     */
    public function penawaran()
    {
        return view('pages.penawaran1', ['jumlah_keranjang' => $this->getCartCount()]);
    }

    /**
     * Halaman penawaran 2
     */
    public function penawaran2()
    {
        return view('pages.penawaran2', ['jumlah_keranjang' => $this->getCartCount()]);
    }

    /**
     * Halaman kebijakan & privasi
     */
    public function kebijakan()
    {
        return view('pages.kebijakan_privasi', ['jumlah_keranjang' => $this->getCartCount()]);
    }

    /**
     * Halaman syarat & ketentuan
     */
    public function syarat()
    {
        return view('pages.syarat_ketentuan', ['jumlah_keranjang' => $this->getCartCount()]);
    }

    /**
     * Hitung jumlah item di keranjang session
     */
    private function getCartCount(): int
    {
        $keranjang = session('keranjang', []);
        return array_sum(array_column($keranjang, 'qty'));
    }
}
