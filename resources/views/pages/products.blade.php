@extends('layouts.page')

@section('title', 'Produk — Bawang Gemuk')

@section('label', 'KATALOG PRODUK')

@section('heading')
Produk untuk kebutuhan pasar dan budidaya.
@endsection

@section('description')
Dari hasil panen bawang merah hingga pilihan benih untuk budidaya.
Temukan produk dan layanan Bawang Gemuk untuk mendukung kebutuhan perdagangan dan pertanian.
@endsection

@section('page-content')

@php
    $services = [
        ['number' => '01', 'title' => 'Perdagangan Bawang Merah', 'description' => 'Menyediakan bawang merah untuk kebutuhan pedagang, distributor, dan pembeli sesuai kebutuhan transaksi.', 'icon' => 'trade'],
        ['number' => '02', 'title' => 'Penyediaan Benih', 'description' => 'Informasi dan penyediaan pilihan benih bawang merah untuk kebutuhan penanaman dan budidaya.', 'icon' => 'seed'],
        ['number' => '03', 'title' => 'Informasi Produk', 'description' => 'Membantu memberikan informasi mengenai produk, pilihan benih, dan ketersediaan.', 'icon' => 'info'],
        ['number' => '04', 'title' => 'Kemitraan Petani', 'description' => 'Membangun hubungan kerja sama dengan petani dalam kegiatan perdagangan bawang merah.', 'icon' => 'farm'],
        ['number' => '05', 'title' => 'Koordinasi Distribusi', 'description' => 'Mengkoordinasikan kebutuhan penyaluran produk sesuai kesepakatan dengan pembeli dan mitra.', 'icon' => 'delivery'],
        ['number' => '06', 'title' => 'Kerja Sama Perdagangan', 'description' => 'Membuka komunikasi untuk peluang pengadaan dan kerja sama perdagangan bawang merah.', 'icon' => 'partner'],
    ];

    $steps = [
        ['number' => '01', 'title' => 'Konsultasi', 'description' => 'Sampaikan produk dan kebutuhan yang ingin Anda cari kepada tim Bawang Gemuk.'],
        ['number' => '02', 'title' => 'Konfirmasi Kebutuhan', 'description' => 'Diskusikan jenis produk, jumlah, ketersediaan, dan kebutuhan transaksi.'],
        ['number' => '03', 'title' => 'Kesepakatan', 'description' => 'Koordinasikan informasi harga, persiapan produk, dan ketentuan transaksi.'],
        ['number' => '04', 'title' => 'Distribusi', 'description' => 'Koordinasi penyaluran produk sesuai kesepakatan bersama.'],
    ];
@endphp

<div class="products-page space-y-20 sm:space-y-24 lg:space-y-28">

    {{-- 01. INTRO KATALOG --}}
    <section class="relative">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
            <div class="max-w-3xl">
                <div class="product-eyebrow">
                    <span></span>
                    PILIHAN PRODUK
                </div>

                <h2 class="product-heading">
                    Mengenal produk
                    <span class="text-brand">Bawang Gemuk.</span>
                </h2>

                <p class="product-description">
                    Kami berfokus pada perdagangan bawang merah dan penyediaan
                    benih untuk kebutuhan budidaya. Setiap kebutuhan dapat
                    dikomunikasikan langsung bersama tim Bawang Gemuk.
                </p>
            </div>

            <a href="{{ route('contact') }}" class="btn btn-outline shrink-0">
                Konsultasikan kebutuhan
                <span>↗</span>
            </a>
        </div>

        <div class="mt-9 grid grid-cols-1 gap-3 sm:grid-cols-2">
            <a href="#bawang-konsumsi" class="product-category-link group">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-soft text-xl">
                    🧅
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-extrabold text-ink">Bawang Konsumsi</p>
                    <p class="mt-1 text-xs text-muted">Kebutuhan perdagangan dan pasar</p>
                </div>
                <span class="product-category-arrow">↗</span>
            </a>

            <a href="#benih-bawang" class="product-category-link group">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#f0f5ec] text-xl">
                    🌱
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-extrabold text-ink">Benih Bawang Merah</p>
                    <p class="mt-1 text-xs text-muted">Kebutuhan penanaman dan budidaya</p>
                </div>
                <span class="product-category-arrow">↗</span>
            </a>
        </div>
    </section>


    {{-- 02. BAWANG KONSUMSI --}}
