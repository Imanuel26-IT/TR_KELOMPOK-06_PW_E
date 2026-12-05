<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class MemberAuthAndCheckoutTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        DB::table('produk')->insert([
            'id' => 1,
            'nama_parfum' => 'Parfum Uji',
            'merk' => 'Tomorrow',
            'harga' => 10000,
            'stok' => 5,
        ]);

        DB::table('members')->insert([
            'id' => 1,
            'nama_lengkap' => 'Member Uji',
            'email' => 'member@example.com',
            'password' => Hash::make('rahasia123'),
            'no_telepon' => '08123456789',
            'alamat' => 'Salatiga',
            'created_at' => now(),
        ]);
    }

    public function test_guest_can_browse_but_cannot_shop(): void
    {
        $this->get('/')->assertOk()->assertSee('Parfum Uji');
        $this->get('/produk/1')->assertOk()->assertSee('Parfum Uji');
        $this->get('/keranjang')->assertRedirect(route('member.login'));
        $this->get('/checkout')->assertRedirect(route('member.login'));

        $this->post('/keranjang/tambah', [
            'id_produk' => 1,
            'qty' => 1,
        ])->assertRedirect(route('member.login'));

        $this->post('/checkout/proses', [
            'metode_pembayaran' => 'GoPay',
        ])->assertRedirect(route('member.login'));

        $this->assertDatabaseCount('transaksi', 0);
        $this->assertSame(5, DB::table('produk')->where('id', 1)->value('stok'));
    }

    public function test_member_can_register_login_and_logout(): void
    {
        $this->get('/member/register')->assertOk();

        $this->post('/member/register', [
            'nama_lengkap' => 'Member Baru',
            'email' => 'baru@example.com',
            'no_telepon' => '08123456780',
            'alamat' => 'Jl. Salatiga',
            'password' => 'password123',
            'konfirmasi_password' => 'password123',
        ])->assertRedirect(route('member.login'));

        $member = DB::table('members')->where('email', 'baru@example.com')->first();
        $this->assertNotNull($member);
        $this->assertTrue(Hash::check('password123', $member->password));

        $this->post('/member/login', [
            'email' => 'baru@example.com',
            'password' => 'salah123',
        ])->assertSessionHasErrors('email');

        $this->post('/member/login', [
            'email' => 'baru@example.com',
            'password' => 'password123',
        ])->assertRedirect(route('home'))->assertSessionHas('member_id', $member->id);

        $this->post('/member/logout')
            ->assertRedirect(route('home'))
            ->assertSessionMissing('member_id');
        $this->get('/keranjang')->assertRedirect(route('member.login'));
    }

    public function test_member_checkout_saves_order_items_and_member_identity(): void
    {
        $this->withSession(['member_id' => 1]);

        $this->post('/keranjang/tambah', [
            'id_produk' => 1,
            'qty' => 2,
        ])->assertRedirect(route('keranjang.index'));

        $this->get('/checkout')->assertOk()->assertSee('Member Uji');

        $this->post('/checkout/proses', [
            'metode_pembayaran' => 'GoPay',
            'nama_pelanggan' => 'Nama Palsu',
            'no_telepon' => '00000000',
            'alamat_pengiriman' => 'Alamat Palsu',
        ])->assertRedirect(route('checkout.struk'));

        $transaction = DB::table('transaksi')->first();
        $this->assertSame(1, $transaction->member_id);
        $this->assertSame('Member Uji', $transaction->nama_pelanggan);
        $this->assertSame('Salatiga', $transaction->alamat_pengiriman);
        $this->assertSame(20000.0, (float) $transaction->total_bayar);
        $this->assertDatabaseHas('detail_transaksi', [
            'transaksi_id' => $transaction->id,
            'nama_parfum' => 'Parfum Uji',
            'qty' => 2,
            'subtotal' => 20000,
        ]);
        $this->assertSame(3, DB::table('produk')->where('id', 1)->value('stok'));

        $this->get('/checkout/struk')
            ->assertOk()
            ->assertSee('Member Uji')
            ->assertSee('Parfum Uji')
            ->assertSee('20.000');
    }

    public function test_checkout_rechecks_stock_before_creating_an_order(): void
    {
        $this->withSession(['member_id' => 1]);

        $this->post('/keranjang/tambah', [
            'id_produk' => 1,
            'qty' => 2,
        ]);
        $this->get('/checkout');
        DB::table('produk')->where('id', 1)->update(['stok' => 1]);

        $this->post('/checkout/proses', [
            'metode_pembayaran' => 'GoPay',
        ])->assertSessionHasErrors('keranjang');

        $this->assertDatabaseCount('transaksi', 0);
        $this->assertSame(1, DB::table('produk')->where('id', 1)->value('stok'));
        $this->assertNotEmpty(session('keranjang'));
    }

    public function test_member_can_update_profile_and_password(): void
    {
        $this->withSession(['member_id' => 1]);

        $this->put('/member/profil', [
            'nama_lengkap' => 'Member Diperbarui',
            'email' => 'member@example.com',
            'no_telepon' => '08123456789',
            'alamat' => 'Alamat Baru',
        ])->assertRedirect(route('member.profil'));

        $this->assertDatabaseHas('members', [
            'id' => 1,
            'nama_lengkap' => 'Member Diperbarui',
            'alamat' => 'Alamat Baru',
        ]);

        $this->put('/member/password', [
            'password_lama' => 'rahasia123',
            'password_baru' => 'password456',
            'konfirmasi_baru' => 'password456',
        ])->assertRedirect(route('member.profil'));

        $this->assertTrue(Hash::check(
            'password456',
            DB::table('members')->where('id', 1)->value('password'),
        ));
    }
}
