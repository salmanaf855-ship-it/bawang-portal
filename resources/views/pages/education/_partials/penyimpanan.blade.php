{{-- 06 PENYIMPANAN --}}
<section id="penyimpanan" class="scroll-mt-36">
    <div class="grid gap-7 lg:grid-cols-[.9fr_1.1fr]">
        <div>
            <p class="mb-3 text-[10px] font-black uppercase tracking-[2.5px] text-[#cf5278]">
                06 / Penyimpanan
            </p>
            <h2 class="text-3xl font-black leading-tight tracking-tight text-ink">
                Perhatikan kondisi {{ $seed['name'] }} selama penyimpanan.
            </h2>
            <p class="mt-4 text-sm leading-8 text-muted">{{ $desc }}</p>
        </div>

        <div class="rounded-2xl border border-[#e3eee4] bg-[#f5faf5] p-6">
            <div class="space-y-4">
                @foreach ($steps as $step)
                    <div class="flex items-start gap-3">
                        <span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-[#e2f0e3] text-xs font-black text-[#57815d]">✓</span>
                        <p class="pt-1 text-xs leading-7 text-[#64756a]">{{ $step }}</p>
                    </div>
                @endforeach
            </div>

            @foreach ($boxes as $box)
                <div class="mt-{{ $loop->first ? '6' : '3' }} rounded-xl border border-[#e1e9dc] bg-white p-4">
                    <p class="text-[10px] font-extrabold uppercase tracking-wider text-[#66816a]">{{ $box['label'] }}</p>
                    <p class="mt-2 text-{{ $box['big'] ? 'lg' : 'sm' }} font-black text-ink-soft">{{ $box['value'] }}</p>
                    <p class="mt-1 text-xs leading-6 text-[#7c887d]">{{ $box['note'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