<section id="bawang-konsumsi" class="scroll-mt-28">
    <div class="mb-8 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <div class="product-eyebrow">
                <span></span>
                KATEGORI / 01
            </div>

            <h2 class="product-section-heading">Bawang Merah Konsumsi</h2>

            <p class="product-description max-w-2xl">
                Hasil panen bawang merah untuk kebutuhan perdagangan,
                pedagang, distributor, dan pembeli.
            </p>
        </div>

        <span class="product-number">01 / 02</span>
    </div>

    @php
        $onionProducts = $products->where('category', 'Bawang Konsumsi');
    @endphp

    @if ($onionProducts->isEmpty())
        <div class="rounded-2xl border border-dashed border-[#e9cbd5] bg-white px-6 py-16 text-center">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-soft text-2xl">🧅</div>
            <h3 class="mt-5 text-base font-extrabold text-ink">Belum ada produk bawang konsumsi</h3>
            <p class="mt-2 max-w-sm text-xs leading-6 text-muted">Tambahkan produk di admin untuk menampilkan di sini.</p>
        </div>
    @else
        <div class="grid grid-cols-1 gap-6">
            @foreach ($onionProducts as $product)
                <article class="product-main-card">
                    <div class="product-main-image">
                        <img
                            src="{{ asset('Images/about/01-hasil-bawang.jpg') }}"
                            alt="{{ $product->name }} - Bawang Gemuk"
                            loading="lazy"
                            class="product-real-image"
                            onerror="this.onerror=null;this.src='{{ asset('Images/placeholder.png') }}';"
                        >

                        <div class="product-image-shade"></div>

                        <div class="absolute left-5 top-5 z-10">
                            <span class="product-image-label">PRODUK PERDAGANGAN</span>
                        </div>

                        <div class="absolute bottom-5 left-5 right-5 z-10 sm:bottom-7 sm:left-7">
                            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-white/75">
                                BAWANG GEMUK
                            </p>
                            <h3 class="mt-2 text-2xl font-extrabold tracking-tight text-white sm:text-3xl">
                                {{ $product->name }}
                            </h3>
                            <p class="mt-2 max-w-md text-xs leading-6 text-white/80 sm:text-sm">
                                {{ $product->description }}
                            </p>
                        </div>
                    </div>

                    <div class="product-main-content">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="product-status-dot"></span>
                            <span class="text-[10px] font-extrabold uppercase tracking-[0.16em] text-[#a83d60]">
                                {{ $product->category }}
                            </span>
                        </div>

                        <h3 class="mt-4 text-2xl font-extrabold tracking-tight text-ink sm:text-3xl">
                            {{ $product->name }}
                        </h3>

                        <p class="mt-4 text-sm leading-7 text-muted">
                            {{ $product->description }}
                        </p>

                        <div class="mt-7">
                            <p class="product-small-heading">KEBUTUHAN PEMBELI</p>
                            <div class="mt-3 flex flex-wrap gap-2">
                                <span class="product-tag">Perdagangan</span>
                                <span class="product-tag">Grosir</span>
                                <span class="product-tag">Pedagang</span>
                                <span class="product-tag">Distributor</span>
                            </div>
                        </div>

                        <div class="mt-7 border-t border-[#f0e6e9] pt-6">
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <p class="product-small-heading">JENIS PRODUK</p>
                                    <p class="mt-2 text-sm font-bold text-[#493941]">{{ $product->name }}</p>
                                </div>
                                <div>
                                    <p class="product-small-heading">KETERSEDIAAN</p>
                                    <p class="mt-2 text-sm font-bold text-[#493941]">Konfirmasi langsung</p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-7 flex flex-col gap-3 sm:flex-row">
                            <a href="{{ route('contact') }}" class="btn btn-primary flex-1">
                                Tanya Ketersediaan
                                <span>↗</span>
                            </a>
                            <a href="{{ route('prices') }}" class="btn btn-outline">
                                Lihat Informasi Harga
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</section>


    {{-- 03. BENIH BAWANG MERAH --}}
