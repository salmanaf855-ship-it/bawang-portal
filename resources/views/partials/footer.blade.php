<footer class="site-footer relative mt-auto overflow-hidden border-t border-[#f2dce4] bg-[#fff7f9] text-ink">

    {{-- DECORATIVE BACKGROUND --}}
    <div class="pointer-events-none absolute -right-28 -top-28 h-80 w-80 rounded-full bg-pink-200/30 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-32 -left-24 h-72 w-72 rounded-full bg-rose-100/40 blur-3xl"></div>

    <div class="relative mx-auto max-w-[1230px] px-5 pb-7 pt-12 sm:px-6 md:px-8 md:pt-16">

        <div class="grid grid-cols-1 gap-11 sm:grid-cols-2 lg:grid-cols-[1.35fr_0.85fr_1fr_1.1fr] lg:gap-10">

            {{-- BRAND --}}
            <div>

                <a href="{{ url('/') }}" class="group inline-flex items-center gap-3">

                    <div class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-xl transition duration-300 group-hover:scale-105">
                        <img
                            src="{{ asset('Images/logo-bawang-gemuk.png') }}"
                            alt="Logo Bawang Gemuk"
                            class="h-full w-full object-contain"
                            width="48"
                            height="48"
                            loading="lazy"
                            onerror="this.onerror=null;this.src='{{ asset('Images/placeholder.png') }}';"
                        >
                    </div>

                    <div class="leading-tight">
                        <span class="block text-xl font-extrabold tracking-tight text-ink">
                            Bawang <span class="text-[#cf4770]">Gemuk.</span>
                        </span>
                        <span class="text-[9px] font-bold tracking-[2px] text-muted">
                            MITRA BAWANG MERAH
                        </span>
                    </div>

                </a>

                <p class="mt-5 max-w-sm text-[13px] leading-7 text-muted">
                    Menghubungkan petani dengan kebutuhan pasar melalui kegiatan perdagangan, penyediaan benih, dan distribusi bawang merah.
                </p>

                <div class="mt-5 inline-flex items-center gap-2 rounded-full border border-line bg-white/80 px-3.5 py-2">
                    <span class="h-2 w-2 rounded-full bg-[#d94f78]"></span>
                    <span class="text-[9px] font-extrabold tracking-[1.2px] text-[#806b75]">
                        CONNECTING FARMERS & MARKETS
                    </span>
                </div>

            </div>


            {{-- NAVIGATION --}}
            <div>

                <h3 class="mb-5 text-[11px] font-extrabold tracking-[2px] text-[#bd365f]">
                    JELAJAHI
                </h3>

                <nav class="flex flex-col gap-3">

                    <a href="{{ url('/') }}" class="footer-link">Beranda</a>
                    <a href="{{ route('about') }}" class="footer-link">Tentang Kami</a>
                    <a href="{{ route('products') }}" class="footer-link">Produk</a>
                    <a href="{{ route('prices') }}" class="footer-link">Harga</a>
                    <a href="{{ route('partnership') }}" class="footer-link">Kemitraan</a>
                    <a href="{{ route('education') }}" class="footer-link">Edukasi</a>
                    <a href="{{ route('contact') }}" class="footer-link">Kontak</a>

                </nav>

            </div>


            {{-- BUSINESS SERVICES --}}
            <div>

                <h3 class="mb-5 text-[11px] font-extrabold tracking-[2px] text-[#bd365f]">
                    KEGIATAN USAHA
                </h3>

                <div class="flex flex-col gap-3">

                    <a href="{{ route('products') }}" class="footer-link">
                        Perdagangan Bawang Merah
                    </a>

                    <a href="{{ route('products') }}" class="footer-link">
                        Penyediaan Benih
                    </a>

                    <a href="{{ route('partnership') }}" class="footer-link">
                        Kemitraan Petani
                    </a>

                    <a href="{{ route('partnership') }}" class="footer-link">
                        Kerja Sama Perdagangan
                    </a>

                    <a href="{{ route('contact') }}" class="footer-link">
                        Informasi Produk
                    </a>

                </div>

                <div class="mt-7 border-t border-line pt-5">

                    <h4 class="mb-3 text-[10px] font-extrabold tracking-[1.5px] text-[#bd365f]">
                        JANGKAUAN DISTRIBUSI
                    </h4>

                    <p class="text-[12px] leading-7 text-muted">
                        Solo, Semarang, Yogyakarta, Wonogiri, Malang, Surabaya, dan Jakarta.
                    </p>

                </div>

            </div>


            {{-- CONTACT --}}
            <div>

                <h3 class="mb-5 text-[11px] font-extrabold tracking-[2px] text-[#bd365f]">
                    HUBUNGI KAMI
                </h3>

                <p class="mb-5 text-[13px] leading-7 text-muted">
                    Punya pertanyaan mengenai produk, benih, harga, atau peluang kerja sama? Mari mulai percakapan bersama kami.
                </p>

                <a
                    href="{{ config('bawanggemuk.whatsapp_url') }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    style="color:#ffffff !important;"
                    class="group inline-flex w-full items-center justify-between gap-3 rounded-xl bg-brand-dark px-4 py-3.5 !text-white shadow-[0_7px_18px_rgba(169,47,85,.22)] transition duration-300 hover:-translate-y-1 hover:bg-[#8f2547] hover:shadow-lg"
                >

                    <span class="flex items-center gap-3">

                        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-white/15">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M20.52 3.48A11.8 11.8 0 0 0 12.08 0C5.54 0 .22 5.32.22 11.86c0 2.09.55 4.13 1.59 5.93L.12 24l6.36-1.67a11.8 11.8 0 0 0 5.6 1.42h.01c6.54 0 11.86-5.32 11.86-11.86 0-3.17-1.23-6.15-3.43-8.41ZM12.09 21.7a9.8 9.8 0 0 1-5-1.37l-.36-.21-3.77.99 1.01-3.67-.23-.38a9.78 9.78 0 0 1-1.5-5.2c0-5.43 4.42-9.85 9.85-9.85 2.63 0 5.1 1.03 6.96 2.89a9.78 9.78 0 0 1 2.88 6.97c0 5.43-4.42 9.85-9.84 9.85Zm5.4-7.38c-.3-.15-1.77-.87-2.04-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.25-.46-2.38-1.47-.88-.79-1.48-1.77-1.65-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.03-.52-.07-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.49s1.07 2.89 1.22 3.09c.15.2 2.1 3.2 5.08 4.49.71.31 1.27.5 1.7.64.72.23 1.37.2 1.88.12.58-.09 1.77-.72 2.02-1.42.25-.7.25-1.3.17-1.42-.08-.12-.27-.2-.57-.35Z"/>
                            </svg>
                        </span>

                        <span class="text-left">
                            <span class="block text-xs font-extrabold">WhatsApp</span>
                            <span class="mt-0.5 block text-[10px] text-white/75">
                                Hubungi tim Bawang Gemuk
                            </span>
                        </span>

                    </span>

                    <span class="text-lg transition duration-300 group-hover:translate-x-1">↗</span>

                </a>

                <a
                    href="{{ route('contact') }}"
                    style="color:#bd365f !important;"
                    class="mt-3 inline-flex w-full items-center justify-center gap-2 rounded-xl border border-[#efd6df] bg-white px-4 py-3 text-xs font-bold !text-[#bd365f] transition duration-300 hover:border-[#d94f78] hover:!bg-brand-soft"
                >
                    Informasi Kontak
                    <span>↗</span>
                </a>

            </div>

        </div>


        {{-- FOOTER BOTTOM --}}
        <div class="relative mt-12 border-t border-line pt-6 md:mt-14">

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                <p class="text-[11px] leading-6 text-[#988790]">
                    © {{ date('Y') }}
                    <span class="font-bold text-[#6e5963]">Bawang Gemuk.</span>
                    All rights reserved.
                </p>

                <div class="flex flex-wrap items-center gap-x-4 gap-y-2 text-[9px] font-extrabold tracking-[1.2px] text-[#bd6682]">
                    <span>QUALITY</span>
                    <span class="h-1 w-1 rounded-full bg-[#d99aad]"></span>
                    <span>TRUST</span>
                    <span class="h-1 w-1 rounded-full bg-[#d99aad]"></span>
                    <span>PARTNERSHIP</span>
                </div>

            </div>

            <p class="mt-4 text-[10px] leading-6 text-muted">
                Bawang Gemuk — Tumbuh bersama petani, bergerak melayani pasar.
            </p>

        </div>

    </div>

</footer>