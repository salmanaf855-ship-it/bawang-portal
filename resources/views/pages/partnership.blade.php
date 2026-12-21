@extends('layouts.page')

@section('title', 'Kemitraan Petani — Bawang Gemuk')

@section('label', 'KEMITRAAN PERTANIAN')

@section('heading')
Mari tumbuh bersama petani.
@endsection

@section('description')
Menghubungkan hasil panen petani dengan kebutuhan perdagangan melalui komunikasi,
penawaran yang jelas, dan kerja sama berdasarkan kesepakatan bersama.
@endsection

@section('page-content')

@php
    $steps = [
        ['01', 'Mulai komunikasi', 'Hubungi Bawang Gemuk dan sampaikan rencana penawaran hasil panen atau kebutuhan benih.'],
        ['02', 'Sampaikan informasi', 'Ceritakan varietas, perkiraan jumlah, kondisi bawang, lokasi, dan waktu panen.'],
        ['03', 'Diskusikan penawaran', 'Bicarakan harga, kualitas, kebutuhan, waktu pengambilan, dan ketentuan transaksi.'],
        ['04', 'Bangun kesepakatan', 'Jika penawaran dan kebutuhan sesuai, proses pembelian dapat dilanjutkan berdasarkan kesepakatan kedua pihak.'],
    ];

    $benefits = [
        [
            'number' => '01',
            'icon' => '🤝',
            'title' => 'Komunikasi terbuka',
            'description' => 'Petani dapat menyampaikan informasi hasil panen dan mendiskusikan penawaran secara langsung.'
        ],
        [
            'number' => '02',
            'icon' => '🌾',
            'title' => 'Informasi lebih jelas',
            'description' => 'Pembahasan jenis, kualitas, jumlah, dan waktu panen membantu proses penawaran lebih terarah.'
        ],
        [
            'number' => '03',
            'icon' => '🧅',
            'title' => 'Peluang perdagangan',
            'description' => 'Penawaran hasil panen dapat dibicarakan sesuai kebutuhan perdagangan dan kondisi yang berlaku.'
        ],
    ];

    $requirements = [
        'Nama petani atau kelompok tani',
        'Jenis atau varietas bawang merah',
        'Perkiraan jumlah hasil panen',
        'Kondisi dan kualitas bawang',
        'Lokasi lahan atau hasil panen',
        'Perkiraan waktu panen',
    ];

    $markets = [
        'Solo',
        'Semarang',
        'Yogyakarta',
        'Wonogiri',
        'Malang',
        'Surabaya',
        'Jakarta',
    ];
@endphp

