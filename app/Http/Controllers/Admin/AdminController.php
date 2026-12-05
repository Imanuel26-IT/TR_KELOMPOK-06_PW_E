<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    /**
     * Dashboard Admin - tampilkan semua produk & stok
     */
    public function index()
    {
        $produk = DB::table('produk')->orderBy('id', 'desc')->get();
        return view('admin.index', compact('produk'));
    }
}
