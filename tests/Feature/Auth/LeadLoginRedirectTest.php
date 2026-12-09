<?php

use App\Models\Jurusan;
use App\Models\Produk;
use App\Models\User;
use Livewire\Volt\Volt;

beforeEach(function () {
    $jurusan = Jurusan::create([
        'nama' => 'Jurusan Redirect',
        'slug' => 'jurusan-redirect',
        'deskripsi' => 'Jurusan untuk pengujian redirect.',
        'nomor_wa' => '081234567890',
    ]);

    $this->produk = Produk::create([
        'jurusan_id' => $jurusan->id,
        'nama' => 'Produk Redirect',
        'slug' => 'produk-redirect',
        'deskripsi' => 'Produk untuk pengujian redirect.',
        'fungsi' => 'Pengujian',
        'manfaat' => 'Pengujian',
        'fitur_keunggulan' => 'Pengujian',
        'harga' => 10000,
        'status' => 'published',
    ]);
});

it('returns a guest to the product after logging in before contacting its admin', function () {
    $productUrl = route('product.show', $this->produk->slug);

    $this->post(route('lead.store', $this->produk))
        ->assertRedirect(route('login'))
        ->assertSessionHas('url.intended', $productUrl);

    $user = User::factory()->create();

    Volt::test('pages.auth.login')
        ->set('form.email', $user->email)
        ->set('form.password', 'password')
        ->call('login')
        ->assertHasNoErrors()
        ->assertRedirect($productUrl);

    $this->assertAuthenticatedAs($user);
});

it('returns a new customer to the product after registering from its contact action', function () {
    $productUrl = route('product.show', $this->produk->slug);

    $this->post(route('lead.store', $this->produk))
        ->assertRedirect(route('login'))
        ->assertSessionHas('url.intended', $productUrl);

    Volt::test('pages.auth.register')
        ->set('name', 'Customer Redirect')
        ->set('email', 'customer-redirect@example.com')
        ->set('phone', '081234567890')
        ->set('password', 'password')
        ->set('password_confirmation', 'password')
        ->call('register')
        ->assertHasNoErrors()
        ->assertRedirect($productUrl);

    $this->assertAuthenticated();
});
