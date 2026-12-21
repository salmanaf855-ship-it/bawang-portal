@php
    $currentRoute = request()->route()?->getName();
    $isHome = $currentRoute === 'home';

    $whatsappUrl = config('bawanggemuk.whatsapp_url')
    ?: 'https://wa.me/' . config('bawanggemuk.whatsapp_number');

    $navigation = [
        [
            'label' => 'Beranda',
            'url' => url('/'),
            'route' => 'home',
        ],
        [
            'label' => 'Tentang Kami',
            'url' => route('about'),
            'route' => 'about',
        ],
        [
            'label' => 'Produk',
            'url' => route('products'),
            'route' => 'products',
        ],
        [
            'label' => 'Harga',
            'url' => route('prices'),
            'route' => 'prices',
        ],
        [
            'label' => 'Kemitraan',
            'url' => route('partnership'),
            'route' => 'partnership',
        ],
        [
            'label' => 'Edukasi',
            'url' => route('education'),
            'route' => 'education',
        ],
        [
            'label' => 'Kontak',
            'url' => route('contact'),
            'route' => 'contact',
        ],
    ];
@endphp

<header class="site-header sticky top-0 z-50 w-full border-b border-[#f5e4e9] bg-white/95">

    <div class="mx-auto flex min-h-[76px] max-w-7xl items-center justify-between px-5 md:px-8">

        {{-- LOGO --}}
        <a href="{{ url('/') }}" class="brand-logo group flex shrink-0 items-center gap-3">

            <div class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-xl transition duration-300 group-hover:scale-105">
                <img
                    src="{{ asset('Images/logo-bawang-gemuk.png') }}"
                    alt="Logo Bawang Gemuk"
                    class="h-full w-full object-contain"
                    width="48"
                    height="48"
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

        {{-- DESKTOP NAVIGATION --}}
        <nav class="desktop-navigation hidden items-center gap-4 md:flex lg:gap-6">

            @foreach ($navigation as $item)

                @php
                    $isActive = $item['route'] === 'home'
                        ? $isHome
                        : (
                            $currentRoute === $item['route']
                            || (
                                $item['route'] === 'education'
                                && request()->is('edukasi/*')
                            )
                        );
                @endphp

                <a
                    href="{{ $item['url'] }}"
                    @if($isActive) aria-current="page" @endif
                    class="nav-link {{ $isActive ? 'is-active' : '' }}"
                >
                    {{ $item['label'] }}
                </a>

            @endforeach

        </nav>

        {{-- DESKTOP CONTACT BUTTON --}}
        <a
            href="{{ $whatsappUrl }}"
            target="_blank"
            rel="noopener noreferrer"
            class="desktop-contact hidden shrink-0 items-center gap-2 rounded-full bg-brand-dark px-5 py-3 text-xs font-extrabold text-white shadow-[0_5px_15px_rgba(169,47,85,.25)] transition duration-300 hover:-translate-y-0.5 hover:bg-[#8f2547] hover:shadow-lg md:inline-flex"
        >
            Hubungi Kami
            <span>↗</span>
        </a>

        {{-- MOBILE HAMBURGER --}}
        <button
            id="mobile-menu-button"
            type="button"
            aria-label="Buka menu"
            aria-expanded="false"
            aria-controls="mobile-menu"
            class="flex h-11 w-11 items-center justify-center rounded-xl border border-line bg-[#fff7f9] text-[#bd365f] transition hover:border-[#d94f78] hover:bg-[#ffedf2] md:hidden"
        >

            <svg
                id="menu-open-icon"
                xmlns="http://www.w3.org/2000/svg"
                class="h-6 w-6"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
                stroke-width="2"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M4 6h16M4 12h16M4 18h16"
                />
            </svg>

            <svg
                id="menu-close-icon"
                xmlns="http://www.w3.org/2000/svg"
                class="hidden h-6 w-6"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
                stroke-width="2"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M6 18L18 6M6 6l12 12"
                />
            </svg>

        </button>

    </div>

    {{-- MOBILE DROPDOWN --}}
    <div
        id="mobile-menu"
        class="absolute left-0 right-0 top-full hidden border-t border-[#f5e4e9] bg-white px-5 py-5 shadow-[0_15px_30px_rgba(80,30,50,.10)] md:hidden"
    >

        <nav class="mx-auto flex max-w-7xl flex-col gap-1">

            @foreach ($navigation as $item)

                @php
                    $isActive = $item['route'] === 'home'
                        ? $isHome
                        : (
                            $currentRoute === $item['route']
                            || (
                                $item['route'] === 'education'
                                && request()->is('edukasi/*')
                            )
                        );
                @endphp

                <a
                    href="{{ $item['url'] }}"
                    @if($isActive) aria-current="page" @endif
                    class="mobile-nav-link {{ $isActive ? 'is-active' : '' }}"
                >
                    <span>{{ $item['label'] }}</span>

                    @if($isActive)
                        <span class="h-2 w-2 rounded-full bg-[#cf4770]"></span>
                    @endif

                </a>

            @endforeach

            {{-- MOBILE CONTACT BUTTON --}}
            <a
                href="{{ $whatsappUrl }}"
                target="_blank"
                rel="noopener noreferrer"
                class="mt-3 flex items-center justify-center gap-2 rounded-full bg-brand-dark px-5 py-3 text-center text-sm font-extrabold text-white shadow-[0_5px_15px_rgba(169,47,85,.25)] transition duration-300 hover:bg-[#8f2547]"
            >
                Hubungi Kami
                <span>↗</span>
            </a>

        </nav>

    </div>

</header>


{{-- HEADER STYLE --}}


{{-- MOBILE MENU SCRIPT --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const button = document.getElementById('mobile-menu-button');
    const menu = document.getElementById('mobile-menu');
    const openIcon = document.getElementById('menu-open-icon');
    const closeIcon = document.getElementById('menu-close-icon');

    if (!button || !menu || !openIcon || !closeIcon) {
        return;
    }

    function closeMenu() {
        menu.classList.add('hidden');

        openIcon.classList.remove('hidden');
        closeIcon.classList.add('hidden');

        button.setAttribute('aria-expanded', 'false');
        button.setAttribute('aria-label', 'Buka menu');
    }

    function openMenu() {
        menu.classList.remove('hidden');

        openIcon.classList.add('hidden');
        closeIcon.classList.remove('hidden');

        button.setAttribute('aria-expanded', 'true');
        button.setAttribute('aria-label', 'Tutup menu');
    }

    button.addEventListener('click', function () {
        const isOpen = !menu.classList.contains('hidden');

        if (isOpen) {
            closeMenu();
        } else {
            openMenu();
        }
    });

    document.addEventListener('click', function (event) {
        if (
            !button.contains(event.target) &&
            !menu.contains(event.target)
        ) {
            closeMenu();
        }
    });

    menu.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', closeMenu);
    });

    window.addEventListener('resize', function () {
        if (window.innerWidth >= 768) {
            closeMenu();
        }
    });

});
</script>