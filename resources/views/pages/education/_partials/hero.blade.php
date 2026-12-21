@php
    $labelPanen = $seed['labelPanen'] ?? null;
@endphp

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

            <h2 class="max-w-xl text-3xl font-black leading-[1.15] tracking-tight text-ink sm:text-4xl lg:text-5xl">
                Mengenal lebih dekat
                <span class="text-[#cf5278]">benih {{ $seed['name'] }}.</span>
            </h2>

            <p class="mt-5 max-w-xl text-sm leading-8 text-muted sm:text-base">
                {{ $seed['tagline'] ?? 'Kenali varietas ' . $seed['name'] . ', mulai dari asal varietas, karakteristik umbi, umur panen, potensi hasil, hingga penanganan benih sebelum penanaman.' }}
            </p>

            <div class="mt-7 flex flex-wrap gap-3">
                <a href="#pengenalan"
                   class="inline-flex items-center justify-center rounded-full bg-[#ce4e75] px-6 py-3.5 text-xs font-extrabold text-white shadow-lg shadow-[#ce4e75]/20 transition hover:-translate-y-1 hover:bg-[#b83c64]">
                    Pelajari Benih {{ $seed['name'] }} ↓
                </a>

                <a href="{{ route('contact') }}"
                   class="inline-flex items-center justify-center rounded-full border border-line bg-white px-6 py-3.5 text-xs font-extrabold text-[#60434f] transition hover:-translate-y-1 hover:border-[#d6537b] hover:text-[#c34b70]">
                    Tanya Ketersediaan
                </a>
            </div>

            <div class="mt-9 flex flex-wrap gap-x-7 gap-y-3 border-t border-line pt-6">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-wider text-muted">Komoditas</p>
                    <p class="mt-1 text-sm font-extrabold text-ink-soft">Bawang Merah</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-wider text-muted">Asal Varietas</p>
                    <p class="mt-1 text-sm font-extrabold text-ink-soft">{{ $seed['asal'] }}</p>
                </div>
                <div>
                    @if($labelPanen)
                        <p class="text-[10px] font-bold uppercase tracking-wider text-muted">Label Panen</p>
                        <p class="mt-1 text-sm font-extrabold text-ink-soft">{{ $labelPanen }}</p>
                    @else
                        <p class="text-[10px] font-bold uppercase tracking-wider text-muted">Data Varietas</p>
                        <p class="mt-1 text-sm font-extrabold text-ink-soft">Terdaftar</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="relative">
            <div class="absolute -inset-3 rounded-[30px] bg-white/50 blur-xl"></div>

            <div class="relative overflow-hidden rounded-[25px] border border-white bg-white p-3 shadow-xl shadow-[#8b5267]/10">
                <div class="relative flex min-h-[280px] items-center justify-center overflow-hidden rounded-[19px] bg-gradient-to-br from-[#fff0f4] via-[#fff8fa] to-[#edf6ee] sm:min-h-[360px]">
                    <img
                        src="{{ asset('Images/benih/' . $seed['image']) }}"
                        alt="Benih bawang merah varietas {{ $seed['name'] }}"
                        class="absolute inset-0 h-full w-full object-cover"
                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                    >

                    <div class="hidden h-full min-h-[280px] w-full flex-col items-center justify-center text-center sm:min-h-[360px]">
                        <div class="mb-4 grid h-28 w-28 place-items-center rounded-full border border-white bg-white/70 shadow-lg">
                            <span class="text-6xl">🧅</span>
                        </div>
                        <p class="text-lg font-black text-[#704354]">Benih {{ $seed['name'] }}</p>
                        <p class="mt-2 text-xs text-[#a18a94]">Dokumentasi foto belum tersedia</p>
                    </div>

                    <div class="absolute bottom-4 left-4 rounded-xl border border-white/80 bg-white/90 px-4 py-3 shadow-lg backdrop-blur">
                        <p class="text-[9px] font-extrabold uppercase tracking-[1.5px] text-[#c34b70]">Bawang Gemuk</p>
                        <p class="mt-1 text-sm font-black text-ink-soft">Benih {{ $seed['name'] }}</p>
                    </div>
                </div>
            </div>

            <div class="absolute -right-3 -top-4 rounded-2xl border border-line bg-white px-4 py-3 shadow-lg sm:-right-5">
                <p class="text-[9px] font-extrabold uppercase tracking-wider text-muted">Varietas Terdaftar</p>
                <p class="mt-1 text-xs font-black text-[#c34b70]">{{ $seed['name'] }} · {{ $seed['tahun'] }}</p>
            </div>
        </div>

    </div>
</section>
