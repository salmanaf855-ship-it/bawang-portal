@extends('layouts.page')

@section('title', 'Benih ' . $education->name . ' — Bawang Gemuk')

@section('label', 'EDUKASI BENIH BAWANG MERAH')

@section('heading')
Mengenal lebih dekat benih {{ $education->name }}.
@endsection

@section('description')
Informasi dasar varietas {{ $education->name }} — asal, karakteristik umbi, umur panen, dan daya simpan.
@endsection

@section('page-content')

@php
    $seed = [
        'name'       => $education->name,
        'image'      => $education->image ?? 'placeholder.jpg',
        'asal'       => $education->asal ?? '-',
        'tahun'      => $education->tahun ?? '-',
        'tagline'    => $education->description ?? 'Varietas ' . $education->name,
    ];

    $nav = [
        ['#pengenalan', 'Pengenalan'],
        ['#identitas', 'Identitas'],
        ['#faq', 'FAQ'],
    ];

    $intro = [
        $education->description ?? 'Varietas ' . $education->name . ' merupakan bagian dari koleksi edukasi benih Bawang Gemuk.',
        'Informasi lengkap mengenai varietas ini masih dalam tahap pengembangan. Hubungi Bawang Gemuk untuk informasi lebih lanjut.',
    ];

    $characteristics = array_filter([
        ['label' => 'Nama varietas', 'value' => $education->name],
        $education->asal ? ['label' => 'Asal varietas', 'value' => $education->asal] : null,
        $education->tahun ? ['label' => 'Tahun pelepasan', 'value' => $education->tahun] : null,
        $education->umur_panen ? ['label' => 'Umur panen', 'value' => $education->umur_panen] : null,
        $education->bentuk_umbi ? ['label' => 'Bentuk umbi', 'value' => $education->bentuk_umbi] : null,
        $education->warna_umbi ? ['label' => 'Warna umbi', 'value' => $education->warna_umbi] : null,
        $education->daya_simpan ? ['label' => 'Daya simpan', 'value' => $education->daya_simpan] : null,
    ]);

    $faqs = [
        ['question' => 'Apa itu bawang merah varietas ' . $education->name . '?', 'answer' => $education->description ?? 'Varietas ' . $education->name . ' merupakan salah satu varietas bawang merah dalam koleksi Bawang Gemuk.'],
        ['question' => 'Bagaimana ketersediaan benih ' . $education->name . '?', 'answer' => 'Hubungi Bawang Gemuk secara langsung untuk menanyakan ketersediaan stok, ukuran umbi, kondisi benih, harga, dan informasi produk terbaru.'],
    ];

    $otherSeeds = \App\Models\Education::active()->ordered()
        ->where('id', '!=', $education->id)
        ->take(4)
        ->get();
@endphp

