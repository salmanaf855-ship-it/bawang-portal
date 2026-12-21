{{-- 07. NILAI USAHA --}}
<section class="about-section">

    <div class="text-center">
        <div class="about-eyebrow">NILAI YANG KAMI PEGANG</div>
        <h2 class="about-title mx-auto max-w-2xl">
            Bukan hanya tentang produk, tetapi juga kepercayaan.
        </h2>
        <p class="about-desc mx-auto">
            Hubungan baik menjadi bagian penting dalam setiap langkah
            perjalanan dan perkembangan usaha kami.
        </p>
    </div>

    <div class="mt-9 grid gap-4 md:grid-cols-3">
        @foreach ($values as $value)
            <article class="about-card p-7 text-center sm:p-8">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-soft text-2xl text-[#d94f78]">
                    {{ $value['icon'] }}
                </div>
                <h3 class="mt-6 text-lg font-extrabold text-ink">
                    {{ $value['title'] }}
                </h3>
                <p class="mt-3 text-xs leading-7 text-muted">
                    {{ $value['desc'] }}
                </p>
            </article>
        @endforeach
    </div>

</section>
