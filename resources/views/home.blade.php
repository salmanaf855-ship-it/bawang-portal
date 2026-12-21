@extends('layouts.app')

@section('title', 'Bawang Gemuk — Menghubungkan Petani dengan Pasar')

@section('content')

<main class="overflow-hidden bg-white text-ink">

    {{-- HERO --}}
    <section id="home" class="relative isolate overflow-hidden bg-brand-tint">
        <div class="pointer-events-none absolute -right-32 -top-36 -z-10 h-[520px] w-[520px] rounded-full bg-[#f8dce5]/55 blur-3xl"></div>
        <div class="pointer-events-none absolute -left-32 bottom-0 -z-10 h-[360px] w-[360px] rounded-full bg-[#e5eee4]/55 blur-3xl"></div>
        <div class="pointer-events-none absolute inset-0 -z-10 opacity-40" style="background-image: radial-gradient(#e8b8c8 0.7px, transparent 0.7px); background-size: 22px 22px;"></div>

        <div class="mx-auto grid w-full max-w-7xl grid-cols-1 items-center gap-12 px-5 py-16 sm:px-8 sm:py-20 lg:grid-cols-[1.05fr_.95fr] lg:gap-14 lg:px-10 lg:py-24">

            <div class="max-w-2xl">
                <div class="mb-6 inline-flex items-center gap-2.5 rounded-full border border-[#f0d5df] bg-white/85 px-4 py-2 text-[10px] font-extrabold uppercase tracking-[.2em] text-[#b84268] shadow-sm sm:text-xs">
                    <span class="relative flex h-2 w-2">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-[#d94f78] opacity-40"></span>
                        <span class="relative inline-flex h-2 w-2 rounded-full bg-[#d94f78]"></span>
                    </span>
                    Mitra Perdagangan Bawang Merah
                </div>

                <h1 class="max-w-2xl text-[2.8rem] font-black leading-[1.04] tracking-[-.06em] text-ink sm:text-6xl lg:text-[4.5rem]">
                    Hasil panen petani,
                    <span class="mt-1 block text-[#cf5278]">menjangkau lebih banyak pasar.</span>
                </h1>

                <p class="mt-7 max-w-xl text-sm leading-8 text-muted sm:text-base">
                    Bawang Gemuk bergerak dalam perdagangan bawang merah,
                    penyediaan benih, dan kemitraan pertanian. Kami menghubungkan
                    hasil panen dari petani dengan kebutuhan pembeli dan pasar.
                </p>

                <div class="mt-9 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ route('products') }}" class="btn btn-primary">
                        Jelajahi Produk <span aria-hidden="true">↗</span>
                    </a>
                    <a href="{{ route('partnership') }}" class="btn btn-outline">
                        Mulai Kemitraan <span aria-hidden="true">↗</span>
                    </a>
                </div>

                <div class="mt-9 flex flex-wrap gap-x-6 gap-y-3 text-xs font-semibold text-[#887a81]">
                    <span class="inline-flex items-center gap-2"><span class="text-[#cf5278]">✓</span> Perdagangan bawang merah</span>
                    <span class="inline-flex items-center gap-2"><span class="text-[#cf5278]">✓</span> Penyediaan benih</span>
                    <span class="inline-flex items-center gap-2"><span class="text-[#cf5278]">✓</span> Kerja sama perdagangan</span>
                </div>
            </div>

            {{-- HERO VISUAL --}}
            <div class="relative mx-auto w-full max-w-[540px]">
                <div class="absolute -inset-5 rounded-[2.5rem] bg-gradient-to-br from-[#f4cbd8] via-[#f9e4e9] to-[#e7eee3] opacity-80 blur-2xl"></div>

                <div class="relative min-h-[390px] overflow-hidden rounded-[2rem] border border-white/80 bg-gradient-to-br from-[#f9e9ee] via-[#f8dfe7] to-[#edf2e9] shadow-[0_25px_70px_rgba(123,62,83,.13)] sm:min-h-[490px]">
                    <div class="absolute -right-16 -top-16 h-72 w-72 rounded-full border border-white/70"></div>
                    <div class="absolute -right-5 -top-5 h-52 w-52 rounded-full border border-white/70"></div>
                    <div class="absolute -bottom-24 -left-20 h-72 w-72 rounded-full bg-white/35 blur-2xl"></div>

                    <div class="absolute left-6 top-6 z-10 rounded-full border border-white/80 bg-white/75 px-4 py-2 text-[9px] font-extrabold uppercase tracking-[.2em] text-[#a74b69] backdrop-blur sm:left-8 sm:top-8 sm:text-[10px]">
                        Dari petani untuk pasar
                    </div>

                    <img
                        src="{{ asset('Images/bawang-merah-vector.png') }}"
                        alt="Ilustrasi bawang merah Bawang Gemuk"
                        class="absolute inset-0 h-full w-full object-contain p-8 pb-20 drop-shadow-[0_22px_24px_rgba(111,35,65,.16)] sm:p-10 sm:pb-24"
                        loading="eager"
                        onerror="this.onerror=null;this.src='{{ asset('Images/placeholder.png') }}';"
                    >

                    <div class="absolute inset-x-4 bottom-4 z-10 rounded-2xl border border-white/70 bg-white/75 px-4 py-4 shadow-lg shadow-[#8e4c63]/5 backdrop-blur-xl sm:inset-x-6 sm:bottom-6 sm:px-5">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <p class="text-[9px] font-extrabold uppercase tracking-[.2em] text-[#b66b82]">Bawang Gemuk</p>
                                <p class="mt-1 text-sm font-extrabold text-ink-soft sm:text-base">Menghubungkan hasil panen dan kebutuhan pasar.</p>
                            </div>
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#fceaf0] text-lg text-[#c44e75]">✳</span>
                        </div>
                    </div>
                </div>

                <div class="absolute -left-3 top-[27%] hidden rounded-2xl border border-[#f1dce3] bg-white/95 px-4 py-3 shadow-xl shadow-[#81465c]/10 sm:block">
                    <p class="text-[9px] font-bold uppercase tracking-[.16em] text-muted">Fokus usaha</p>
                    <p class="mt-1 text-sm font-extrabold text-ink-soft">Perdagangan</p>
                </div>
                <div class="absolute -right-3 bottom-[27%] hidden rounded-2xl border border-[#e1eadf] bg-white/95 px-4 py-3 shadow-xl shadow-[#54734f]/10 sm:block">
                    <p class="text-[9px] font-bold uppercase tracking-[.16em] text-[#82927e]">Jaringan</p>
                    <p class="mt-1 text-sm font-extrabold text-[#526b4f]">Lintas kota</p>
                </div>
            </div>

        </div>
    </section>

    {{-- BUSINESS SNAPSHOT --}}
    <section class="relative z-10 border-y border-line bg-white">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-0 px-5 py-6 sm:grid-cols-3 sm:px-8 lg:px-10">
            <div class="flex items-center gap-4 border-b border-line px-2 py-4 sm:justify-center sm:border-b-0 sm:border-r sm:border-line sm:py-3">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-brand-soft text-xl">🌱</span>
                <div>
                    <p class="text-sm font-extrabold text-ink-soft">Bersama Petani</p>
                    <p class="mt-1 text-xs text-muted">Menghubungkan sumber hasil panen</p>
                </div>
            </div>
            <div class="flex items-center gap-4 border-b border-line px-2 py-4 sm:justify-center sm:border-b-0 sm:border-r sm:border-line sm:py-3">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-[#f1f5ee] text-xl">📦</span>
                <div>
                    <p class="text-sm font-extrabold text-ink-soft">Perdagangan</p>
                    <p class="mt-1 text-xs text-muted">Bawang merah dan benih</p>
                </div>
            </div>
            <div class="flex items-center gap-4 px-2 py-4 sm:justify-center sm:py-3">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-[#fff5e9] text-xl">🚚</span>
                <div>
                    <p class="text-sm font-extrabold text-ink-soft">Distribusi</p>
                    <p class="mt-1 text-xs text-muted">Menjangkau berbagai kota</p>
                </div>
            </div>
        </div>
    </section>

    {{-- INTRO / ABOUT --}}
    <section id="tentang" class="relative overflow-hidden bg-white py-20 sm:py-24 lg:py-28">
        <div class="pointer-events-none absolute -left-32 top-20 h-72 w-72 rounded-full bg-[#fcecf1] blur-3xl"></div>
        <div class="relative mx-auto grid w-full max-w-7xl grid-cols-1 items-center gap-12 px-5 sm:px-8 lg:grid-cols-[.9fr_1.1fr] lg:gap-20 lg:px-10">

            <div class="relative">
                <div class="rounded-[2rem] border border-line bg-gradient-to-br from-[#fff4f7] to-[#f3f6ef] p-7 sm:p-10">
                    <div class="flex items-center justify-between">
                        <span class="rounded-full bg-white/85 px-4 py-2 text-[9px] font-extrabold uppercase tracking-[.2em] text-[#b84b70]">Tentang Kami</span>
                        <span class="text-xs font-bold text-[#a48e97]">Sejak 2018</span>
                    </div>
                    <div class="mt-12">
                        <p class="text-5xl font-black tracking-[-.06em] text-[#cf5278] sm:text-6xl">2018<span class="text-2xl text-[#e8a8bc]">.</span></p>
                        <p class="mt-3 max-w-xs text-sm leading-7 text-muted">Perjalanan Bawang Gemuk dalam perdagangan bawang merah dan membangun hubungan dengan pasar.</p>
                    </div>
                    <div class="mt-10 flex items-center gap-3 border-t border-white/90 pt-6">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white text-lg">🤝</span>
                        <div>
                            <p class="text-xs font-extrabold text-ink-soft">Tumbuh melalui hubungan</p>
                            <p class="mt-1 text-[11px] text-muted">Petani · Pemasok · Pembeli</p>
                        </div>
                    </div>
                </div>
                <div class="absolute -bottom-4 -right-3 -z-10 h-28 w-28 rounded-full border border-[#e7d5dc]"></div>
            </div>

            <div>
                <div class="inline-flex items-center gap-2 text-[10px] font-extrabold uppercase tracking-[.24em] text-[#c44e75] sm:text-xs">
                    <span class="h-px w-7 bg-[#d94f78]"></span>
                    Mengenal Bawang Gemuk
                </div>
                <h2 class="mt-5 max-w-2xl text-3xl font-black leading-[1.12] tracking-[-.045em] text-ink sm:text-4xl lg:text-5xl">
                    Dari hasil panen, menjadi bagian dari perjalanan pasar.
                </h2>
                <p class="mt-6 max-w-2xl text-sm leading-8 text-muted sm:text-base">
                    Berawal pada tahun 2018, Bawang Gemuk menjalankan usaha perdagangan
                    bawang merah dengan membeli hasil panen dari petani dan menyalurkannya
                    kepada pasar serta pembeli. Kegiatan usaha juga mencakup penyediaan
                    benih dan penjajakan kerja sama perdagangan.
                </p>
                <p class="mt-4 max-w-2xl text-sm leading-8 text-muted sm:text-base">
                    Kami percaya hubungan yang baik antara petani, pemasok, dan pembeli
                    merupakan bagian penting dalam membangun kegiatan perdagangan yang
                    berkelanjutan.
                </p>
                <a href="{{ route('about') }}" class="link-arrow mt-8">
                    Kenali perjalanan kami <span aria-hidden="true">↗</span>
                </a>
            </div>

        </div>
    </section>

    {{-- PRODUCTS --}}
    <section id="produk" class="border-y border-line bg-brand-tint py-20 sm:py-24 lg:py-28">
        <div class="mx-auto w-full max-w-7xl px-5 sm:px-8 lg:px-10">
            <div class="mb-11 flex flex-col gap-5 md:flex-row md:items-end md:justify-between">
                <div class="max-w-2xl">
                    <div class="inline-flex items-center gap-2 text-[10px] font-extrabold uppercase tracking-[.24em] text-[#c44e75] sm:text-xs">
                        <span class="h-px w-7 bg-[#d94f78]"></span>
                        Produk & Layanan
                    </div>
                    <h2 class="mt-5 text-3xl font-black leading-tight tracking-[-.045em] text-ink sm:text-4xl lg:text-5xl">
                        Yang dibutuhkan untuk perdagangan dan budidaya.
                    </h2>
                    <p class="mt-5 max-w-xl text-sm leading-8 text-muted sm:text-base">
                        Temukan informasi produk Bawang Gemuk dan hubungi kami
                        untuk membicarakan kebutuhan serta ketersediaannya.
                    </p>
                </div>
                <a href="{{ route('products') }}" class="link-arrow">
                    Semua produk <span aria-hidden="true">↗</span>
                </a>
            </div>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <article class="group relative overflow-hidden rounded-[1.75rem] border border-line bg-white p-7 shadow-sm shadow-[#82485d]/[.03] transition-all duration-500 hover:-translate-y-1.5 hover:border-[#e8c2d0] hover:shadow-xl hover:shadow-[#82485d]/[.08] sm:p-9">
                    <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-brand-soft transition-transform duration-500 group-hover:scale-125"></div>
                    <div class="relative">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-extrabold tracking-[.2em] text-[#c44e75]">01 / KONSUMSI</span>
                            <span class="rounded-full bg-[#fff3f6] px-3 py-1.5 text-[10px] font-bold text-[#a56b7e]">Perdagangan</span>
                        </div>
                        <div class="mt-8 flex h-16 w-16 items-center justify-center rounded-2xl bg-brand-soft text-3xl">🧅</div>
                        <h3 class="mt-6 text-2xl font-black tracking-tight text-ink-soft">Bawang Merah</h3>
                        <p class="mt-3 max-w-md text-sm leading-7 text-muted">
                            Bawang merah untuk kebutuhan pasar, pedagang,
                            pembeli grosir, dan kebutuhan perdagangan lainnya.
                        </p>
                        <a href="{{ route('products') }}" class="link-arrow mt-7">
                            Tanyakan produk <span aria-hidden="true">↗</span>
                        </a>
                    </div>
                </article>

                <article class="group relative overflow-hidden rounded-[1.75rem] border border-[#e7ece3] bg-white p-7 shadow-sm shadow-[#54734f]/[.03] transition-all duration-500 hover:-translate-y-1.5 hover:border-[#cbdac5] hover:shadow-xl hover:shadow-[#54734f]/[.08] sm:p-9">
                    <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-[#f1f6ee] transition-transform duration-500 group-hover:scale-125"></div>
                    <div class="relative">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-extrabold tracking-[.2em] text-[#6e8a68]">02 / BUDIDAYA</span>
                            <span class="rounded-full bg-[#f1f6ee] px-3 py-1.5 text-[10px] font-bold text-[#71866c]">Benih</span>
                        </div>
                        <div class="mt-8 flex h-16 w-16 items-center justify-center rounded-2xl bg-[#f1f6ee] text-3xl">🌱</div>
                        <h3 class="mt-6 text-2xl font-black tracking-tight text-ink-soft">Benih Bawang Merah</h3>
                        <p class="mt-3 max-w-md text-sm leading-7 text-muted">
                            Informasi dan penyediaan benih bawang merah
                            untuk kebutuhan penanaman dan budidaya.
                        </p>
                        <a href="{{ route('education') }}" class="link-arrow link-arrow-green mt-7">
                            Pelajari varietas benih <span aria-hidden="true">↗</span>
                        </a>
                    </div>
                </article>
            </div>
        </div>
    </section>

    {{-- HOW IT WORKS --}}
    <section class="bg-white py-20 sm:py-24 lg:py-28">
        <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-10">
            <div class="mx-auto max-w-2xl text-center">
                <div class="inline-flex items-center gap-2 text-[10px] font-extrabold uppercase tracking-[.24em] text-[#c44e75] sm:text-xs">
                    <span class="h-px w-7 bg-[#d94f78]"></span>
                    Alur Perdagangan
                    <span class="h-px w-7 bg-[#d94f78]"></span>
                </div>
                <h2 class="mt-5 text-3xl font-black leading-tight tracking-[-.045em] text-ink sm:text-4xl lg:text-5xl">
                    Menghubungkan setiap bagian dalam rantai pasok.
                </h2>
                <p class="mt-5 text-sm leading-8 text-muted sm:text-base">
                    Kegiatan perdagangan Bawang Gemuk berjalan melalui hubungan
                    antara sumber hasil panen, proses perdagangan, dan kebutuhan pasar.
                </p>
            </div>

            <div class="mt-12 grid grid-cols-1 gap-4 md:grid-cols-3 md:gap-5">
                <article class="rounded-[1.5rem] border border-line bg-[#fff9fb] p-7 sm:p-8">
                    <div class="flex items-center justify-between">
                        <span class="text-[10px] font-extrabold tracking-[.2em] text-[#c44e75]">LANGKAH 01</span>
                        <span class="text-2xl">🌱</span>
                    </div>
                    <h3 class="mt-8 text-xl font-black text-ink-soft">Petani & Pemasok</h3>
                    <p class="mt-3 text-sm leading-7 text-muted">
                        Hasil panen bawang merah diperoleh melalui hubungan
                        dengan petani dan pemasok.
                    </p>
                </article>

                <article class="rounded-[1.5rem] border border-[#e9eee5] bg-[#f8fbf6] p-7 sm:p-8">
                    <div class="flex items-center justify-between">
                        <span class="text-[10px] font-extrabold tracking-[.2em] text-[#6e8a68]">LANGKAH 02</span>
                        <span class="text-2xl">📦</span>
                    </div>
                    <h3 class="mt-8 text-xl font-black text-ink-soft">Perdagangan</h3>
                    <p class="mt-3 text-sm leading-7 text-muted">
                        Produk diperdagangkan untuk memenuhi kebutuhan
                        pembeli dan mitra usaha.
                    </p>
                </article>

                <article class="rounded-[1.5rem] border border-[#f2e9dc] bg-[#fffbf5] p-7 sm:p-8">
                    <div class="flex items-center justify-between">
                        <span class="text-[10px] font-extrabold tracking-[.2em] text-[#b48750]">LANGKAH 03</span>
                        <span class="text-2xl">🚚</span>
                    </div>
                    <h3 class="mt-8 text-xl font-black text-ink-soft">Pasar & Pembeli</h3>
                    <p class="mt-3 text-sm leading-7 text-muted">
                        Bawang merah disalurkan menuju pasar dan pembeli
                        di berbagai kota tujuan.
                    </p>
                </article>
            </div>

            <div class="mt-9 text-center">
                <a href="{{ route('partnership') }}" class="link-arrow">
                    Pelajari peluang kemitraan <span aria-hidden="true">↗</span>
                </a>
            </div>
        </div>
    </section>

    {{-- DISTRIBUTION --}}
    <section class="relative isolate overflow-hidden bg-[#f5f8f2] py-20 sm:py-24 lg:py-28">
        <div class="pointer-events-none absolute -right-24 -top-24 -z-10 h-80 w-80 rounded-full bg-[#e2ebdc] blur-3xl"></div>
        <div class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-12 px-5 sm:px-8 lg:grid-cols-[.9fr_1.1fr] lg:gap-20 lg:px-10">
            <div>
                <div class="inline-flex items-center gap-2 text-[10px] font-extrabold uppercase tracking-[.24em] text-[#688362] sm:text-xs">
                    <span class="h-px w-7 bg-[#829b7b]"></span>
                    Jangkauan Distribusi
                </div>
                <h2 class="mt-5 text-3xl font-black leading-tight tracking-[-.045em] text-[#354235] sm:text-4xl lg:text-5xl">
                    Menjangkau pasar di berbagai kota Pulau Jawa.
                </h2>
                <p class="mt-5 text-sm leading-8 text-[#788477] sm:text-base">
                    Bawang Gemuk menyalurkan bawang merah ke sejumlah tujuan
                    distribusi. Jaringan ini menjadi bagian dari upaya
                    menghubungkan hasil panen dengan kebutuhan pasar.
                </p>
                <a href="{{ route('contact') }}" class="link-arrow link-arrow-green mt-8">
                    Tanyakan distribusi <span aria-hidden="true">↗</span>
                </a>
            </div>

            <div class="rounded-[2rem] border border-[#e2eadd] bg-white/80 p-6 shadow-sm shadow-[#536b4e]/[.04] sm:p-9">
                <div class="flex items-center justify-between gap-4 border-b border-[#edf1e9] pb-5">
                    <div>
                        <p class="text-[10px] font-extrabold uppercase tracking-[.2em] text-[#82927e]">Kota Tujuan</p>
                        <p class="mt-1 text-lg font-black text-[#3e4d3d]">Jaringan distribusi</p>
                    </div>
                    <span class="rounded-full bg-[#edf4e9] px-3 py-2 text-[10px] font-extrabold text-[#6d8767]">Pulau Jawa</span>
                </div>
                <div class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-3">
                    @foreach (['Solo', 'Semarang', 'Yogyakarta', 'Wonogiri', 'Malang', 'Surabaya', 'Jakarta'] as $city)
                        <div class="flex items-center gap-2 rounded-xl border border-[#edf1e9] bg-[#fbfcfa] px-3 py-3 text-xs font-bold text-[#5e705a] sm:px-4 sm:py-4">
                            <span class="h-2 w-2 shrink-0 rounded-full bg-[#91a98a]"></span>
                            {{ $city }}
                        </div>
                    @endforeach
                </div>
                <p class="mt-5 text-[11px] leading-6 text-[#899587]">
                    Tujuan distribusi yang disebutkan merupakan gambaran jaringan
                    perdagangan Bawang Gemuk. Ketersediaan dan pengiriman dapat
                    dikonfirmasi sesuai kebutuhan transaksi.
                </p>
            </div>
        </div>
    </section>

    {{-- WHY PARTNER --}}
    <section class="bg-white py-20 sm:py-24 lg:py-28">
        <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-10">
            <div class="grid grid-cols-1 gap-10 lg:grid-cols-[.85fr_1.15fr] lg:gap-16">
                <div>
                    <div class="inline-flex items-center gap-2 text-[10px] font-extrabold uppercase tracking-[.24em] text-[#c44e75] sm:text-xs">
                        <span class="h-px w-7 bg-[#d94f78]"></span>
                        Mengapa Bermitra
                    </div>
                    <h2 class="mt-5 text-3xl font-black leading-tight tracking-[-.045em] text-ink sm:text-4xl">
                        Hubungan usaha yang dibangun lewat komunikasi.
                    </h2>
                    <p class="mt-5 text-sm leading-8 text-muted sm:text-base">
                        Setiap kebutuhan perdagangan bisa berbeda. Karena itu,
                        komunikasi menjadi langkah awal untuk membicarakan produk,
                        jumlah kebutuhan, tujuan pengiriman, dan peluang kerja sama.
                    </p>
                    <a href="{{ route('contact') }}" class="link-arrow mt-7">
                        Bicarakan kebutuhan Anda <span aria-hidden="true">↗</span>
                    </a>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <article class="rounded-[1.5rem] border border-line bg-[#fff9fb] p-6 sm:p-7">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-white text-xl shadow-sm">💬</span>
                        <h3 class="mt-5 text-base font-extrabold text-ink-soft">Komunikasi langsung</h3>
                        <p class="mt-2 text-sm leading-7 text-muted">Diskusikan kebutuhan produk dan informasi perdagangan secara langsung.</p>
                    </article>
                    <article class="rounded-[1.5rem] border border-[#e8eee5] bg-[#f8fbf6] p-6 sm:p-7">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-white text-xl shadow-sm">🧺</span>
                        <h3 class="mt-5 text-base font-extrabold text-ink-soft">Pilihan kebutuhan</h3>
                        <p class="mt-2 text-sm leading-7 text-muted">Informasi bawang merah konsumsi maupun benih bawang merah.</p>
                    </article>
                    <article class="rounded-[1.5rem] border border-[#f2e9dc] bg-[#fffbf5] p-6 sm:p-7">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-white text-xl shadow-sm">🚛</span>
                        <h3 class="mt-5 text-base font-extrabold text-ink-soft">Pembahasan distribusi</h3>
                        <p class="mt-2 text-sm leading-7 text-muted">Bicarakan kota tujuan dan kebutuhan pengiriman sebelum transaksi.</p>
                    </article>
                    <article class="rounded-[1.5rem] border border-[#e8e5f0] bg-[#faf9fd] p-6 sm:p-7">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-white text-xl shadow-sm">🤝</span>
                        <h3 class="mt-5 text-base font-extrabold text-ink-soft">Peluang kemitraan</h3>
                        <p class="mt-2 text-sm leading-7 text-muted">Terbuka untuk membicarakan kerja sama dengan petani dan pelaku perdagangan.</p>
                    </article>
                </div>
            </div>
        </div>
    </section>

    {{-- KNOWLEDGE CENTER --}}
    <section class="border-y border-[#e8eee5] bg-[#f8fbf6] py-20 sm:py-24">
        <div class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-10 px-5 sm:px-8 lg:grid-cols-[1fr_auto] lg:gap-16 lg:px-10">
            <div class="max-w-3xl">
                <div class="inline-flex items-center gap-2 text-[10px] font-extrabold uppercase tracking-[.24em] text-[#688362] sm:text-xs">
                    <span class="h-px w-7 bg-[#829b7b]"></span>
                    Pusat Pengetahuan
                </div>
                <h2 class="mt-5 text-3xl font-black leading-tight tracking-[-.045em] text-[#354235] sm:text-4xl">
                    Kenali varietas dan benih bawang merah.
                </h2>
                <p class="mt-5 max-w-2xl text-sm leading-8 text-[#788477] sm:text-base">
                    Temukan informasi pengenalan berbagai varietas bawang merah,
                    karakteristik benih, dan wawasan dasar budidaya melalui
                    halaman edukasi Bawang Gemuk.
                </p>
            </div>
            <a href="{{ route('education') }}" class="btn btn-green">
                Jelajahi Edukasi <span aria-hidden="true">↗</span>
            </a>
        </div>
    </section>

    {{-- FINAL CTA --}}
    <section id="kontak" class="relative isolate overflow-hidden bg-gradient-to-br from-[#b83d65] via-[#cf5278] to-[#e58aa5] py-20 sm:py-24">
        <div class="pointer-events-none absolute -right-24 -top-32 -z-10 h-96 w-96 rounded-full border border-white/20"></div>
        <div class="pointer-events-none absolute -right-8 -top-16 -z-10 h-64 w-64 rounded-full border border-white/15"></div>
        <div class="pointer-events-none absolute -bottom-40 -left-20 -z-10 h-80 w-80 rounded-full bg-white/10 blur-3xl"></div>

        <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-8 px-5 sm:px-8 md:flex-row md:items-center lg:px-10">
            <div class="max-w-2xl">
                <p class="text-[10px] font-extrabold uppercase tracking-[.25em] text-white/75 sm:text-xs">Mari Terhubung</p>
                <h2 class="mt-4 text-3xl font-black leading-tight tracking-[-.045em] text-white sm:text-4xl lg:text-5xl">
                    Punya kebutuhan bawang merah atau ingin bekerja sama?
                </h2>
                <p class="mt-5 max-w-xl text-sm leading-8 text-white/85 sm:text-base">
                    Ceritakan kebutuhan produk, benih, distribusi, atau peluang
                    kemitraan Anda. Kami siap menerima pertanyaan dan berdiskusi.
                </p>
            </div>
            <div class="flex w-full shrink-0 flex-col gap-3 sm:w-auto sm:flex-row">
                <a href="{{ route('contact') }}" class="btn btn-light">
                    Hubungi Kami <span aria-hidden="true">↗</span>
                </a>
                <a href="{{ route('products') }}" class="btn btn-glass">
                    Lihat Produk
                </a>
            </div>
        </div>
    </section>

</main>

@endsection