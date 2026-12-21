{{-- 05. GALERI KEGIATAN --}}
<section class="about-section">

    <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
        <div>
            <div class="about-eyebrow">GALERI KEGIATAN</div>
            <h2 class="about-title">Melihat lebih dekat perjalanan kami.</h2>
            <p class="about-desc">
                Dokumentasi kegiatan dan bagian dari perjalanan Bawang Gemuk.
            </p>
        </div>

        <div class="flex shrink-0 items-center gap-3">
            <span class="h-px w-8 bg-[#e8b8c8]"></span>
            <span class="text-[10px] font-extrabold uppercase tracking-[1.8px] text-muted">
                OUR ACTIVITIES / 01—08
            </span>
        </div>
    </div>

    <div class="about-gallery">
        @foreach ($aboutPhotos as $index => $photo)
            <article class="about-gallery-card">
                <div class="about-gallery-image">
                    <img
                        src="{{ asset($photo['src']) }}"
                        alt="{{ $photo['title'] }} - Bawang Gemuk"
                        loading="lazy"
                        onerror="this.onerror=null;this.src='{{ asset('Images/placeholder.png') }}';"
                    >
                    <span class="about-gallery-index">
                        {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                    </span>
                </div>
                <div class="about-gallery-content">
                    <div class="about-gallery-label">DOKUMENTASI</div>
                    <h3>{{ $photo['title'] }}</h3>
                    <p>{{ $photo['desc'] }}</p>
                </div>
            </article>
        @endforeach
    </div>

</section>
