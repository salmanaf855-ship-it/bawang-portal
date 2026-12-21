{{-- 05 PERSIAPAN --}}
<section id="persiapan" class="scroll-mt-36">
    <div class="mb-7 max-w-2xl">
        <p class="mb-3 text-[10px] font-black uppercase tracking-[2.5px] text-[#cf5278]">
            05 / Persiapan Tanam
        </p>
        <h2 class="text-3xl font-black tracking-tight text-ink">
            Persiapan sebelum benih {{ $seed['name'] }} ditanam.
        </h2>
        <p class="mt-3 text-sm leading-7 text-muted">
            Persiapan lahan dan benih perlu dilakukan secara terencana.
            Tahapan berikut merupakan panduan umum budidaya bawang merah,
            bukan pengganti rekomendasi teknis sesuai kondisi lahan.
        </p>
    </div>

    <div class="relative space-y-4">
        <div class="absolute bottom-8 left-[21px] top-8 hidden w-px bg-[#efd3dd] sm:block"></div>

        @foreach ($steps as $index => $step)
            <div class="relative flex gap-5 rounded-2xl border border-line bg-white p-5">
                <div class="relative z-10 grid h-11 w-11 shrink-0 place-items-center rounded-full border-4 border-white bg-[#cf5278] text-xs font-black text-white shadow-md">
                    {{ $index + 1 }}
                </div>
                <div class="pt-1">
                    <h3 class="text-sm font-extrabold text-ink-soft">{{ $step['title'] }}</h3>
                    <p class="mt-2 text-xs leading-7 text-muted">{{ $step['description'] }}</p>
                </div>
            </div>
        @endforeach
    </div>

    @if(!empty($infoBox))
        <div class="mt-5 rounded-2xl border border-[#e3eee4] bg-[#f5faf5] p-5">
            <p class="text-xs font-extrabold text-[#526f57]">{{ $infoBox['title'] }}</p>
            <p class="mt-2 text-xs leading-7 text-[#64756a]">{{ $infoBox['body'] }}</p>
        </div>
    @endif
</section>