<section id="benih-bawang" class="scroll-mt-28">
    <div class="mb-8 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <div class="product-eyebrow product-eyebrow-green">
                <span></span>
                KATEGORI / 02
            </div>

            <h2 class="product-section-heading">Benih Bawang Merah</h2>

            <p class="product-description max-w-2xl">
                Pilihan benih bawang merah untuk kebutuhan penanaman
                dan kegiatan budidaya petani.
            </p>
        </div>

        <span class="product-number">02 / 02</span>
    </div>

    @php
        $seedProducts = $products->where('category', 'Benih');
    @endphp

    @if ($seedProducts->isEmpty())
        <div class="rounded-2xl border border-dashed border-[#cbdac5] bg-white px-6 py-16 text-center">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#f1f4e9] text-2xl">🌱</div>
            <h3 class="mt-5 text-base font-extrabold text-ink">Belum ada produk benih</h3>
            <p class="mt-2 max-w-sm text-xs leading-6 text-muted">Tambahkan produk benih di admin untuk menampilkan di sini.</p>
        </div>
    @else
        <div class="grid grid-cols-1 gap-6">
            @foreach ($seedProducts as $product)
                <article class="product-seed-card">
                    <div class="product-seed-visual">
                        <div class="product-seed-decoration product-seed-decoration-one"></div>
                        <div class="product-seed-decoration product-seed-decoration-two"></div>

                        <span class="product-image-label product-image-label-green">PRODUK BENIH</span>

                        <div class="relative z-10 flex flex-col items-center">
                            <div class="product-seed-illustration">
                                <svg viewBox="0 0 240 220" class="h-full w-full" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="Ilustrasi benih bawang merah">
                                    <path d="M120 45C105 17 84 13 69 15C74 40 91 54 120 61" fill="#72915D"/>
                                    <path d="M120 56C128 20 154 7 175 11C168 41 149 59 120 70" fill="#587B50"/>
                                    <path d="M118 75C98 47 75 48 59 57C73 82 94 92 118 89" fill="#8FA977"/>
                                    <path d="M122 75C140 45 166 43 184 54C169 80 148 91 122 89" fill="#668B57"/>
                                    <path d="M120 72V117" stroke="#6C8D58" stroke-width="7" stroke-linecap="round"/>
                                    <path d="M120 104C91 104 65 119 59 148C52 179 77 203 120 207C163 203 188 179 181 148C175 119 149 104 120 104Z" fill="#B94D61"/>
                                    <path d="M120 107C101 112 85 130 83 154C80 179 96 196 120 202C144 196 160 179 157 154C155 130 139 112 120 107Z" fill="#D16A76"/>
                                    <path d="M120 119C110 127 103 144 105 164C107 182 113 194 120 198C127 194 133 182 135 164C137 144 130 127 120 119Z" fill="#E5A0A0"/>
                                    <path d="M120 207V216" stroke="#A57A58" stroke-width="3" stroke-linecap="round"/>
                                    <path d="M105 204L100 216M135 204L140 216" stroke="#A57A58" stroke-width="2" stroke-linecap="round"/>
                                    <path d="M75 159C86 169 99 174 120 176C141 174 154 169 165 159" stroke="#A73D57" stroke-width="2" opacity=".5"/>
                                </svg>
                            </div>

                            <p class="mt-3 text-[10px] font-extrabold uppercase tracking-[0.2em] text-[#6d895d]">
                                SEED SELECTION
                            </p>
                            <p class="mt-2 text-xl font-extrabold text-[#43583c]">
                                {{ $product->name }}
                            </p>
                            <p class="mt-2 max-w-xs text-center text-xs leading-6 text-[#7e8c75]">
                                {{ $product->description }}
                            </p>
                        </div>
                    </div>

                    <div class="product-seed-content">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="h-2 w-2 rounded-full bg-[#6e925e]"></span>
                            <span class="text-[10px] font-extrabold uppercase tracking-[0.16em] text-[#587b50]">
                                {{ $product->category }}
                            </span>
                        </div>

                        <h3 class="mt-4 text-2xl font-extrabold tracking-tight text-ink sm:text-3xl">
                            {{ $product->name }}
                        </h3>

                        <p class="mt-4 text-sm leading-7 text-muted">
                            {{ $product->description }}
                        </p>

                        <div class="mt-7">
                            <p class="product-small-heading">INFORMASI BENIH</p>
                            <div class="mt-3 flex flex-wrap gap-2">
                                <span class="product-tag product-tag-green">Pilihan varietas</span>
                                <span class="product-tag product-tag-green">Kebutuhan tanam</span>
                                <span class="product-tag product-tag-green">Informasi benih</span>
                            </div>
                        </div>

                        <div class="mt-7 rounded-xl border border-[#e6eddf] bg-[#f8faf5] p-4 sm:p-5">
                            <div class="flex items-start gap-3">
                                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-white text-[#648456]">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12 22v-9"/>
                                        <path d="M12 13C12 7 17 3 22 3c0 6-4 10-10 10z"/>
                                        <path d="M12 17C12 12 8 9 3 9c0 5 3 8 9 8z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs font-extrabold text-[#4f6847]">Kenali varietas sebelum memilih.</p>
                                    <p class="mt-1 text-xs leading-6 text-[#82917a]">
                                        Kunjungi pusat edukasi untuk mempelajari
                                        informasi setiap varietas bawang merah.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-7 flex flex-col gap-3 sm:flex-row">
                            <a href="{{ route('contact') }}" class="btn btn-green flex-1">
                                Tanya Informasi Benih
                                <span>↗</span>
                            </a>
                            <a href="{{ route('education') }}" class="btn btn-outline">
                                Pusat Edukasi Benih
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</section>


    {{-- 04. KATALOG VARIETAS --}}
    <section>
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div class="max-w-2xl">
                <div class="product-eyebrow product-eyebrow-green">
                    <span></span>
                    PUSAT INFORMASI BENIH
                </div>
                <h2 class="product-section-heading">Kenali berbagai varietas.</h2>
                <p class="product-description">
                    Pelajari informasi varietas bawang merah melalui
                    halaman edukasi yang telah disediakan Bawang Gemuk.
                </p>
            </div>

            <a href="{{ route('education') }}" class="link-arrow shrink-0">
                Lihat semua edukasi
                <span>↗</span>
            </a>
        </div>

        <div class="mt-8 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
    @foreach ($varieties as $variety)
    <a href="{{ route('education.variety.' . $variety['slug']) }}" class="product-variety-card group">
        <div class="flex items-center justify-between">
            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#f0f5ec] text-[#638455] transition group-hover:bg-[#e4eddd]">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22v-9"/>
                    <path d="M12 13C12 7 17 3 22 3c0 6-4 10-10 10z"/>
                    <path d="M12 17C12 12 8 9 3 9c0 5 3 8 9 8z"/>
                </svg>
            </span>
            <span class="text-sm text-[#c7b9bf] transition group-hover:translate-x-1 group-hover:text-brand">↗</span>
        </div>

        <h3 class="mt-5 text-sm font-extrabold text-[#393039]">{{ $variety['name'] }}</h3>

        <p class="mt-2 text-[10px] leading-5 text-[#93858c]">{{ $variety['description'] }}</p>

        <span class="mt-4 block text-[10px] font-bold text-[#658354]">Pelajari varietas</span>
    </a>
@endforeach
</div>

        <p class="mt-4 text-[11px] leading-6 text-muted">
            Informasi varietas pada bagian ini merupakan materi edukasi,
            bukan jaminan bahwa seluruh varietas tersedia sebagai produk.
            Hubungi kami untuk konfirmasi ketersediaan benih.
        </p>
    </section>


    {{-- 05. LAYANAN --}}
    <section>
        <div class="max-w-3xl">
            <div class="product-eyebrow">
                <span></span>
                LAYANAN BAWANG GEMUK
            </div>

            <h2 class="product-section-heading">Lebih dari sekadar produk.</h2>

            <p class="product-description">
                Kami membangun hubungan perdagangan melalui komunikasi,
                penyediaan informasi, dan kerja sama dengan petani serta mitra pasar.
            </p>
        </div>

        <div class="mt-9 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($services as $service)
                <article class="product-service-card group">
                    <div class="flex items-center justify-between">
                        <span class="text-[10px] font-extrabold tracking-[0.17em] text-[#c58b9e]">
                            {{ $service['number'] }} / LAYANAN
                        </span>
                        <span class="text-xs font-extrabold text-[#e0d3d8] transition group-hover:text-brand">BG.</span>
                    </div>

                    <div class="product-service-icon">
                        @if ($service['icon'] === 'trade')
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 7h18"/><path d="M5 7l1-4h12l1 4"/><path d="M5 7v13h14V7"/>
                                <path d="M9 12h6"/><path d="M9 16h6"/>
                            </svg>
                        @elseif ($service['icon'] === 'seed')
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 22v-9"/>
                                <path d="M12 13C12 7 17 3 22 3c0 6-4 10-10 10z"/>
                                <path d="M12 17C12 12 8 9 3 9c0 5 3 8 9 8z"/>
                            </svg>
                        @elseif ($service['icon'] === 'info')
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round">
                                <circle cx="12" cy="12" r="9"/><path d="M12 11v5"/><path d="M12 8h.01"/>
                            </svg>
                        @elseif ($service['icon'] === 'farm')
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 21h18"/><path d="M5 21V9l7-5 7 5v12"/><path d="M9 21v-7h6v7"/>
                            </svg>
                        @elseif ($service['icon'] === 'delivery')
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 7h11v11H3z"/><path d="M14 11h4l3 4v3h-7"/>
                                <circle cx="7.5" cy="18.5" r="1.5"/><circle cx="17.5" cy="18.5" r="1.5"/>
                            </svg>
                        @else
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M16 11l2 2 4-4"/>
                                <path d="M22 11v5a2 2 0 0 1-2 2H8l-6 3V5a2 2 0 0 1 2-2h10"/>
                                <path d="M8 9h5"/><path d="M8 13h4"/>
                            </svg>
                        @endif
                    </div>

                    <h3 class="mt-5 text-base font-extrabold tracking-tight text-ink">{{ $service['title'] }}</h3>
                    <p class="mt-2 text-sm leading-7 text-muted">{{ $service['description'] }}</p>
                </article>
            @endforeach
        </div>
    </section>


    {{-- 06. ALUR PEMESANAN --}}
    <section class="product-process-section">
        <div class="mx-auto max-w-3xl text-center">
            <div class="product-eyebrow justify-center">
                <span></span>
                PROSES KERJA SAMA
                <span></span>
            </div>

            <h2 class="product-section-heading">Bagaimana prosesnya?</h2>

            <p class="product-description mx-auto">
                Kami mengutamakan komunikasi yang jelas untuk membantu
                proses kebutuhan produk dan kerja sama perdagangan.
            </p>
        </div>

        <div class="relative mt-10 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($steps as $step)
                <article class="product-step-card">
                    <div class="flex items-center justify-between">
                        <span class="product-step-number">{{ $step['number'] }}</span>
                        @if (!$loop->last)
                            <span class="hidden text-lg text-[#e3bdca] lg:block">→</span>
                        @else
                            <span class="text-lg text-[#e3bdca]">↗</span>
                        @endif
                    </div>

                    <h3 class="mt-7 text-base font-extrabold text-ink">{{ $step['title'] }}</h3>
                    <p class="mt-2 text-xs leading-6 text-[#84767d]">{{ $step['description'] }}</p>
                </article>
            @endforeach
        </div>
    </section>


    {{-- 07. INFORMASI KETERSEDIAAN --}}
    <section>
        <div class="product-information-box">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-white text-[#bd6682] shadow-sm">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 11v5"/>
                    <path d="M12 8h.01"/>
                </svg>
            </div>

            <div class="min-w-0">
                <h3 class="text-sm font-extrabold text-ink-soft">Informasi ketersediaan produk</h3>

                <p class="mt-2 text-xs leading-6 text-[#84777c] sm:text-sm">
                    Jenis, varietas, ukuran, jumlah, dan harga produk dapat
                    berubah mengikuti ketersediaan serta kondisi pasar.
                    Silakan hubungi Bawang Gemuk untuk memperoleh informasi
                    terbaru sebelum melakukan pemesanan.
                </p>

                <a href="{{ route('prices') }}" class="link-arrow mt-3">
                    Kunjungi halaman informasi harga
                    <span>↗</span>
                </a>
            </div>
        </div>
    </section>


    {{-- 08. CTA --}}
    <section class="product-cta">
        <div class="product-cta-circle product-cta-circle-one"></div>
        <div class="product-cta-circle product-cta-circle-two"></div>

        <div class="relative z-10 flex flex-col gap-7 lg:flex-row lg:items-center lg:justify-between">
            <div class="max-w-2xl">
                <p class="text-[10px] font-extrabold uppercase tracking-[0.22em] text-[#e8a2b8]">
                    BAWANG GEMUK / LET'S CONNECT
                </p>

                <h2 class="mt-3 text-2xl font-extrabold leading-tight tracking-tight text-white sm:text-3xl lg:text-4xl">
                    Mari bicarakan kebutuhan Anda.
                </h2>

                <p class="mt-4 max-w-xl text-sm leading-7 text-[#d1c2c8]">
                    Sedang mencari bawang merah, benih untuk budidaya,
                    atau ingin menjalin kerja sama perdagangan?
                    Hubungi Bawang Gemuk untuk berdiskusi lebih lanjut.
                </p>
            </div>

            <div class="relative z-10 flex shrink-0 flex-col gap-3 sm:flex-row">
                <a href="{{ route('contact') }}" class="btn btn-light">
                    Hubungi Kami
                    <span>↗</span>
                </a>
                <a href="{{ route('education') }}" class="btn btn-glass">
                    Jelajahi Edukasi
                </a>
            </div>
        </div>
    </section>

</div>


{{-- ========================================================= --}}
{{-- PRODUCT PAGE STYLES --}}
{{-- ========================================================= --}}
<style>

    .products-page {
        --product-pink: #c94670;
        --product-pink-dark: #a9365d;
        --product-ink: #30232a;
        --product-muted: #81757b;
        --product-green: #587b50;
    }

    .products-page section {
        scroll-margin-top: 110px;
    }

    .product-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        color: #c94670;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .22em;
    }

    .product-eyebrow > span {
        display: block;
        width: 23px;
        height: 2px;
        border-radius: 99px;
        background: #df91aa;
    }

    .product-eyebrow-green {
        color: #648456;
    }

    .product-eyebrow-green > span {
        background: #92b180;
    }

    .product-heading {
        margin-top: 15px;
        color: var(--product-ink);
        font-size: clamp(29px, 4vw, 43px);
        font-weight: 800;
        line-height: 1.16;
        letter-spacing: -.045em;
    }

    .product-section-heading {
        margin-top: 14px;
        color: var(--product-ink);
        font-size: clamp(26px, 3.5vw, 36px);
        font-weight: 800;
        line-height: 1.2;
        letter-spacing: -.045em;
    }

    .product-description {
        margin-top: 14px;
        color: var(--product-muted);
        font-size: 14px;
        line-height: 1.9;
    }

    .product-category-link {
        display: flex;
        min-width: 0;
        align-items: center;
        gap: 14px;
        border: 1px solid #f0e5e9;
        border-radius: 13px;
        background: white;
        padding: 17px;
        text-decoration: none !important;
        transition: all .25s ease;
    }

    .product-category-link:hover {
        border-color: #e5c1ce;
        background: #fffafb;
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(80, 35, 50, .05);
    }

    .product-category-arrow {
        color: #c94670;
        font-size: 17px;
        transition: transform .25s ease;
    }

    .product-category-link:hover .product-category-arrow {
        transform: translate(3px, -3px);
    }

    .product-number {
        color: #c5b5bc;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .12em;
    }

    /* MAIN PRODUCT */

    .product-main-card {
        display: grid;
        grid-template-columns: 1fr;
        overflow: hidden;
        border: 1px solid #f0e5e9;
        border-radius: 19px;
        background: white;
        box-shadow: 0 10px 35px rgba(70, 35, 48, .045);
    }

    .product-main-image {
        position: relative;
        min-height: 290px;
        overflow: hidden;
        background: #f5e8ec;
    }

    .product-real-image {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .7s ease;
    }

    .product-main-card:hover .product-real-image {
        transform: scale(1.045);
    }

    .product-image-shade {
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(35, 20, 27, .75), rgba(35, 20, 27, .08) 75%);
    }

    .product-image-label {
        display: inline-flex;
        align-items: center;
        border: 1px solid rgba(255,255,255,.55);
        border-radius: 999px;
        background: rgba(255,255,255,.9);
        padding: 9px 13px;
        color: #a83d60;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .14em;
        backdrop-filter: blur(8px);
    }

    .product-main-content {
        display: flex;
        flex-direction: column;
        padding: 25px;
    }

    .product-status-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #d94f78;
    }

    .product-small-heading {
        color: #a99ba1;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .15em;
    }

    .product-tag {
        display: inline-flex;
        align-items: center;
        border: 1px solid #f1e6ea;
        border-radius: 6px;
        background: #fcf7f9;
        padding: 8px 11px;
        color: #806a73;
        font-size: 10px;
        font-weight: 700;
    }

    .product-tag-green {
        border-color: #e6eddf;
        background: #f6faf4;
        color: #607b58;
    }

    /* SEED PRODUCT */

    .product-seed-card {
        display: grid;
        grid-template-columns: 1fr;
        overflow: hidden;
        border: 1px solid #e8eee3;
        border-radius: 19px;
        background: white;
        box-shadow: 0 10px 35px rgba(45, 75, 55, .045);
    }

    .product-seed-visual {
        position: relative;
        display: flex;
        min-height: 310px;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        background: radial-gradient(circle at 50% 45%, #ffffff 0%, #f4f6ed 48%, #e9efdf 100%);
        padding: 55px 20px 35px;
    }

    .product-image-label-green {
        position: absolute;
        left: 20px;
        top: 20px;
        color: #52764b;
    }

    .product-seed-decoration {
        position: absolute;
        width: 230px;
        height: 230px;
        border: 1px solid rgba(102, 134, 79, .17);
        border-radius: 50%;
    }

    .product-seed-decoration-one {
        width: 270px;
        height: 270px;
    }

    .product-seed-decoration-two {
        width: 205px;
        height: 205px;
    }

    .product-seed-illustration {
        width: 155px;
        height: 155px;
        filter: drop-shadow(0 12px 14px rgba(65, 90, 50, .12));
        transition: transform .35s ease;
    }

    .product-seed-card:hover .product-seed-illustration {
        transform: translateY(-5px) rotate(-3deg);
    }

    .product-seed-content {
        display: flex;
        flex-direction: column;
        padding: 25px;
    }

    /* VARIETIES */

    .product-variety-card {
        display: flex;
        min-width: 0;
        flex-direction: column;
        border: 1px solid #e9eee5;
        border-radius: 13px;
        background: white;
        padding: 15px;
        text-decoration: none !important;
        transition: all .25s ease;
    }

    .product-variety-card:hover {
        border-color: #b9cbaa;
        background: #fbfdf9;
        transform: translateY(-3px);
        box-shadow: 0 12px 25px rgba(50, 80, 40, .06);
    }

    /* SERVICES */

    .product-service-card {
        min-width: 0;
        border: 1px solid #f0e6e9;
        border-radius: 14px;
        background: white;
        padding: 22px;
        transition: all .3s ease;
    }

    .product-service-card:hover {
        border-color: #e5c2ce;
        transform: translateY(-4px);
        box-shadow: 0 14px 35px rgba(83, 36, 52, .07);
    }

    .product-service-icon {
        display: flex;
        width: 43px;
        height: 43px;
        align-items: center;
        justify-content: center;
        margin-top: 24px;
        border-radius: 11px;
        background: #fff0f4;
        color: #c94670;
        transition: all .25s ease;
    }

    .product-service-icon svg {
        width: 21px;
        height: 21px;
    }

    .product-service-card:hover .product-service-icon {
        background: #c94670;
        color: white;
    }

    /* PROCESS */

    .product-process-section {
        border: 1px solid #f1e3e8;
        border-radius: 19px;
        background: linear-gradient(135deg, #fff9fb, #fff1f5);
        padding: 30px 20px;
    }

    .product-step-card {
        border: 1px solid rgba(235, 211, 220, .85);
        border-radius: 13px;
        background: rgba(255,255,255,.82);
        padding: 20px;
        transition: all .25s ease;
    }

    .product-step-card:hover {
        border-color: #dfa7b9;
        background: white;
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(80, 35, 50, .05);
    }

    .product-step-number {
        display: flex;
        width: 39px;
        height: 39px;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: #fff0f4;
        color: #bd365f;
        font-size: 11px;
        font-weight: 800;
    }

    /* INFORMATION */

    .product-information-box {
        display: flex;
        align-items: flex-start;
        gap: 15px;
        border: 1px solid #f0e7e3;
        border-radius: 14px;
        background: #fcfaf8;
        padding: 21px;
    }

    /* CTA */

    .product-cta {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        border-radius: 19px;
        background: linear-gradient(120deg, #30232a 0%, #49303d 100%);
        padding: 35px 25px;
    }

    .product-cta-circle {
        position: absolute;
        z-index: -1;
        border: 1px solid rgba(255,255,255,.08);
        border-radius: 50%;
        pointer-events: none;
    }

    .product-cta-circle-one {
        width: 330px;
        height: 330px;
        right: -90px;
        top: -180px;
    }

    .product-cta-circle-two {
        width: 230px;
        height: 230px;
        right: -40px;
        top: -130px;
    }

    /* ACCESSIBILITY */

    .products-page a:focus-visible {
        outline: 3px solid rgba(201,70,112,.35);
        outline-offset: 4px;
    }

    /* RESPONSIVE */

    @media (min-width: 768px) {
        .product-main-card,
        .product-seed-card {
            grid-template-columns: 1fr 1fr;
        }

        .product-main-image,
        .product-seed-visual {
            min-height: 440px;
        }

        .product-main-content,
        .product-seed-content {
            justify-content: center;
            padding: 32px;
        }

        .product-process-section {
            padding: 42px;
        }

        .product-cta {
            padding: 43px;
        }
    }

    @media (min-width: 1024px) {
        .product-main-content,
        .product-seed-content {
            padding: 42px;
        }
    }

    @media (max-width: 639px) {
        .product-main-image {
            min-height: 255px;
        }

        .product-seed-visual {
            min-height: 275px;
        }

        .product-process-section {
            padding: 25px 16px;
        }

        .product-cta {
            padding: 29px 21px;
        }

        .product-information-box {
            padding: 17px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .products-page *,
        .products-page *::before,
        .products-page *::after {
            scroll-behavior: auto !important;
            transition-duration: .01ms !important;
            animation-duration: .01ms !important;
        }
    }

</style>

@endsection