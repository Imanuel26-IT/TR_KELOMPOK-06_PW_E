<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class TokoParfumTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        DB::table('admin')->insert([
            'username' => 'admintp',
            'password' => 'HMNS Alpha',
            'nama_lengkap' => 'Admin Toko Parfum',
        ]);

        DB::table('produk')->insert([
            'id' => 1,
            'nama_parfum' => 'God Of Love',
            'merk' => 'Heaven Scent',
            'harga' => 185000,
            'stok' => 10,
            'deskripsi' => 'Aroma floral dan woody.',
            'kategori' => 'Best Seller',
            'gambar_url' => 'Heaven Scent - God Of Love.jpg',
        ]);

        DB::table('members')->insert([
            'id' => 1,
            'nama_lengkap' => 'Budi',
            'email' => 'budi@example.com',
            'password' => Hash::make('password123'),
            'no_telepon' => '08123456789',
            'alamat' => 'Salatiga',
            'created_at' => now(),
        ]);
    }

    public function test_public_pages_render_successfully(): void
    {
        $this->get('/')->assertStatus(200)->assertSee('God Of Love');
        $this->get('/?cari=God')->assertStatus(200)->assertSee('God Of Love');
        $this->get('/produk/1')->assertStatus(200)->assertSee('Heaven Scent');
        $this->get('/penawaran')->assertStatus(200)->assertSee('Goddess of Heaven Ultimate');
        $this->get('/penawaran2')->assertStatus(200)->assertSee('Kunjungi Toko Kami');
        $this->get('/syarat-ketentuan')->assertStatus(200)->assertSee('SYARAT');
        $this->get('/kebijakan-privasi')->assertStatus(200)->assertSee('KEBIJAKAN');
        $this->get('/keranjang')->assertRedirect(route('member.login'));
    }

    public function test_cart_and_checkout_flow(): void
    {
        $this->withSession(['member_id' => 1]);

        $this->post('/keranjang/tambah', [
            'id_produk' => 1,
            'qty' => 2,
        ])->assertRedirect('/keranjang');

        $this->get('/keranjang')->assertStatus(200)->assertSee('God Of Love');
        $this->get('/checkout')->assertStatus(200)->assertSee('370.000');

        $this->post('/checkout/proses', [
            'metode_pembayaran' => 'GoPay',
        ])->assertRedirect('/checkout/struk');

        $this->get('/checkout/struk')
            ->assertStatus(200)
            ->assertSee('Budi')
            ->assertSee('God Of Love')
            ->assertSee('Transaksi Berhasil');
        $this->assertEquals(8, DB::table('produk')->where('id', 1)->value('stok'));
    }

    public function test_admin_auth_and_protection(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertStatus(200);

        $this->post('/admin/login', [
            'username' => 'admintp',
            'password' => 'HMNS Alpha',
        ])->assertRedirect('/admin');

        $this->get('/admin')->assertStatus(200)->assertSee('God Of Love');
        $this->get('/admin/produk/create')->assertStatus(200);
        $this->get('/admin/produk/1/edit')->assertStatus(200)->assertSee('God Of Love');
    }

    public function test_admin_can_view_and_update_transaction_status(): void
    {
        $trxId = DB::table('transaksi')->insertGetId([
            'kode_pesanan'      => 'TP-TEST1',
            'nama_pelanggan'    => 'Budi',
            'no_telepon'        => '08123456789',
            'alamat_pengiriman' => 'Salatiga',
            'total_bayar'       => 185000,
            'metode_pembayaran' => 'GoPay',
            'status'            => 'pending',
            'member_id'         => 1,
        ]);

        $this->withSession(['admin_logged_in' => true, 'admin_nama' => 'Admin Toko Parfum'])
            ->get('/admin')
            ->assertStatus(200)
            ->assertSee('TP-TEST1')
            ->assertSee('Budi');

        $this->withSession(['admin_logged_in' => true])
            ->put("/admin/transaksi/{$trxId}/status", ['status' => 'diproses'])
            ->assertRedirect('/admin');

        $this->assertEquals('diproses', DB::table('transaksi')->where('id', $trxId)->value('status'));
        $this->assertEquals(1, (int) DB::table('transaksi')->where('id', $trxId)->value('notif_user'));

        $this->withSession(['member_id' => 1, 'member_nama' => 'Budi'])
            ->get('/')
            ->assertStatus(200)
            ->assertSee('Ada pembaruan status pesanan');

        $this->withSession(['member_id' => 1, 'member_nama' => 'Budi'])
            ->get('/member/profil')
            ->assertStatus(200)
            ->assertSee('Pesanan Saya')
            ->assertSee('Paket Sedang Diantar')
            ->assertSee('Baru diperbarui');

        $this->assertEquals(0, (int) DB::table('transaksi')->where('id', $trxId)->value('notif_user'));

        $this->withSession(['member_id' => 1, 'member_nama' => 'Budi'])
            ->get('/')
            ->assertStatus(200)
            ->assertDontSee('Ada pembaruan status pesanan');
    }
}
