@extends('layouts.page')

@section('title', 'Informasi Harga — Bawang Gemuk')
@section('label', 'PUSAT INFORMASI HARGA')

@section('heading')
Informasi harga dari Bawang Gemuk.
@endsection

@section('description')
Temukan informasi harga bawang merah konsumsi dan benih
berdasarkan penawaran Bawang Gemuk. Dapatkan informasi
terbaru langsung dari kami.
@endsection

@section('page-content')

<div class="space-y-16 sm:space-y-20 lg:space-y-24">

    {{-- INFORMASI PEMBARUAN --}}
    <section>
        <div class="relative overflow-hidden rounded-2xl border border-[#f0dfe5] bg-gradient-to-br from-[#fff8fa] via-white to-[#fff0f4] p-6 sm:p-8 lg:p-10">
            <div class="pointer-events-none absolute -right-16 -top-20 h-64 w-64 rounded-full border border-[#d98ba5]/15"></div>
            <div class="pointer-events-none absolute -right-4 -top-8 h-40 w-40 rounded-full border border-[#d98ba5]/15"></div>

            <div class="relative z-10 flex flex-col gap-7 lg:flex-row lg:items-center lg:justify-between">
                <div class="max-w-2xl">
                    <div class="inline-flex items-center gap-2 rounded-full border border-[#efd6df] bg-white/80 px-3 py-2 text-[9px] font-extrabold uppercase tracking-[0.17em] text-[#b74669]">
                        <span class="h-1.5 w-1.5 rounded-full bg-brand"></span>
                        Informasi resmi Bawang Gemuk
                    </div>
                    <h2 class="mt-5 text-2xl font-extrabold leading-tight tracking-[-0.045em] text-ink sm:text-3xl lg:text-4xl">
                        Harga ditentukan langsung oleh Bawang Gemuk.
                    </h2>
                    <p class="mt-4 max-w-xl text-sm leading-7 text-muted sm:text-[15px] sm:leading-8">
                        Informasi harga yang ditampilkan merupakan penawaran
                        dari Bawang Gemuk. Setiap pembaruan harga dilakukan
                        berdasarkan informasi perdagangan internal kami.
                    </p>
                </div>

                <div class="relative w-full shrink-0 rounded-xl border border-white bg-white/90 p-5 shadow-[0_10px_35px_rgba(83,36,52,0.06)] sm:p-6 lg:w-[280px]">
                    <p class="text-[9px] font-extrabold uppercase tracking-[0.17em] text-[#a18e96]">Pembaruan terakhir</p>
                    @if ($priceUpdatedAt)
                        <p class="mt-3 text-xl font-extrabold tracking-tight text-ink">
                            {{ \Carbon\Carbon::parse($priceUpdatedAt)->translatedFormat('d F Y') }}
                        </p>
                        <p class="mt-1 text-xs text-[#94858b]">
                            Pukul {{ \Carbon\Carbon::parse($priceUpdatedAt)->format('H:i') }} WIB
                        </p>
                    @else
                        <p class="mt-3 text-xl font-extrabold tracking-tight text-ink">Belum diperbarui</p>
                        <p class="mt-1 text-xs leading-6 text-[#94858b]">Menunggu publikasi harga terbaru dari admin.</p>
                    @endif
                    <div class="mt-5 flex items-center gap-2 border-t border-[#f1e9ec] pt-4">
                        <span class="h-2 w-2 rounded-full bg-[#c9a16e]"></span>
                        <span class="text-[10px] font-bold text-[#8c777e]">Harga dari Bawang Gemuk</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- DAFTAR HARGA --}}
    <section>
        <div class="mb-8 flex flex-col gap-4 sm:mb-10 lg:flex-row lg:items-end lg:justify-between">
            <div class="max-w-3xl">
                <div class="inline-flex items-center gap-2.5 text-[10px] font-extrabold uppercase tracking-[0.22em] text-brand sm:text-xs">
                    <span class="h-0.5 w-6 rounded-full bg-[#df91aa]"></span>
                    Daftar penawaran
                </div>
                <h2 class="mt-4 text-3xl font-extrabold leading-tight tracking-[-0.045em] text-ink sm:text-4xl">Harga produk kami.</h2>
                <p class="mt-4 max-w-2xl text-sm leading-7 text-muted sm:text-[15px] sm:leading-8">
                    Informasi harga produk Bawang Gemuk untuk kebutuhan
                    konsumsi dan budidaya. Hubungi kami untuk mendapatkan
                    penawaran sesuai kebutuhan pembelian.
                </p>
            </div>
            <div class="flex items-center gap-2 text-xs font-semibold text-[#8e7c83]">
                <span class="flex h-7 w-7 items-center justify-center rounded-full bg-brand-soft text-brand">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 8v4l3 2"/>
                        <circle cx="12" cy="12" r="9"/>
                    </svg>
                </span>
                Harga dapat berubah sewaktu-waktu
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 md:gap-6">
            @forelse ($priceItems as $item)
                @php
                    $isSeed = str_contains(strtoupper($item->category), 'BENIH');
                @endphp
                <article class="group relative flex min-w-0 flex-col overflow-hidden rounded-2xl border border-[#f0e6e9] bg-white p-6 shadow-[0_8px_30px_rgba(70,35,48,0.035)] transition duration-300 hover:-translate-y-1 hover:border-[#e7c1ce] hover:shadow-[0_18px_42px_rgba(83,36,52,0.075)] sm:p-7 lg:p-8">
                    <div class="pointer-events-none absolute -right-14 -top-14 h-44 w-44 rounded-full border {{ $isSeed ? 'border-[#708c55]/10' : 'border-[#c94670]/10' }} transition duration-500 group-hover:scale-110"></div>

                    <div class="relative z-10 flex items-center justify-between gap-3">
                        <span class="text-[9px] font-extrabold uppercase tracking-[0.17em] {{ $isSeed ? 'text-[#71864f]' : 'text-brand' }}">
                            {{ str_pad($item->id, 2, '0', STR_PAD_LEFT) }}
                            <span class="px-1 text-[#d9cdd2]">/</span>
                            {{ $item->category }}
                        </span>
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl {{ $isSeed ? 'bg-[#f1f4e9] text-[#71864f]' : 'bg-brand-soft text-brand' }}">
                            @if ($isSeed)
                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                    <path d="M12 21c0-5 0-9 4-13"/>
                                    <path d="M12 15c-4-1-7-4-7-8 5 0 8 3 8 8"/>
                                    <path d="M12 12c1-5 4-8 8-9 0 5-3 9-8 9"/>
                                    <path d="M12 21h7"/>
                                </svg>
                            @else
                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                    <path d="M12 3c-2 2-6 6-6 11a6 6 0 0 0 12 0c0-5-4-9-6-11Z"/>
                                    <path d="M9 15c0 2 1 3 3 3"/>
                                    <path d="M12 3v15"/>
                                </svg>
                            @endif
                        </div>
                    </div>

                    <div class="relative z-10 mt-6">
                        <h3 class="text-xl font-extrabold tracking-[-0.035em] text-ink sm:text-2xl">{{ $item->name }}</h3>
                        <p class="mt-3 min-h-[3.5rem] max-w-lg text-sm leading-7 text-muted">{{ $item->description }}</p>
                    </div>

                    <div class="my-6 h-px w-full bg-[#f1e9ec]"></div>

                    <div class="relative z-10">
                        <div class="flex items-center justify-between gap-3">
                            <p class="text-[9px] font-extrabold uppercase tracking-[0.16em] text-[#a29499]">Harga Bawang Gemuk</p>
                            <span class="text-[10px] font-semibold text-[#a29499]">/ {{ $item->unit }}</span>
                        </div>

                        @if ($item->price !== null)
                            <p class="mt-3 break-words text-3xl font-extrabold tracking-[-0.045em] text-ink sm:text-4xl">
                                Rp {{ number_format((float) $item->price, 0, ',', '.') }}
                            </p>
                            <div class="mt-4 inline-flex items-center gap-2 rounded-md bg-[#f0f7ef] px-3 py-2 text-[10px] font-bold text-[#55794d]">
                                <span class="h-1.5 w-1.5 rounded-full bg-[#719767]"></span>
                                Harga dipublikasikan
                            </div>
                        @else
                            <p class="mt-3 text-2xl font-extrabold tracking-[-0.045em] text-ink sm:text-3xl">Hubungi Kami</p>
                            <p class="mt-2 text-xs leading-6 text-[#998d92]">Harga belum dipublikasikan. Silakan hubungi kami untuk mendapatkan informasi penawaran.</p>
                            <div class="mt-4 inline-flex items-center gap-2 rounded-md bg-[#faf4f1] px-3 py-2 text-[10px] font-bold text-[#94715f]">
                                <span class="h-1.5 w-1.5 rounded-full bg-[#c99b7f]"></span>
                                Menunggu informasi harga
                            </div>
                        @endif
                    </div>

                    <div class="relative z-10 mt-auto pt-7">
                        <a href="{{ route('contact') }}" class="!inline-flex !min-h-11 !w-full !items-center !justify-center !gap-3 !rounded-lg !border !border-[#f0dce3] !bg-[#fff7f9] !px-5 !py-3 !text-xs !font-extrabold !text-[#b33f65] !no-underline transition duration-200 hover:!border-[#c94670] hover:!bg-[#c94670] hover:!text-white focus:!outline-none focus:!ring-4 focus:!ring-rose-100">
                            Tanyakan Penawaran
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M7 17 17 7M7 7h10v10"/>
                            </svg>
                        </a>
                    </div>
                </article>
            @empty
                <div class="col-span-full flex flex-col items-center justify-center rounded-2xl border border-dashed border-[#e9cbd5] bg-white px-6 py-16 text-center">
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-soft text-2xl">💰</div>
                    <h3 class="mt-5 text-base font-extrabold text-ink">Belum ada data harga</h3>
                    <p class="mt-2 max-w-sm text-xs leading-6 text-muted">Harga belum dipublikasikan. Silakan hubungi kami untuk informasi penawaran.</p>
                </div>
            @endforelse
        </div>
    </section>

    {{-- GRAFIK PERKEMBANGAN HARGA (Placeholder) --}}
    <section>
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div class="max-w-3xl">
                <div class="inline-flex items-center gap-2.5 text-[10px] font-extrabold uppercase tracking-[0.22em] text-brand sm:text-xs">
                    <span class="h-0.5 w-6 rounded-full bg-[#df91aa]"></span>
                    Data perdagangan
                </div>
                <h2 class="mt-4 text-3xl font-extrabold leading-tight tracking-[-0.045em] text-ink sm:text-4xl">Perkembangan harga.</h2>
                <p class="mt-4 max-w-2xl text-sm leading-7 text-muted sm:text-[15px] sm:leading-8">
                    Pantau perubahan harga yang pernah dipublikasikan
                    oleh Bawang Gemuk dari waktu ke waktu.
                </p>
            </div>
            <span class="inline-flex w-fit rounded-md bg-[#faf3f5] px-3 py-2 text-[9px] font-extrabold uppercase tracking-[0.13em] text-[#a15d74]">Riwayat internal</span>
        </div>

        <div class="mt-7 overflow-hidden rounded-2xl border border-[#f0e6e9] bg-white p-5 shadow-[0_6px_24px_rgba(70,35,48,0.035)] sm:p-7">
            <div class="flex min-h-[230px] flex-col items-center justify-center px-4 py-10 text-center">
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-[#fff1f5] text-brand">
                    <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                        <path d="M3 3v18h18"/>
                        <path d="m7 14 4-4 4 3 6-7"/>
                        <path d="M17 6h4v4"/>
                    </svg>
                </div>
                <h3 class="mt-5 text-sm font-extrabold text-[#44363c]">Grafik belum tersedia</h3>
                <p class="mt-2 max-w-sm text-xs leading-6 text-[#988b91]">Grafik perkembangan harga akan ditampilkan setelah tersedia catatan harga yang telah dipublikasikan oleh Bawang Gemuk.</p>
            </div>
        </div>
    </section>

    {{-- RIWAYAT HARGA --}}
    <section>
        <div class="max-w-3xl">
            <div class="inline-flex items-center gap-2.5 text-[10px] font-extrabold uppercase tracking-[0.22em] text-brand sm:text-xs">
                <span class="h-0.5 w-6 rounded-full bg-[#df91aa]"></span>
                Arsip penawaran
            </div>
            <h2 class="mt-4 text-3xl font-extrabold leading-tight tracking-[-0.045em] text-ink sm:text-4xl">Riwayat harga.</h2>
            <p class="mt-4 max-w-2xl text-sm leading-7 text-muted sm:text-[15px] sm:leading-8">
                Catatan harga yang pernah dipublikasikan oleh
                Bawang Gemuk sebagai referensi informasi perdagangan.
            </p>
        </div>

        <div class="mt-7 overflow-hidden rounded-2xl border border-[#f0e6e9] bg-white shadow-[0_6px_24px_rgba(70,35,48,0.035)]">
            <div class="hidden grid-cols-5 gap-4 bg-[#fcf8f9] px-6 py-4 text-[9px] font-extrabold uppercase tracking-[0.13em] text-[#907f86] lg:grid">
                <span>TANGGAL</span>
                <span>PRODUK</span>
                <span>HARGA</span>
                <span>SATUAN</span>
                <span>KETERANGAN</span>
            </div>

            @forelse ($priceHistory as $history)
                <div class="grid grid-cols-2 gap-x-4 gap-y-3 border-t border-[#f2eaed] px-5 py-5 text-xs text-[#70646a] sm:px-6 lg:grid-cols-5 lg:items-center">
                    <div>
                        <span class="mb-1 block text-[9px] font-bold uppercase text-[#a29499] lg:hidden">Tanggal</span>
                        {{ $history->recorded_at->translatedFormat('d M Y') }}
                    </div>
                    <div>
                        <span class="mb-1 block text-[9px] font-bold uppercase text-[#a29499] lg:hidden">Produk</span>
                        <strong class="font-bold text-[#3b3035]">{{ $history->product_name }}</strong>
                    </div>
                    <div>
                        <span class="mb-1 block text-[9px] font-bold uppercase text-[#a29499] lg:hidden">Harga</span>
                        Rp {{ number_format((float) $history->price, 0, ',', '.') }}
                    </div>
                    <div>
                        <span class="mb-1 block text-[9px] font-bold uppercase text-[#a29499] lg:hidden">Satuan</span>
                        {{ $history->unit }}
                    </div>
                    <div class="col-span-2 lg:col-span-1">
                        <span class="mb-1 block text-[9px] font-bold uppercase text-[#a29499] lg:hidden">Keterangan</span>
                        {{ $history->description }}
                    </div>
                </div>
            @empty
                <div class="flex flex-col items-center justify-center px-6 py-12 text-center sm:py-14">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-[#fff2f5] text-brand">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <path d="M8 3h8l4 4v14H4V3h4Z"/>
                            <path d="M8 3v5h8V3M8 13h8M8 17h5"/>
                        </svg>
                    </div>
                    <h3 class="mt-5 text-sm font-extrabold text-[#44363c]">Belum ada riwayat harga</h3>
                    <p class="mx-auto mt-2 max-w-sm text-xs leading-6 text-[#988b91]">Riwayat harga akan muncul di sini setelah admin Bawang Gemuk mulai mempublikasikan dan memperbarui informasi harga.</p>
                </div>
            @endforelse

            @if ($priceHistory->hasPages())
                <div class="border-t border-[#f2eaed] px-5 py-5 sm:px-6">
                    {{ $priceHistory->links() }}
                </div>
            @endif
        </div>
    </section>

    {{-- INFORMASI DAN KETENTUAN HARGA --}}
    <section>
        <div class="relative overflow-hidden rounded-2xl bg-ink px-6 py-8 sm:px-9 sm:py-10 lg:px-12">
            <div class="pointer-events-none absolute -right-16 -top-20 h-64 w-64 rounded-full border border-white/10"></div>
            <div class="pointer-events-none absolute -right-4 -top-8 h-40 w-40 rounded-full border border-white/10"></div>

            <div class="relative z-10 grid gap-8 lg:grid-cols-[1fr_auto] lg:items-center">
                <div class="max-w-2xl">
                    <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-2 text-[9px] font-extrabold uppercase tracking-[0.16em] text-[#f3bdce]">Informasi penawaran</span>
                    <h2 class="mt-5 text-2xl font-extrabold leading-tight tracking-[-0.04em] text-white sm:text-3xl">Butuh informasi harga untuk kebutuhan pembelian?</h2>
                    <p class="mt-4 text-sm leading-7 text-white/65">Hubungi Bawang Gemuk untuk menanyakan harga, ketersediaan produk, kebutuhan jumlah pembelian, serta informasi penawaran lebih lanjut.</p>
                </div>

                <a href="{{ route('contact') }}" class="!inline-flex !min-h-12 !items-center !justify-center !gap-3 !rounded-lg !bg-[#d94f78] !px-6 !py-3 !text-xs !font-extrabold !text-white !no-underline transition duration-200 hover:!bg-[#bd365f] focus:!outline-none focus:!ring-4 focus:!ring-white/20">
                    Hubungi Bawang Gemuk
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M7 17 17 7M7 7h10v10"/>
                    </svg>
                </a>
            </div>
        </div>
    </section>

    {{-- CATATAN --}}
    <section>
        <div class="grid gap-5 rounded-2xl border border-[#f0e6e9] bg-[#fffafb] p-6 sm:grid-cols-2 sm:gap-8 sm:p-8">
            <div class="flex items-start gap-4">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-soft text-brand">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 11v5M12 8h.01"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm font-extrabold text-[#44363c]">Sumber informasi</h3>
                    <p class="mt-2 text-xs leading-6 text-[#897b81]">Seluruh harga yang ditampilkan berasal dari informasi penawaran internal Bawang Gemuk, bukan harga pasar dari pihak lain.</p>
                </div>
            </div>
            <div class="flex items-start gap-4">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#f1f4e9] text-[#71864f]">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                        <path d="M12 3v18M3 12h18"/>
                        <circle cx="12" cy="12" r="9"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm font-extrabold text-[#44363c]">Konfirmasi penawaran</h3>
                    <p class="mt-2 text-xs leading-6 text-[#897b81]">Harga akhir, ketersediaan, jumlah pembelian, dan ketentuan transaksi perlu dikonfirmasi langsung kepada pihak Bawang Gemuk.</p>
                </div>
            </div>
        </div>
    </section>

</div>

@endsection
