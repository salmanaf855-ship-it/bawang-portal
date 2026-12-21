{{-- 06B MUSIM PANEN --}}
<section id="musim-panen" class="scroll-mt-36">
    <div class="mb-7 max-w-2xl">
        <p class="mb-3 text-[10px] font-black uppercase tracking-[2.5px] text-[#cf5278]">
            06B / Label Musim Panen
        </p>
        <h2 class="text-3xl font-black tracking-tight text-ink">
            Raya, Apitan, dan Labuhan: cara baca label benih {{ $seed['name'] }}.
        </h2>
        <p class="mt-3 text-sm leading-7 text-muted">
            Raya, Apitan, dan Labuhan <strong>bukan nama varietas</strong>,
            melainkan istilah pedagang benih di Nganjuk untuk menandai
            kapan umbi {{ $seed['name'] }} dipanen. Label ini membantu pembeli
            mengetahui lama masa simpan dan apakah dormansi umbi sudah
            pecah (siap tanam).
        </p>
    </div>

    <div class="grid gap-4 md:grid-cols-3">
        @foreach ($cycles as $item)
            <div class="rounded-2xl border border-line bg-white p-5 transition hover:border-[#e8bdcc] hover:shadow-md">
                <span class="inline-block rounded-full bg-brand-soft px-3 py-1 text-[9px] font-extrabold uppercase tracking-wider text-[#c34b70]">
                    {{ $item['badge'] }}
                </span>
                <h3 class="mt-4 text-base font-black text-ink-soft">{{ $item['title'] }}</h3>
                <p class="mt-2 text-xs leading-7 text-muted">{{ $item['description'] }}</p>
                <div class="mt-4 border-t border-line pt-3">
                    <p class="text-[10px] font-extrabold uppercase tracking-wider
                        @if($item['statusColor'] === 'green') text-[#57815d]
                        @elseif($item['statusColor'] === 'amber') text-[#9a7a2f]
                        @else text-[#c34b70] @endif">
                        Status
                    </p>
                    <p class="mt-1 text-xs font-bold text-ink-soft">{{ $item['status'] }}</p>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-5 grid gap-4 sm:grid-cols-2">
        <div class="rounded-2xl border border-line bg-white p-6">
            <div class="grid h-11 w-11 place-items-center rounded-xl bg-[#fceaf0] text-xl">📅</div>
            <h3 class="mt-4 text-sm font-extrabold text-ink-soft">Cara membaca label</h3>
            <p class="mt-2 text-xs leading-7 text-muted">{!! $readLabel !!}</p>
        </div>

        <div class="rounded-2xl border border-line bg-white p-6">
            <div class="grid h-11 w-11 place-items-center rounded-xl bg-[#fceaf0] text-xl">🌱</div>
            <h3 class="mt-4 text-sm font-extrabold text-ink-soft">Varietas tetap {{ $seed['name'] }}</h3>
            <p class="mt-2 text-xs leading-7 text-muted">{!! $varietasNote !!}</p>
        </div>
    </div>

    <div class="mt-5 rounded-2xl border border-[#f0dfc4] bg-[#fff9ed] p-5">
        <p class="text-xs font-extrabold text-[#795d35]">Catatan penting</p>
        <p class="mt-2 text-xs leading-7 text-[#8a704a]">{!! $catatan !!}</p>
    </div>
</section>
