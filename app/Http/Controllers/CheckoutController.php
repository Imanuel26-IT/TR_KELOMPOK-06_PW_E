<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    /**
     * Halaman checkout
     */
    public function index(): View|RedirectResponse
    {
        $keranjang = session('keranjang', []);
        if (empty($keranjang)) {
            return redirect()->route('keranjang.index')->with('warning', 'Keranjang belanja masih kosong.');
        }

        $member = DB::table('members')->where('id', session('member_id'))->first();
        abort_unless($member, 404);

        $total = array_sum(array_map(fn ($item) => $item['harga'] * $item['qty'], $keranjang));

        return view('pages.checkout', compact('total', 'member'));
    }

    /**
     * Proses checkout - simpan transaksi ke DB, kurangi stok, redirect ke struk
     */
    public function proses(Request $request): RedirectResponse
    {
        $keranjang = session('keranjang', []);
        if (empty($keranjang)) {
            return redirect()->route('keranjang.index')->with('warning', 'Keranjang belanja masih kosong.');
        }

        $validated = $request->validate([
            'metode_pembayaran' => ['required', 'in:Transfer Bank BCA,GoPay,ShopeePay,Kartu Kredit,COD'],
        ]);

        $idTransaksi = DB::transaction(function () use ($request, $validated, $keranjang) {
            $member = DB::table('members')->where('id', $request->session()->get('member_id'))->first();

            if (! $member) {
                throw ValidationException::withMessages([
                    'member' => 'Akun member tidak ditemukan. Silakan login kembali.',
                ]);
            }

            $productIds = array_map('intval', array_keys($keranjang));
            $products = DB::table('produk')
                ->whereIn('id', $productIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $orderItems = [];
            $total = 0;
            $now = now();

            foreach ($keranjang as $productId => $cartItem) {
                $productId = filter_var($productId, FILTER_VALIDATE_INT);
                $quantity = filter_var($cartItem['qty'] ?? null, FILTER_VALIDATE_INT);
                $product = $productId === false ? null : $products->get($productId);

                if (! $product || $quantity === false || $quantity < 1 || $product->stok < $quantity) {
                    $productName = $product->nama_parfum ?? 'Produk';
                    throw ValidationException::withMessages([
                        'keranjang' => $productName.' sudah tidak tersedia dalam jumlah yang diminta. Periksa kembali keranjang.',
                    ]);
                }

                $price = (float) $product->harga;
                $subtotal = $price * $quantity;
                $total += $subtotal;
                $orderItems[] = [
                    'produk_id' => $product->id,
                    'nama_parfum' => $product->nama_parfum,
                    'harga' => $price,
                    'qty' => $quantity,
                    'subtotal' => $subtotal,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            $kodePesanan = 'TP-'.Str::upper(Str::random(10));
            $id = DB::table('transaksi')->insertGetId([
                'member_id' => $member->id,
                'kode_pesanan' => $kodePesanan,
                'nama_pelanggan' => $member->nama_lengkap,
                'no_telepon' => $member->no_telepon,
                'alamat_pengiriman' => $member->alamat,
                'total_bayar' => $total,
                'metode_pembayaran' => $validated['metode_pembayaran'],
                'status' => 'pending',
                'tanggal' => $now,
            ]);

            foreach ($orderItems as $orderItem) {
                $updated = DB::table('produk')
                    ->where('id', $orderItem['produk_id'])
                    ->where('stok', '>=', $orderItem['qty'])
                    ->decrement('stok', $orderItem['qty']);

                if ($updated !== 1) {
                    throw ValidationException::withMessages([
                        'keranjang' => $orderItem['nama_parfum'].' kehabisan stok. Periksa kembali keranjang.',
                    ]);
                }

                $orderItem['transaksi_id'] = $id;
                DB::table('detail_transaksi')->insert($orderItem);
            }

            return $id;
        });

        session(['id_transaksi_terakhir' => $idTransaksi]);

        return redirect()->route('checkout.struk');
    }

    /**
     * Halaman struk / konfirmasi pesanan
     */
    public function struk(): View|RedirectResponse
    {
        $idTransaksi = session('id_transaksi_terakhir');
        if (! $idTransaksi) {
            return redirect()->route('home');
        }

        $transaksi = DB::table('transaksi')->where('id', $idTransaksi)->first();
        if (! $transaksi || (int) $transaksi->member_id !== (int) session('member_id')) {
            return redirect()->route('home');
        }

        $items = DB::table('detail_transaksi')->where('transaksi_id', $idTransaksi)->get();
        session()->forget(['keranjang', 'id_transaksi_terakhir']);

        return view('pages.struk', compact('transaksi', 'items'));
    }
}
