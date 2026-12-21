{{-- 03. LAYANAN USAHA --}}
<section class="about-section">

    <div class="max-w-2xl">
        <div class="about-eyebrow">APA YANG KAMI KERJAKAN</div>
        <h2 class="about-title">Kegiatan usaha yang saling terhubung.</h2>
        <p class="about-desc">
            Bawang Gemuk menjalankan beberapa kegiatan usaha yang mendukung
            kebutuhan perdagangan bawang merah, petani, pelanggan, dan mitra.
        </p>
    </div>

    <div class="mt-9 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($services as $service)
            <article class="about-card group p-6 sm:p-7">

                <div class="flex items-center justify-between">
                    <span class="about-number">{{ $service['number'] }}</span>
                    <span class="text-2xl text-[#d94f78] transition-transform duration-300 group-hover:rotate-12">
                        {{ $service['icon'] }}
                    </span>
                </div>

                <h3 class="mt-7 text-lg font-extrabold tracking-tight text-ink">
                    {{ $service['title'] }}
                </h3>

                <p class="mt-3 text-xs leading-7 text-muted">
                    {{ $service['desc'] }}
                </p>

                <div class="about-line mt-6"></div>

                <div class="mt-4 text-[10px] font-extrabold uppercase tracking-[1.6px] text-[#d94f78]">
                    BAWANG GEMUK
                </div>

            </article>
        @endforeach
    </div>

</section>
