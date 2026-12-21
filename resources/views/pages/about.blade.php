@extends('layouts.page')

@section('title', 'Tentang Kami — Bawang Gemuk')

@section('label', 'MENGENAL BAWANG GEMUK')

@section('heading')
Tumbuh bersama petani,<br class="hidden sm:block">
bergerak melayani pasar.
@endsection

@section('description')
Mengenal perjalanan Bawang Gemuk dalam membangun hubungan dengan petani,
menyediakan hasil pertanian, dan mendistribusikan bawang merah ke berbagai pasar.
@endsection

@section('page-content')

@php
    $aboutPhotos = [
        ['src' => 'Images/about/01-hasil-bawang.jpg', 'title' => 'Hasil Bawang Merah', 'desc' => 'Hasil pertanian yang menjadi bagian dari kegiatan usaha kami.'],
        ['src' => 'Images/about/02-pembelian-petani.jpg', 'title' => 'Bersama Petani', 'desc' => 'Menjalin hubungan langsung dengan para petani.'],
        ['src' => 'Images/about/03-proses-sortir.jpg', 'title' => 'Proses Pemilihan', 'desc' => 'Persiapan produk sebelum dipasarkan.'],
        ['src' => 'Images/about/04-pengemasan.jpg', 'title' => 'Persiapan Produk', 'desc' => 'Penanganan produk sebelum proses pengiriman.'],
        ['src' => 'Images/about/05-pengiriman.jpg', 'title' => 'Distribusi', 'desc' => 'Menghubungkan hasil pertanian dengan pasar.'],
        ['src' => 'Images/about/06-stok-usaha.jpg', 'title' => 'Kegiatan Usaha', 'desc' => 'Bagian dari aktivitas perdagangan bawang merah.'],
        ['src' => 'Images/about/07-tim-bawang-gemuk.jpg', 'title' => 'Bawang Gemuk', 'desc' => 'Perjalanan usaha yang dibangun bersama.'],
        ['src' => 'Images/about/08-persiapan-pengiriman.jpg', 'title' => 'Persiapan Pengiriman', 'desc' => 'Persiapan produk sebelum didistribusikan kepada pelanggan dan mitra.'],
    ];

    $services = [
        ['number' => '01', 'icon' => '↗', 'title' => 'Perdagangan Bawang Merah', 'desc' => 'Menyediakan bawang merah untuk kebutuhan perdagangan dan pemasaran.'],
        ['number' => '02', 'icon' => '✳', 'title' => 'Penyediaan Benih', 'desc' => 'Menyediakan pilihan benih bawang merah untuk kebutuhan budidaya.'],
        ['number' => '03', 'icon' => '◎', 'title' => 'Informasi Produk', 'desc' => 'Memberikan informasi mengenai produk, benih, dan kebutuhan pelanggan.'],
        ['number' => '04', 'icon' => '♧', 'title' => 'Kemitraan Petani', 'desc' => 'Membangun hubungan kerja sama dengan petani bawang merah.'],
        ['number' => '05', 'icon' => '⇢', 'title' => 'Distribusi', 'desc' => 'Menyalurkan hasil perdagangan bawang merah ke berbagai wilayah pasar.'],
        ['number' => '06', 'icon' => '◇', 'title' => 'Kerja Sama Perdagangan', 'desc' => 'Membuka peluang komunikasi dan kerja sama dengan mitra usaha.'],
    ];

    $steps = [
        ['number' => '01', 'title' => 'Komunikasi', 'desc' => 'Pelanggan atau mitra menghubungi kami untuk menyampaikan kebutuhan.'],
        ['number' => '02', 'title' => 'Koordinasi', 'desc' => 'Kami membahas jenis produk, jumlah, dan kebutuhan transaksi.'],
        ['number' => '03', 'title' => 'Persiapan', 'desc' => 'Persiapan produk dan koordinasi proses perdagangan.'],
        ['number' => '04', 'title' => 'Distribusi', 'desc' => 'Produk dipersiapkan untuk proses penyaluran sesuai kesepakatan.'],
    ];

    $markets = ['Solo', 'Semarang', 'Yogyakarta', 'Wonogiri', 'Malang', 'Surabaya', 'Jakarta'];

    $values = [
        ['icon' => '✳', 'title' => 'Menjaga Kualitas', 'desc' => 'Memperhatikan kondisi dan kualitas produk dalam kegiatan perdagangan.'],
        ['icon' => '◇', 'title' => 'Membangun Kepercayaan', 'desc' => 'Mengutamakan komunikasi yang jelas dan hubungan bisnis yang baik.'],
        ['icon' => '♧', 'title' => 'Tumbuh Bersama', 'desc' => 'Mengembangkan hubungan yang saling mendukung dengan petani dan mitra.'],
    ];
@endphp

<div class="about-wrap">

    @include('pages._partials-about.profil')
    @include('pages._partials-about.ringkasan')
    @include('pages._partials-about.layanan', ['services' => $services])
    @include('pages._partials-about.alur', ['steps' => $steps])
    @include('pages._partials-about.galeri', ['aboutPhotos' => $aboutPhotos])
    @include('pages._partials-about.distribusi', ['markets' => $markets])
    @include('pages._partials-about.nilai', ['values' => $values])
    @include('pages._partials-about.cta')

</div>

@endsection
