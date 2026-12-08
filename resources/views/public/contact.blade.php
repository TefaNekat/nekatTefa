@extends('layouts.app')

@section('title', 'Contact | NEKAT TEFA')

@section('content')
    <section class="border-b border-[var(--color-neutral-200)] bg-white">
        <div class="site-container py-16 sm:py-20">
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-[var(--color-primary-500)]">Contact Us</p>
            <h1 class="mt-3 font-display text-4xl font-extrabold tracking-tight text-[var(--color-neutral-900)] sm:text-5xl">Hubungi Admin Jurusan</h1>
            <p class="mt-5 max-w-2xl text-base leading-7 text-[var(--color-neutral-500)]">
                Hubungi admin jurusan yang sesuai dengan produk yang Anda inginkan. Pilih jurusan untuk membuka chat WhatsApp.
            </p>
        </div>
    </section>

    <section class="site-container py-14 sm:py-20">
        <div class="mb-8">
            <h2 class="font-display text-2xl font-bold text-[var(--color-neutral-900)]">Pilih jurusan</h2>
            <p class="mt-2 text-sm leading-6 text-[var(--color-neutral-500)]">
                Pesan awal sudah disiapkan. Tekan tombol kirim di WhatsApp untuk mengirim pesan kepada admin.
            </p>
        </div>

        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($jurusanContacts as $contact)
                <article class="flex h-full flex-col rounded-2xl border border-[var(--color-neutral-200)] bg-white p-6 shadow-[var(--shadow-sm)]">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[var(--color-primary-100)] text-sm font-extrabold text-[var(--color-primary-600)]" aria-hidden="true">WA</div>
                    <h3 class="mt-5 font-display text-lg font-bold text-[var(--color-neutral-900)]">{{ $contact['nama'] }}</h3>
                    <p class="mt-2 flex-1 text-sm leading-6 text-[var(--color-neutral-500)]">
                        {{ $contact['deskripsi'] ?: 'Hubungi admin jurusan untuk informasi produk.' }}
                    </p>
                    <p class="mt-5 text-sm font-semibold text-[var(--color-neutral-700)]">
                        WhatsApp: <span class="font-normal">{{ $contact['nomor_wa'] }}</span>
                    </p>
                    <a
                        href="{{ $contact['whatsapp_url'] }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="Chat WhatsApp admin {{ $contact['nama'] }}"
                        class="focus-ring mt-4 inline-flex h-11 items-center justify-center rounded-lg bg-[var(--color-primary-500)] px-5 text-sm font-bold text-white transition hover:bg-[var(--color-primary-600)]"
                    >
                        Chat via WhatsApp <span class="ml-2" aria-hidden="true">→</span>
                    </a>
                </article>
            @empty
                <p class="rounded-2xl border border-dashed border-[var(--color-neutral-200)] bg-white px-6 py-12 text-center text-sm text-[var(--color-neutral-500)] sm:col-span-2 lg:col-span-3">
                    Kontak jurusan belum tersedia.
                </p>
            @endforelse
        </div>
    </section>
@endsection
