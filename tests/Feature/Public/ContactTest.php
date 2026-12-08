<?php

use Database\Seeders\JurusanSeeder;

it('shows all departments with prefilled WhatsApp contact links', function () {
    $this->seed(JurusanSeeder::class);
    $this->seed(JurusanSeeder::class);

    $response = $this->get(route('contact'));
    $content = $response->getContent();

    $response
        ->assertOk()
        ->assertSee('Hubungi Admin Jurusan')
        ->assertSee('Pesan awal sudah disiapkan.')
        ->assertSee('Rekayasa Perangkat Lunak')
        ->assertSee('Teknik Komputer dan Jaringan');

    expect(substr_count($content, 'https://wa.me/'))->toBe(9)
        ->and($content)->toContain('https://wa.me/6281234567890?text=Halo+Admin+Rekayasa+Perangkat+Lunak');
});
