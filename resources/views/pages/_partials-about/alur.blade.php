{{-- 04. ALUR KERJA --}}
<section class="about-section rounded-[26px] bg-brand-tint px-5 py-9 sm:px-9 sm:py-12">

    <div class="max-w-2xl">
        <div class="about-eyebrow">ALUR KERJA KAMI</div>
        <h2 class="about-title">Proses yang dimulai dari komunikasi.</h2>
        <p class="about-desc">
            Kami mengutamakan koordinasi yang jelas agar kebutuhan pelanggan
            dan mitra dapat dibicarakan dengan baik sejak awal.
        </p>
    </div>

    <div class="mt-9 grid gap-7 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($steps as $step)
            <div>
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white text-sm font-black text-[#d94f78] shadow-sm">
                    {{ $step['number'] }}
                </div>
                <h3 class="mt-5 text-base font-extrabold text-ink">
                    {{ $step['title'] }}
                </h3>
                <p class="mt-2 text-xs leading-7 text-muted">
                    {{ $step['desc'] }}
                </p>
            </div>
        @endforeach
    </div>

</section>
