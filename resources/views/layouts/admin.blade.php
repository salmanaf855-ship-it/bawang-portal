<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Admin — Bawang Gemuk')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-[#fbf7f8] text-ink">

<div class="flex min-h-screen">

    {{-- SIDEBAR --}}
    <aside id="admin-sidebar"
           class="fixed inset-y-0 left-0 z-40 w-64 -translate-x-full transform border-r border-line bg-white transition-transform duration-300 lg:static lg:translate-x-0">

        {{-- Logo --}}
        <div class="flex h-16 items-center gap-3 border-b border-line px-5">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center overflow-hidden rounded-xl">
                <img src="{{ asset('Images/logo-bawang-gemuk.png') }}"
                     alt="Logo Bawang Gemuk"
                     class="h-full w-full object-contain"
                     onerror="this.onerror=null;this.src='{{ asset('Images/placeholder.png') }}';">
            </div>
            <div class="leading-tight">
                <span class="block text-base font-extrabold text-ink">
                    Bawang <span class="text-brand">Gemuk.</span>
                </span>
                <span class="text-[9px] font-bold tracking-[1.5px] text-muted">
                    ADMIN PANEL
                </span>
            </div>
        </div>

        {{-- Nav --}}
        <nav class="p-4">
            @php
                $menu = [
    ['route' => 'admin.dashboard',        'label' => 'Dashboard', 'icon' => '📊'],
    ['route' => 'admin.products.index',   'label' => 'Produk',    'icon' => '🧅'],
    ['route' => 'admin.prices.index',     'label' => 'Harga',     'icon' => '💰'],
    ['route' => 'admin.messages.index',   'label' => 'Pesan',     'icon' => '💬'],
];
                $currentRoute = request()->route()?->getName();
            @endphp

            <ul class="space-y-1">
                @foreach ($menu as $item)
                    @php
                        $isActive = $currentRoute === $item['route']
                            || str_starts_with((string) $currentRoute, str_replace('.index', '', $item['route']) . '.');
                    @endphp

                    <li>
                        <a href="{{ route($item['route']) }}"
                           class="flex items-center gap-3 rounded-xl px-3.5 py-3 text-sm font-bold transition
                                  {{ $isActive
                                        ? 'bg-brand-soft text-brand'
                                        : 'text-muted hover:bg-brand-tint hover:text-brand-dark' }}">
                            <span class="text-lg">{{ $item['icon'] }}</span>
                            {{ $item['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>

            <div class="mt-8 border-t border-line pt-4">
    <form action="{{ route('admin.logout') }}" method="POST">
        @csrf
        <button type="submit"
                class="flex w-full items-center gap-3 rounded-xl px-3.5 py-3 text-sm font-bold text-muted transition hover:bg-brand-tint hover:text-brand-dark">
            <span class="text-lg">🚪</span>
            Logout
        </button>
    </form>
</div>
        </nav>
    </aside>

    {{-- MAIN --}}
    <div class="flex flex-1 flex-col min-w-0">

        {{-- TOPBAR --}}
        <header class="sticky top-0 z-30 flex h-16 items-center justify-between gap-4 border-b border-line bg-white/95 px-5 backdrop-blur lg:px-8">
            <button id="admin-sidebar-toggle"
                    type="button"
                    class="flex h-10 w-10 items-center justify-center rounded-xl border border-line bg-brand-tint text-brand transition hover:bg-brand-soft lg:hidden"
                    aria-label="Toggle sidebar">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

            <div class="min-w-0 flex-1">
                <h1 class="truncate text-lg font-extrabold text-ink">@yield('title', 'Admin')</h1>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ url('/') }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="hidden items-center gap-2 rounded-full border border-line bg-white px-4 py-2 text-xs font-bold text-muted transition hover:border-brand hover:text-brand sm:inline-flex">
                    Lihat Website ↗
                </a>

                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-brand text-sm font-extrabold text-white">
                    A
                </div>
            </div>
        </header>

        {{-- CONTENT --}}
        <main class="flex-1 px-5 py-8 lg:px-8">
            @yield('content')
        </main>
    </div>

    {{-- OVERLAY (mobile) --}}
    <div id="admin-sidebar-overlay" class="fixed inset-0 z-30 hidden bg-black/40 lg:hidden"></div>
</div>

@stack('scripts')

<script>
document.addEventListener('DOMContentLoaded', function () {
    const sidebar = document.getElementById('admin-sidebar');
    const overlay = document.getElementById('admin-sidebar-overlay');
    const toggle = document.getElementById('admin-sidebar-toggle');
    if (!sidebar || !overlay || !toggle) return;

    function closeSidebar() {
        sidebar.classList.add('-translate-x-full');
        overlay.classList.add('hidden');
    }
    function openSidebar() {
        sidebar.classList.remove('-translate-x-full');
        overlay.classList.remove('hidden');
    }

    toggle.addEventListener('click', function () {
        const isClosed = sidebar.classList.contains('-translate-x-full');
        if (isClosed) openSidebar(); else closeSidebar();
    });
    overlay.addEventListener('click', closeSidebar);
    window.addEventListener('resize', function () {
        if (window.innerWidth >= 1024) {
            sidebar.classList.remove('-translate-x-full');
            overlay.classList.add('hidden');
        }
    });
});
</script>

</body>
</html>
