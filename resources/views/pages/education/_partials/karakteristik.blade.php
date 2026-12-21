{{-- 03 KARAKTERISTIK --}}
<section id="karakteristik" class="scroll-mt-36">
    <div class="overflow-hidden rounded-[26px] border border-line bg-brand-tint">
        <div class="grid items-center gap-8 p-7 sm:p-10 lg:grid-cols-2">
            <div>
                <p class="mb-3 text-[10px] font-black uppercase tracking-[2.5px] text-[#cf5278]">
                    03 / Karakteristik
                </p>
                <h2 class="text-3xl font-black leading-tight tracking-tight text-ink">
                    Ciri khas fisik dan keunggulan {{ $seed['name'] }}.
                </h2>
                @foreach ($karakterParas as $para)
                    <p class="mt-4 text-sm leading-8 text-muted">{!! $para !!}</p>
                @endforeach
            </div>

            <div class="grid grid-cols-2 gap-3">
                @foreach ($fakta as $item)
                    <div class="rounded-2xl border border-white bg-white p-5 shadow-sm">
                        <span class="text-2xl">{{ $item[0] }}</span>
                        <p class="mt-4 text-xs font-extrabold text-ink-soft">{{ $item[1] }}</p>
                        <p class="mt-2 text-[10px] leading-5 text-muted">{{ $item[2] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="mt-5 grid gap-4 sm:grid-cols-2">
        <div class="rounded-2xl border border-line bg-white p-6">
            <div class="grid h-11 w-11 place-items-center rounded-xl bg-[#fceaf0] text-xl">🌾</div>
            <h3 class="mt-4 text-sm font-extrabold text-ink-soft">Adaptasi dan lingkungan</h3>
            <p class="mt-2 text-xs leading-7 text-muted">{!! $adaptasi !!}</p>
        </div>

        <div class="rounded-2xl border border-line bg-white p-6">
            <div class="grid h-11 w-11 place-items-center rounded-xl bg-[#fceaf0] text-xl">🍽️</div>
            <h3 class="mt-4 text-sm font-extrabold text-ink-soft">Kegunaan hasil panen</h3>
            <p class="mt-2 text-xs leading-7 text-muted">{!! $kegunaan !!}</p>
        </div>
    </div>
</section>