<div class="partnership-page space-y-16 sm:space-y-20 lg:space-y-24">

    {{-- HERO --}}
    <section class="relative isolate overflow-hidden rounded-[28px] bg-ink text-white shadow-xl shadow-[#4a2635]/10">

        <div class="pointer-events-none absolute -right-20 -top-28 h-80 w-80 rounded-full border border-white/10"></div>
        <div class="pointer-events-none absolute -right-5 -top-14 h-52 w-52 rounded-full border border-white/10"></div>
        <div class="pointer-events-none absolute -bottom-32 -left-16 h-72 w-72 rounded-full bg-[#d94f78]/20 blur-3xl"></div>

        <div class="relative grid gap-9 px-6 py-9 sm:px-9 sm:py-12 lg:grid-cols-[1.1fr_.9fr] lg:items-center lg:gap-12 lg:px-14 lg:py-14">

            <div>
                <div class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/[0.06] px-3.5 py-2 text-[9px] font-extrabold uppercase tracking-[2px] text-[#f2b7c9]">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#e87999]"></span>
                    Ruang kemitraan Bawang Gemuk
                </div>

                <h2 class="mt-7 max-w-2xl text-3xl font-extrabold leading-[1.13] tracking-tight sm:text-4xl lg:text-[48px]">
                    Hasil panen punya cerita.
                    <span class="text-[#f08aaa]">Mari kita hubungkan.</span>
                </h2>

                <p class="mt-5 max-w-xl text-sm leading-8 text-white/70 sm:text-[15px]">
                    Kami terbuka untuk berkomunikasi dengan petani yang ingin
                    menawarkan hasil panen bawang merah, mencari informasi benih,
                    atau menjajaki peluang kerja sama perdagangan.
                </p>

                <div class="mt-8 flex flex-wrap gap-3">

                    <a href="{{ route('contact') }}" class="btn btn-primary">
                        <span>Mulai komunikasi</span>
                        <span aria-hidden="true">↗</span>
                    </a>

                    <a href="#alur-kemitraan" class="btn btn-glass">
                        <span>Pelajari alurnya</span>
                    </a>

                </div>

                <div class="mt-9 flex flex-wrap gap-x-6 gap-y-3 border-t border-white/10 pt-6 text-[10px] font-semibold tracking-wide text-white/55">
                    <span>✓ Komunikasi langsung</span>
                    <span>✓ Penawaran terbuka</span>
                    <span>✓ Kesepakatan bersama</span>
                </div>
            </div>

            <div class="relative">
                <div class="overflow-hidden rounded-2xl border border-white/15 bg-white/5 p-2 shadow-2xl">
                    <img
                        src="{{ asset('Images/about/01-hasil-bawang.jpg') }}"
                        alt="Hasil panen bawang merah Bawang Gemuk"
                        class="h-[260px] w-full rounded-xl object-cover sm:h-[340px] lg:h-[390px]"
                        onerror="this.onerror=null;this.src='{{ asset('Images/placeholder.png') }}';"
                    >
                </div>

                <div class="absolute -bottom-5 left-4 right-4 rounded-xl border border-white/15 bg-[#49323d]/95 p-4 shadow-xl backdrop-blur sm:left-8 sm:right-8">
                    <p class="text-[9px] font-extrabold uppercase tracking-[2px] text-[#f0a6bc]">
                        Bawang Gemuk
                    </p>
                    <p class="mt-1 text-sm font-bold text-white">
                        Dari petani untuk pasar.
                    </p>
                </div>
            </div>

        </div>
    </section>


    {{-- DOKUMENTASI --}}
    <section>

        <div class="max-w-2xl">
            <span class="text-[10px] font-extrabold uppercase tracking-[2.5px] text-[#c9436b]">
                Aktivitas usaha
            </span>

            <h2 class="mt-3 text-2xl font-extrabold tracking-tight text-ink sm:text-3xl">
                Mengenal proses perdagangan kami.
            </h2>

            <p class="mt-3 text-sm leading-8 text-muted">
                Perdagangan bawang merah melibatkan berbagai proses,
                mulai dari hasil panen, pembelian, hingga persiapan
                produk untuk memenuhi kebutuhan pasar.
            </p>
        </div>

        <div class="mt-7 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">

            <article class="group overflow-hidden rounded-2xl border border-line bg-white">
                <div class="overflow-hidden">
                    <img src="{{ asset('Images/about/01-hasil-bawang.jpg') }}"
                         alt="Hasil panen bawang merah"
                         class="h-56 w-full object-cover transition duration-500 group-hover:scale-105"
                         onerror="this.onerror=null;this.src='{{ asset('Images/placeholder.png') }}';"
                         loading="lazy">
                </div>
                <div class="p-5">
                    <span class="text-[9px] font-extrabold uppercase tracking-[1.8px] text-[#c9436b]">01 / HASIL PANEN</span>
                    <h3 class="mt-2 text-base font-extrabold text-ink">Hasil bawang merah</h3>
                    <p class="mt-2 text-xs leading-7 text-muted">
                        Hasil panen menjadi bagian penting dalam kegiatan perdagangan bawang merah.
                    </p>
                </div>
            </article>

            <article class="group overflow-hidden rounded-2xl border border-line bg-white">
                <div class="overflow-hidden">
                    <img src="{{ asset('Images/about/02-pembelian-petani.jpg') }}"
                         alt="Aktivitas pembelian bawang dari petani"
                         class="h-56 w-full object-cover transition duration-500 group-hover:scale-105"
                         onerror="this.onerror=null;this.src='{{ asset('Images/placeholder.png') }}';"
                         loading="lazy">
                </div>
                <div class="p-5">
                    <span class="text-[9px] font-extrabold uppercase tracking-[1.8px] text-[#c9436b]">02 / PEMBELIAN</span>
                    <h3 class="mt-2 text-base font-extrabold text-ink">Pembelian dari petani</h3>
                    <p class="mt-2 text-xs leading-7 text-muted">
                        Komunikasi dan penawaran menjadi awal pembahasan pembelian hasil panen.
                    </p>
                </div>
            </article>

            <article class="group overflow-hidden rounded-2xl border border-line bg-white sm:col-span-2 lg:col-span-1">
                <div class="overflow-hidden">
                    <img src="{{ asset('Images/about/03-proses-sortir.jpg') }}"
                         alt="Proses penyortiran bawang merah"
                         class="h-56 w-full object-cover transition duration-500 group-hover:scale-105"
                         onerror="this.onerror=null;this.src='{{ asset('Images/placeholder.png') }}';"
                         loading="lazy">
                </div>
                <div class="p-5">
                    <span class="text-[9px] font-extrabold uppercase tracking-[1.8px] text-[#c9436b]">03 / PERSIAPAN</span>
                    <h3 class="mt-2 text-base font-extrabold text-ink">Proses penyortiran</h3>
                    <p class="mt-2 text-xs leading-7 text-muted">
                        Persiapan produk merupakan bagian dari kegiatan perdagangan sebelum distribusi.
                    </p>
                </div>
            </article>

        </div>
    </section>


    {{-- BENTUK KEMITRAAN --}}
    <section>

        <div class="mb-7 max-w-2xl">
            <span class="text-[10px] font-extrabold uppercase tracking-[2.5px] text-[#c9436b]">
                Bentuk komunikasi
            </span>

            <h2 class="mt-3 text-2xl font-extrabold tracking-tight text-ink sm:text-3xl">
                Apa yang bisa kita bicarakan?
            </h2>

            <p class="mt-3 text-sm leading-8 text-muted">
                Sampaikan kebutuhan atau rencana Anda. Kami akan membantu
                mengarahkan pembicaraan sesuai informasi produk dan peluang
                kerja sama yang tersedia.
            </p>
        </div>

        <div class="grid gap-5 md:grid-cols-2">

            <article class="group rounded-2xl border border-line bg-white p-6 transition duration-300 hover:-translate-y-1 hover:border-[#e9b8c8] hover:shadow-xl hover:shadow-[#a83c5e]/[0.06] sm:p-8">

                <div class="flex items-start justify-between">
                    <span class="text-[10px] font-extrabold tracking-[2px] text-[#c9436b]">01 / HASIL PANEN</span>
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-brand-soft text-2xl">🧅</span>
                </div>

                <h3 class="mt-6 text-xl font-extrabold text-ink">Penawaran bawang merah</h3>

                <p class="mt-3 text-sm leading-7 text-muted">
                    Petani dapat menyampaikan informasi hasil panen,
                    mulai dari jenis bawang, perkiraan jumlah, kualitas,
                    lokasi, hingga waktu panen.
                </p>

                <a href="{{ route('contact') }}" class="link-arrow mt-5">
                    <span>Sampaikan penawaran</span>
                    <span>↗</span>
                </a>
            </article>

            <article class="group rounded-2xl border border-line bg-white p-6 transition duration-300 hover:-translate-y-1 hover:border-[#e9b8c8] hover:shadow-xl hover:shadow-[#a83c5e]/[0.06] sm:p-8">

                <div class="flex items-start justify-between">
                    <span class="text-[10px] font-extrabold tracking-[2px] text-[#71864f]">02 / BENIH & BUDIDAYA</span>
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#f1f4e9] text-2xl">🌱</span>
                </div>

                <h3 class="mt-6 text-xl font-extrabold text-ink">Informasi benih bawang</h3>

                <p class="mt-3 text-sm leading-7 text-muted">
                    Diskusikan kebutuhan benih bawang merah dan tanyakan
                    informasi mengenai pilihan produk serta ketersediaannya.
                </p>

                <a href="{{ route('contact') }}" class="link-arrow mt-5">
                    <span>Tanyakan informasi benih</span>
                    <span>↗</span>
                </a>
            </article>

        </div>
    </section>


    {{-- ALUR KEMITRAAN --}}
    <section id="alur-kemitraan" class="scroll-mt-28">

        <div class="max-w-2xl">
            <span class="text-[10px] font-extrabold uppercase tracking-[2.5px] text-[#c9436b]">
                Alur kemitraan
            </span>

            <h2 class="mt-3 text-2xl font-extrabold tracking-tight text-ink sm:text-3xl">
                Sederhana, jelas, dan dibicarakan bersama.
            </h2>

            <p class="mt-3 text-sm leading-8 text-muted">
                Setiap penawaran dimulai dari komunikasi. Informasi yang lengkap
                membantu kedua pihak memahami kebutuhan sebelum mengambil keputusan.
            </p>
        </div>

        <div class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">

            @foreach ($steps as $step)
                <article class="group rounded-2xl border border-line bg-white p-5 transition duration-300 hover:-translate-y-1 hover:border-[#e9b8c8] hover:shadow-lg hover:shadow-[#a83c5e]/[0.05] sm:p-6">

                    <div class="flex items-center justify-between">
                        <span class="text-[9px] font-extrabold uppercase tracking-[1.8px] text-[#b77b8e]">Tahap</span>
                        <span class="text-2xl font-extrabold text-[#efd5de] transition group-hover:text-[#d94f78]">{{ $step[0] }}</span>
                    </div>

                    <div class="mt-5 h-1 w-9 rounded-full bg-[#d94f78] transition-all duration-300 group-hover:w-14"></div>

                    <h3 class="mt-5 text-base font-extrabold text-ink">{{ $step[1] }}</h3>

                    <p class="mt-2 text-xs leading-7 text-muted">{{ $step[2] }}</p>

                </article>
            @endforeach

        </div>
    </section>


    {{-- PRINSIP KEMITRAAN --}}
    <section class="rounded-[26px] bg-[#fff7f9] px-5 py-9 sm:px-8 sm:py-11 lg:px-10">

        <div class="max-w-2xl">
            <span class="text-[10px] font-extrabold uppercase tracking-[2.5px] text-[#c9436b]">
                Prinsip kerja sama
            </span>

            <h2 class="mt-3 text-2xl font-extrabold tracking-tight text-ink sm:text-3xl">
                Hubungan baik dimulai dari hal yang jelas.
            </h2>

            <p class="mt-3 text-sm leading-8 text-muted">
                Kami percaya proses perdagangan yang baik membutuhkan komunikasi
                dan pemahaman yang sama antara pihak-pihak yang terlibat.
            </p>
        </div>

        <div class="mt-7 grid gap-4 md:grid-cols-3">

            @foreach ($benefits as $benefit)
                <article class="rounded-2xl border border-[#f2e2e8] bg-white p-6 transition duration-300 hover:-translate-y-1 hover:shadow-lg hover:shadow-[#a83c5e]/[0.05]">

                    <div class="flex items-center justify-between">
                        <span class="text-[9px] font-extrabold tracking-[1.8px] text-[#b77b8e]">{{ $benefit['number'] }} / KEMITRAAN</span>
                        <span class="text-xl">{{ $benefit['icon'] }}</span>
                    </div>

                    <h3 class="mt-6 text-base font-extrabold text-ink">
                        {{ $benefit['title'] }}
                    </h3>

                    <p class="mt-2 text-xs leading-7 text-muted">
                        {{ $benefit['description'] }}
                    </p>

                </article>
            @endforeach

        </div>
    </section>


    {{-- INFORMASI PENAWARAN --}}
    <section class="grid gap-8 lg:grid-cols-[.85fr_1.15fr] lg:items-center">

        <div>
            <span class="text-[10px] font-extrabold uppercase tracking-[2.5px] text-[#c9436b]">
                Persiapan penawaran
            </span>

            <h2 class="mt-3 text-2xl font-extrabold leading-tight tracking-tight text-ink sm:text-3xl">
                Siapkan informasi hasil panen Anda.
            </h2>

            <p class="mt-3 text-sm leading-8 text-muted">
                Beberapa informasi berikut dapat membantu pembicaraan
                menjadi lebih terarah. Tidak harus semuanya tersedia
                sejak awal.
            </p>

            <a href="{{ route('contact') }}" class="btn btn-primary mt-6">
                <span>Hubungi tim kami</span>
                <span>↗</span>
            </a>
        </div>

        <div class="grid gap-3 sm:grid-cols-2">

            @foreach ($requirements as $index => $requirement)
                <div class="flex min-h-[66px] items-center gap-3 rounded-xl border border-line bg-white p-4 transition duration-200 hover:border-[#e9b8c8]">

                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-brand-soft text-[10px] font-extrabold text-[#c9436b]">
                        {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                    </span>

                    <span class="text-xs font-semibold leading-6 text-[#5c4d54]">
                        {{ $requirement }}
                    </span>

                </div>
            @endforeach

        </div>
    </section>


    {{-- JARINGAN DISTRIBUSI --}}
    <section>

        <div class="max-w-2xl">
            <span class="text-[10px] font-extrabold uppercase tracking-[2.5px] text-[#c9436b]">
                Jaringan perdagangan
            </span>

            <h2 class="mt-3 text-2xl font-extrabold tracking-tight text-ink sm:text-3xl">
                Hasil panen terhubung ke berbagai wilayah.
            </h2>

            <p class="mt-3 text-sm leading-8 text-muted">
                Bawang Gemuk telah mendistribusikan bawang merah ke
                berbagai wilayah di Pulau Jawa, termasuk beberapa
                kota berikut.
            </p>
        </div>

        <div class="mt-7 overflow-hidden rounded-2xl border border-line bg-white p-5 sm:p-7">

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h3 class="text-base font-extrabold text-ink">Wilayah distribusi</h3>
                    <p class="mt-1 text-xs leading-6 text-muted">
                        Beberapa tujuan distribusi Bawang Gemuk.
                    </p>
                </div>

                <span class="inline-flex w-fit items-center gap-2 rounded-full bg-brand-soft px-3 py-2 text-[9px] font-extrabold uppercase tracking-[1.5px] text-[#b83d63]">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#d94f78]"></span>
                    Pulau Jawa
                </span>
            </div>

            <div class="mt-6 flex flex-wrap gap-2.5">
                @foreach ($markets as $market)
                    <span class="rounded-full border border-[#f0dce4] bg-[#fff9fb] px-4 py-2.5 text-xs font-bold text-[#8f3d59] transition duration-200 hover:border-[#d94f78] hover:bg-brand-soft">
                        {{ $market }}
                    </span>
                @endforeach

                <span class="rounded-full border border-dashed border-[#e5cbd4] px-4 py-2.5 text-xs font-semibold text-muted">
                    Dan wilayah lainnya
                </span>
            </div>

        </div>
    </section>


    {{-- CATATAN --}}
    <aside class="flex gap-4 rounded-2xl border border-[#efe5dc] bg-[#fcfaf7] p-5 sm:p-6">

        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#f3e9df] text-sm font-extrabold text-[#9b7357]">
            i
        </div>

        <div>
            <h3 class="text-xs font-extrabold text-ink-soft">
                Hal yang perlu diketahui
            </h3>

            <p class="mt-2 text-xs leading-7 text-muted">
                Penyampaian penawaran hasil panen tidak berarti pembelian
                otomatis disetujui. Kebutuhan, kualitas produk, harga,
                waktu pengambilan, dan ketentuan transaksi akan dibicarakan
                terlebih dahulu dan hanya dilanjutkan apabila disepakati
                oleh kedua pihak.
            </p>
        </div>

    </aside>


    {{-- CTA PENUTUP --}}
    <section class="relative isolate overflow-hidden rounded-[28px] bg-gradient-to-br from-[#a92e56] via-[#c9436b] to-[#df7393] px-6 py-11 text-white shadow-xl shadow-[#a92e56]/15 sm:px-10 sm:py-14">

        <div class="pointer-events-none absolute -left-16 -top-24 h-64 w-64 rounded-full border border-white/15"></div>
        <div class="pointer-events-none absolute -right-16 -bottom-28 h-72 w-72 rounded-full border border-white/15"></div>

        <div class="relative mx-auto max-w-2xl text-center">

            <span class="text-[9px] font-extrabold uppercase tracking-[2.7px] text-white/75">
                Kemitraan Bawang Gemuk
            </span>

            <h2 class="mt-4 text-2xl font-extrabold leading-tight tracking-tight sm:text-4xl">
                Ada hasil panen yang ingin ditawarkan?
            </h2>

            <p class="mx-auto mt-4 max-w-xl text-sm leading-8 text-white/80">
                Ceritakan kebutuhan dan rencana Anda. Mari mulai dari
                percakapan untuk melihat peluang kerja sama yang memungkinkan.
            </p>

            <a href="{{ route('contact') }}" class="btn btn-light mt-8">
                <span>Hubungi Bawang Gemuk</span>
                <span aria-hidden="true">↗</span>
            </a>

        </div>
    </section>

</div>

@endsection