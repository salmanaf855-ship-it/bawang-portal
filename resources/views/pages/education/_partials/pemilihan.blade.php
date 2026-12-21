{{-- 04 PEMILIHAN --}}
<section id="pemilihan" class="scroll-mt-36">
    <div class="mb-7 max-w-2xl">
        <p class="mb-3 text-[10px] font-black uppercase tracking-[2.5px] text-[#cf5278]">
            04 / Pemilihan Benih
        </p>
        <h2 class="text-3xl font-black tracking-tight text-ink">
            Cara memperhatikan kualitas benih {{ $seed['name'] }}.
        </h2>
        <p class="mt-3 text-sm leading-7 text-muted">
            Pemilihan benih perlu memperhatikan kondisi fisik,
            keseragaman, dan kejelasan identitas varietas.
        </p>
    </div>

    <div class="grid gap-4 md:grid-cols-2">
        @foreach ($steps as $index => $step)
            <div class="flex gap-4 rounded-2xl border border-line bg-white p-5 transition hover:border-[#e8bdcc] hover:shadow-md">
                <div class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-[#fceaf0] text-xs font-black text-[#c34b70]">
                    {{ sprintf('%02d', $index + 1) }}
                </div>
                <div>
                    <h3 class="text-sm font-extrabold text-ink-soft">{{ $step['title'] }}</h3>
                    <p class="mt-2 text-xs leading-7 text-muted">{{ $step['description'] }}</p>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-5 rounded-2xl border border-[#f0dfc4] bg-[#fff9ed] p-5">
        <p class="text-xs font-extrabold text-[#795d35]">Catatan pemilihan benih</p>
        <p class="mt-2 text-xs leading-7 text-[#8a704a]">
            Warna dan bentuk umbi dapat membantu pengenalan varietas,
            tetapi tidak cukup untuk memastikan kemurnian varietas.
            Periksa juga asal benih dan dokumen pendukungnya.
        </p>
    </div>
</section>
