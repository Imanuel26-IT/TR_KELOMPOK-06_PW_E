<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductAdminController extends Controller
{
    public function index()
    {
        $produk = DB::table('produk')->orderBy('id', 'desc')->get();
        return view('admin.index', compact('produk'));
    }

    public function create()
    {
        return view('admin.tambah_produk');
    }

    public function store(Request $request)
    {
        $validated = $this->validateProduct($request, requireImage: true);
        $gambarUrl = $this->uploadImage($request);

        DB::table('produk')->insert([
            'nama_parfum' => $validated['nama_parfum'],
            'merk'        => $validated['merk'],
            'harga'       => $validated['harga'],
            'stok'        => $validated['stok'],
            'kategori'    => $validated['kategori'],
            'deskripsi'   => $validated['deskripsi'],
            'gambar_url'  => $gambarUrl,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $produk = DB::table('produk')->where('id', $id)->first();
        if (!$produk) {
            return redirect()->route('admin.dashboard')->with('error', 'Produk tidak ditemukan!');
        }

        return view('admin.edit_produk', compact('produk'));
    }

    public function update(Request $request, $id)
    {
        $validated = $this->validateProduct($request, requireImage: false);

        $data = [
            'nama_parfum' => $validated['nama_parfum'],
            'merk'        => $validated['merk'],
            'harga'       => $validated['harga'],
            'stok'        => $validated['stok'],
            'kategori'    => $validated['kategori'],
            'deskripsi'   => $validated['deskripsi'],
        ];

        if ($request->hasFile('gambar')) {
            $data['gambar_url'] = $this->uploadImage($request);
        }

        DB::table('produk')->where('id', $id)->update($data);

        return redirect()->route('admin.dashboard')->with('success', 'Data dan stok berhasil diperbarui!');
    }

    public function destroy($id)
    {
        DB::table('produk')->where('id', $id)->delete();
        return redirect()->route('admin.dashboard')->with('success', 'Produk berhasil dihapus!');
    }

    private function validateProduct(Request $request, bool $requireImage): array
    {
        return $request->validate([
            'nama_parfum' => 'required|string|max:100',
            'merk'        => 'required|string|max:50',
            'harga'       => 'required|numeric|min:0',
            'stok'        => 'required|integer|min:0',
            'kategori'    => 'required|string|max:30',
            'deskripsi'   => 'required|string',
            'gambar'      => ($requireImage ? 'required' : 'nullable') . '|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
    }

    private function uploadImage(Request $request): string
    {
        $file = $request->file('gambar');
        $filename = time() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $file->getClientOriginalName());
        $file->move(public_path('uploads'), $filename);
        return $filename;
    }
}
