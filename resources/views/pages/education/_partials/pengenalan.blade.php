{{-- 01 PENGENALAN --}}
<section id="pengenalan" class="scroll-mt-36">
    <div class="grid gap-8 lg:grid-cols-[.75fr_1.25fr]">
        <div>
            <p class="mb-3 text-[10px] font-black uppercase tracking-[2.5px] text-[#cf5278]">
                01 / Pengenalan
            </p>
            <h2 class="text-3xl font-black leading-tight tracking-tight text-ink sm:text-4xl">
                Mengenal varietas {{ $seed['name'] }} lebih dekat.
            </h2>
            <div class="mt-5 h-1 w-16 rounded-full bg-[#d6537b]"></div>
        </div>

        <div class="space-y-4 text-sm leading-8 text-muted">
            @foreach ($intro as $para)
                <p>{!! $para !!}</p>
            @endforeach

            @if(!empty($note))
                <div class="rounded-2xl border border-[#dcebdd] bg-[#f5faf5] p-5 text-[#526f57]">
                    <div class="flex items-start gap-3">
                        <span class="text-xl">ⓘ</span>
                        <div>
                            <p class="text-xs font-extrabold">{{ $note['title'] }}</p>
                            <p class="mt-2 text-xs leading-7">{!! $note['body'] !!}</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>
