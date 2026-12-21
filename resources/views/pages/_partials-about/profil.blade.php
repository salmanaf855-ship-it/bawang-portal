{{-- 01. PROFIL BAWANG GEMUK --}}
<section class="grid items-center gap-10 lg:grid-cols-[1.02fr_.98fr] lg:gap-16">

    <div>
        <div class="about-eyebrow">CERITA KAMI</div>

        <h2 class="mt-5 text-3xl font-extrabold leading-tight tracking-tight text-ink sm:text-4xl lg:text-[43px]">
            Berawal dari langkah sederhana, tumbuh melalui kepercayaan.
        </h2>

        <div class="mt-6 space-y-4 text-sm leading-8 text-muted">
            <p>
                Bawang Gemuk merupakan usaha yang bergerak dalam perdagangan
                bawang merah dan penyediaan benih. Perjalanan usaha ini dimulai
                sekitar tahun 2018 dengan semangat untuk menghubungkan hasil
                pertanian dengan kebutuhan pasar.
            </p>
            <p>
                Dalam menjalankan kegiatan usaha, kami membangun hubungan
                dengan petani, melakukan kegiatan perdagangan, serta
                mendistribusikan bawang merah ke berbagai wilayah di Pulau Jawa.
            </p>
            <p>
                Bagi kami, perdagangan bukan sekadar kegiatan jual beli.
                Kepercayaan, komunikasi, dan hubungan baik dengan petani maupun
                mitra menjadi bagian penting dalam perjalanan Bawang Gemuk.
            </p>
        </div>

        <div class="mt-8 flex flex-wrap gap-3">
            <span class="about-pill">Perdagangan Bawang Merah</span>
            <span class="about-pill">Penyediaan Benih</span>
            <span class="about-pill">Kemitraan</span>
        </div>

        <div class="mt-9 flex flex-wrap gap-3">
            <a href="{{ route('contact') }}" class="btn btn-primary">
                Hubungi kami <span>↗</span>
            </a>
            <a href="{{ route('products') }}" class="btn btn-outline">
                Lihat produk <span>↗</span>
            </a>
        </div>
    </div>

    <div class="relative">
        <div class="about-photo h-[340px] sm:h-[440px]">
            <img
                src="{{ asset('Images/about/01-hasil-bawang.jpg') }}"
                alt="Hasil bawang merah Bawang Gemuk"
                loading="lazy"
                onerror="this.onerror=null;this.src='{{ asset('Images/placeholder.png') }}';"
            >

            <div class="about-photo-overlay"></div>

            <div class="about-photo-caption">
                <span class="text-[10px] font-extrabold uppercase tracking-[2px] text-pink-200">
                    BAWANG GEMUK
                </span>
                <h3 class="mt-2 text-2xl font-extrabold sm:text-3xl">
                    Dari petani untuk pasar.
                </h3>
                <p>Menjadi bagian dari perjalanan perdagangan bawang merah.</p>
            </div>
        </div>

        <div class="absolute -bottom-5 left-4 right-4 rounded-2xl border border-pink-100 bg-white p-4 shadow-xl shadow-[#4b2030]/10 sm:-left-7 sm:right-10 sm:p-5">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-brand-soft text-xl font-black text-[#d94f78]">
                    18
                </div>
                <div>
                    <p class="text-[10px] font-extrabold uppercase tracking-[1.8px] text-[#d94f78]">
                        SEJAK 2018
                    </p>
                    <p class="mt-1 text-sm font-bold text-ink">
                        Perjalanan Bawang Gemuk
                    </p>
                </div>
            </div>
        </div>
    </div>

</section>
