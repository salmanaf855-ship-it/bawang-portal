{{-- 06. JANGKAUAN DISTRIBUSI --}}
<section class="about-section grid items-center gap-10 lg:grid-cols-[.9fr_1.1fr] lg:gap-16">

    <div>
        <div class="about-eyebrow">JANGKAUAN DISTRIBUSI</div>
        <h2 class="about-title">
            Menghubungkan hasil pertanian dengan berbagai pasar.
        </h2>
        <p class="about-desc">
            Dalam perjalanan usaha, Bawang Gemuk telah mendistribusikan
            bawang merah ke sejumlah wilayah di Pulau Jawa. Jangkauan ini
            menjadi bagian dari upaya menghubungkan hasil pertanian dengan
            kebutuhan pasar.
        </p>
        <div class="mt-7 rounded-2xl border border-line bg-brand-tint p-5">
            <p class="text-[10px] font-extrabold uppercase tracking-[1.8px] text-[#d94f78]">
                FOKUS KAMI
            </p>
            <p class="mt-3 text-sm leading-7 text-[#66545d]">
                Membangun hubungan perdagangan yang baik dan menjaga
                koordinasi dalam proses penyaluran produk.
            </p>
        </div>
    </div>

    <div class="grid grid-cols-2 gap-3">
        @foreach ($markets as $market)
            <div class="about-market">
                <span>{{ $market }}</span>
                <span>↗</span>
            </div>
        @endforeach
    </div>

</section>
