{{-- CTA --}}
<section class="relative overflow-hidden rounded-[27px] bg-gradient-to-br from-[#a92f55] via-[#c9436d] to-[#df6385] p-8 text-white shadow-xl shadow-[#c9436d]/15 sm:p-11">
    <div class="absolute -right-16 -top-20 h-64 w-64 rounded-full bg-white/10 blur-3xl"></div>
    <div class="absolute -bottom-24 left-1/3 h-48 w-48 rounded-full bg-[#f8a9c0]/20 blur-3xl"></div>

    <div class="relative max-w-2xl">
        <p class="mb-4 text-[10px] font-black uppercase tracking-[2.5px] text-pink-100">
            Bawang Gemuk / Informasi Benih
        </p>

        <h2 class="text-3xl font-black leading-tight tracking-tight sm:text-4xl">
            Butuh informasi lebih lanjut tentang Benih {{ $seed['name'] }}?
        </h2>

        <p class="mt-4 text-sm leading-8 text-white/80">
            Hubungi Bawang Gemuk untuk menanyakan informasi benih,
            ketersediaan produk, {{ $extra ?? '' }}ukuran umbi, maupun kebutuhan
            bawang merah.
        </p>

        <div class="mt-7 flex flex-wrap gap-3">
            <a href="{{ route('contact') }}"
               style="color:#ad365b !important; background:#ffffff !important;"
               class="inline-flex items-center justify-center rounded-full bg-white px-6 py-3.5 text-xs font-black !text-[#ad365b] shadow-lg shadow-black/10 transition hover:-translate-y-1 hover:!bg-brand-soft">
                Hubungi Bawang Gemuk →
            </a>

            <a href="{{ route('education') }}"
               style="color:#ffffff !important;"
               class="inline-flex items-center justify-center rounded-full border-2 border-white bg-white/10 px-6 py-3.5 text-xs font-bold !text-white backdrop-blur-sm transition hover:-translate-y-1 hover:bg-white/20">
                Lihat Benih Lainnya
            </a>
        </div>
    </div>
</section>
