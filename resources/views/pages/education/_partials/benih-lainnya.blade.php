{{-- BENIH LAINNYA --}}
<section>
    <div class="mb-7 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="mb-3 text-[10px] font-black uppercase tracking-[2.5px] text-[#cf5278]">
                Jelajahi Benih Lainnya
            </p>
            <h2 class="text-3xl font-black tracking-tight text-ink">
                Kenali pilihan benih lainnya.
            </h2>
            <p class="mt-3 text-sm leading-7 text-muted">
                Pelajari informasi benih bawang merah lainnya di pusat edukasi Bawang Gemuk.
            </p>
        </div>

        <a href="{{ route('education') }}"
           class="inline-flex items-center gap-2 text-xs font-extrabold text-[#c34b70] transition hover:gap-3">
            Semua benih <span>→</span>
        </a>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($items as $seed)
            <a href="{{ route($seed['route']) }}"
               class="group overflow-hidden rounded-2xl border border-line bg-white transition duration-300 hover:-translate-y-1 hover:border-[#e8bdcc] hover:shadow-xl hover:shadow-[#d6537b]/5">
                <div class="relative flex h-40 items-center justify-center overflow-hidden bg-gradient-to-br from-[#fff0f4] to-[#f5faf5]">
                    <img src="{{ asset($seed['image']) }}"
                         alt="Benih {{ $seed['name'] }}"
                         class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    <div class="hidden h-full w-full items-center justify-center text-5xl">🧅</div>
                    <span class="absolute left-3 top-3 rounded-full border border-white/80 bg-white/90 px-3 py-1 text-[9px] font-extrabold uppercase tracking-wider text-[#c34b70]">
                        Edukasi Benih
                    </span>
                </div>

                <div class="p-5">
                    <h3 class="text-base font-black text-ink-soft transition group-hover:text-[#c34b70]">{{ $seed['name'] }}</h3>
                    <p class="mt-2 text-xs leading-6 text-muted">{{ $seed['description'] }}</p>
                    <div class="mt-4 flex items-center justify-between border-t border-line pt-4">
                        <span class="text-[10px] font-extrabold text-[#c34b70]">Pelajari benih</span>
                        <span class="text-sm text-[#c34b70] transition group-hover:translate-x-1">→</span>
                    </div>
                </div>
            </a>
        @endforeach
    </div>
</section>