<div class="space-y-16 overflow-hidden text-ink">

    {{-- HERO --}}
    <section class="relative overflow-hidden rounded-[28px] border border-[#f4e5ea] bg-gradient-to-br from-[#fff3f6] via-[#fffafd] to-[#f4faf5]">
        <div class="absolute -right-20 -top-20 h-64 w-64 rounded-full bg-[#f5cbd8]/30 blur-3xl"></div>
        <div class="absolute -bottom-20 -left-16 h-56 w-56 rounded-full bg-[#dcefe1]/50 blur-3xl"></div>

        <div class="relative grid items-center gap-10 p-7 sm:p-10 lg:grid-cols-[1.05fr_.95fr] lg:p-14">
            <div>
                <div class="mb-5 inline-flex items-center gap-2 rounded-full border border-[#f0d8e1] bg-white/80 px-4 py-2 text-[10px] font-extrabold uppercase tracking-[2px] text-[#c34b70]">
                    <span class="h-2 w-2 rounded-full bg-[#d6537b]"></span>
                    Pusat Edukasi Benih
                </div>

                <h2 class="max-w-xl text-3xl font-black leading-[1.15] tracking-tight text-[#352630] sm:text-4xl lg:text-5xl">
                    Mengenal lebih dekat
                    <span class="text-[#cf5278]">benih {{ $education->name }}.</span>
                </h2>

                <p class="mt-5 max-w-xl text-sm leading-8 text-[#796b73] sm:text-base">
                    {{ $seed['tagline'] }}
                </p>

                <div class="mt-7 flex flex-wrap gap-3">
                    <a href="#pengenalan" class="inline-flex items-center justify-center rounded-full bg-[#ce4e75] px-6 py-3.5 text-xs font-extrabold text-white shadow-lg shadow-[#ce4e75]/20 transition hover:-translate-y-1 hover:bg-[#b83c64]">
                        Pelajari Benih {{ $education->name }} ↓
                    </a>
                    <a href="{{ route('contact') }}" class="inline-flex items-center justify-center rounded-full border border-[#ecd9e0] bg-white px-6 py-3.5 text-xs font-extrabold text-[#60434f] transition hover:-translate-y-1 hover:border-[#d6537b] hover:text-[#c34b70]">
                        Tanya Ketersediaan
                    </a>
                </div>
            </div>

            <div class="relative">
                <div class="absolute -inset-3 rounded-[30px] bg-white/50 blur-xl"></div>
                <div class="relative overflow-hidden rounded-[25px] border border-white bg-white p-3 shadow-xl shadow-[#8b5267]/10">
                    <div class="relative flex min-h-[280px] items-center justify-center overflow-hidden rounded-[19px] bg-gradient-to-br from-[#fff0f4] via-[#fff8fa] to-[#edf6ee] sm:min-h-[360px]">
                        <div class="flex h-full min-h-[280px] w-full flex-col items-center justify-center text-center sm:min-h-[360px]">
                            <div class="mb-4 grid h-28 w-28 place-items-center rounded-full border border-white bg-white/70 shadow-lg">
                                <span class="text-6xl">🧅</span>
                            </div>
                            <p class="text-lg font-black text-[#704354]">Benih {{ $education->name }}</p>
                            <p class="mt-2 text-xs text-[#a18a94]">Dokumentasi foto belum tersedia</p>
                        </div>

                        <div class="absolute bottom-4 left-4 rounded-xl border border-white/80 bg-white/90 px-4 py-3 shadow-lg backdrop-blur">
                            <p class="text-[9px] font-extrabold uppercase tracking-[1.5px] text-[#c34b70]">Bawang Gemuk</p>
                            <p class="mt-1 text-sm font-black text-[#493640]">Benih {{ $education->name }}</p>
                        </div>
                    </div>
                </div>

                <div class="absolute -right-3 -top-4 rounded-2xl border border-[#f1dce4] bg-white px-4 py-3 shadow-lg sm:-right-5">
                    <p class="text-[9px] font-extrabold uppercase tracking-wider text-[#a18e97]">Varietas</p>
                    <p class="mt-1 text-xs font-black text-[#c34b70]">{{ $education->name }}</p>
                </div>
            </div>
        </div>
    </section>

    {{-- PENGENALAN --}}
    <section id="pengenalan" class="scroll-mt-36">
        <div class="grid gap-8 lg:grid-cols-[.75fr_1.25fr]">
            <div>
                <p class="mb-3 text-[10px] font-black uppercase tracking-[2.5px] text-[#cf5278]">
                    01 / Pengenalan
                </p>
                <h2 class="text-3xl font-black leading-tight tracking-tight text-[#352630] sm:text-4xl">
                    Mengenal varietas {{ $education->name }}.
                </h2>
                <div class="mt-5 h-1 w-16 rounded-full bg-[#d6537b]"></div>
            </div>

            <div class="space-y-4 text-sm leading-8 text-[#796b73]">
                @foreach ($intro as $para)
                    <p>{!! $para !!}</p>
                @endforeach
            </div>
        </div>
    </section>

    {{-- IDENTITAS --}}
    <section id="identitas" class="scroll-mt-36">
        <div class="mb-7 max-w-2xl">
            <p class="mb-3 text-[10px] font-black uppercase tracking-[2.5px] text-[#cf5278]">
                02 / Identitas Benih
            </p>
            <h2 class="text-3xl font-black tracking-tight text-[#352630]">
                Informasi dasar varietas {{ $education->name }}.
            </h2>
        </div>

        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($characteristics as $item)
                <div class="group rounded-2xl border border-[#f1e5e9] bg-white p-5 transition duration-300 hover:-translate-y-1 hover:border-[#e8bdcc] hover:shadow-lg hover:shadow-[#d6537b]/5">
                    <p class="text-[11px] font-semibold text-[#9a8991]">{{ $item['label'] }}</p>
                    <p class="mt-2 text-sm font-extrabold text-[#493640]">{{ $item['value'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- FAQ --}}
    <section id="faq" class="scroll-mt-36">
        <div class="mb-7 max-w-2xl">
            <p class="mb-3 text-[10px] font-black uppercase tracking-[2.5px] text-[#cf5278]">
                03 / Pertanyaan Umum
            </p>
            <h2 class="text-3xl font-black tracking-tight text-[#352630]">
                Pertanyaan seputar Benih {{ $education->name }}.
            </h2>
        </div>

        <div class="space-y-3">
            @foreach ($faqs as $index => $faq)
                <details class="group rounded-2xl border border-[#f1e5e9] bg-white p-5 transition hover:border-[#e8bdcc]">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4">
                        <span class="flex items-center gap-3 text-sm font-extrabold text-[#493640]">
                            <span class="text-xs font-black text-[#cf5278]">{{ sprintf('%02d', $index + 1) }}</span>
                            {{ $faq['question'] }}
                        </span>
                        <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-[#fff0f4] text-[#c34b70] transition group-open:rotate-45">+</span>
                    </summary>
                    <div class="mt-4 border-t border-[#f3e9ed] pt-4">
                        <p class="text-xs leading-7 text-[#81747a]">{{ $faq['answer'] }}</p>
                    </div>
                </details>
            @endforeach
        </div>
    </section>

    {{-- BENIH LAINNYA --}}
    @if ($otherSeeds->isNotEmpty())
        <section>
            <div class="mb-7 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <p class="mb-3 text-[10px] font-black uppercase tracking-[2.5px] text-[#cf5278]">
                        Jelajahi Benih Lainnya
                    </p>
                    <h2 class="text-3xl font-black tracking-tight text-[#352630]">
                        Kenali pilihan benih lainnya.
                    </h2>
                </div>

                <a href="{{ route('education') }}" class="inline-flex items-center gap-2 text-xs font-extrabold text-[#c34b70] transition hover:gap-3">
                    Semua benih <span>→</span>
                </a>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($otherSeeds as $item)
                    @php
                        $hasView = view()->exists('pages.education.' . $item->slug);
                        $link = $hasView
                            ? route('education.variety.' . $item->slug)
                            : route('education.variety.show', $item->slug);
                    @endphp
                    <a href="{{ $link }}"
                       class="group overflow-hidden rounded-2xl border border-[#f1e5e9] bg-white transition duration-300 hover:-translate-y-1 hover:border-[#e8bdcc] hover:shadow-xl hover:shadow-[#d6537b]/5">
                        <div class="relative flex h-40 items-center justify-center overflow-hidden bg-gradient-to-br from-[#fff0f4] to-[#f5faf5]">
                            <div class="flex h-full w-full items-center justify-center text-5xl">🧅</div>
                            <span class="absolute left-3 top-3 rounded-full border border-white/80 bg-white/90 px-3 py-1 text-[9px] font-extrabold uppercase tracking-wider text-[#c34b70]">
                                Edukasi Benih
                            </span>
                        </div>
                        <div class="p-5">
                            <h3 class="text-base font-black text-[#493640] transition group-hover:text-[#c34b70]">{{ $item->name }}</h3>
                            <p class="mt-2 text-xs leading-6 text-[#8b7c83]">{{ \Illuminate\Support\Str::limit($item->description, 80) }}</p>
                            <div class="mt-4 flex items-center justify-between border-t border-[#f3e9ed] pt-4">
                                <span class="text-[10px] font-extrabold text-[#c34b70]">Pelajari benih</span>
                                <span class="text-sm text-[#c34b70] transition group-hover:translate-x-1">→</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    {{-- CTA --}}
    <section class="relative overflow-hidden rounded-[27px] bg-gradient-to-br from-[#a92f55] via-[#c9436d] to-[#df6385] p-8 text-white shadow-xl shadow-[#c9436d]/15 sm:p-11">
        <div class="absolute -right-16 -top-20 h-64 w-64 rounded-full bg-white/10 blur-3xl"></div>
        <div class="absolute -bottom-24 left-1/3 h-48 w-48 rounded-full bg-[#f8a9c0]/20 blur-3xl"></div>

        <div class="relative max-w-2xl">
            <p class="mb-4 text-[10px] font-black uppercase tracking-[2.5px] text-pink-100">
                Bawang Gemuk / Informasi Benih
            </p>

            <h2 class="text-3xl font-black leading-tight tracking-tight sm:text-4xl">
                Butuh informasi lebih lanjut tentang Benih {{ $education->name }}?
            </h2>

            <p class="mt-4 text-sm leading-8 text-white/80">
                Hubungi Bawang Gemuk untuk menanyakan informasi benih,
                ketersediaan produk, ukuran umbi, maupun kebutuhan bawang merah.
            </p>

            <div class="mt-7 flex flex-wrap gap-3">
                <a href="{{ route('contact') }}"
                   style="color:#ad365b !important; background:#ffffff !important;"
                   class="inline-flex items-center justify-center rounded-full bg-white px-6 py-3.5 text-xs font-black !text-[#ad365b] shadow-lg shadow-black/10 transition hover:-translate-y-1 hover:!bg-[#fff0f4]">
                    Hubungi Bawang Gemuk →
                </a>

                <a href="{{ route('education') }}"
                   style="color:#ffffff !important;"
                   class="inline-flex items-center justify-center rounded-full border-2 border-white bg-white/10 px-6 py-3.5 text-xs font-bold !text-white backdrop-blur-sm transition hover:-translate-y-1 hover:bg-white/20">
                    Lihat Benih Lainnya
                </a>
            </div>
        </div>
    </section>

    {{-- NAVIGASI BAWAH --}}
    <div class="flex flex-col items-center justify-between gap-4 border-t border-[#f1e5e9] pt-7 sm:flex-row">
        <a href="{{ route('education') }}"
           class="inline-flex items-center gap-2 rounded-full border border-[#f0d8e1] bg-[#fff8fa] px-5 py-3 text-xs font-extrabold text-[#c34b70] transition hover:-translate-x-1 hover:border-[#d6537b] hover:bg-[#fff0f4]">
            ← Kembali ke Pusat Edukasi
        </a>

        <p class="text-center text-[10px] font-medium text-[#a18e97]">
            BAWANG GEMUK · PUSAT EDUKASI BENIH BAWANG MERAH
        </p>
    </div>

</div>

@endsection
