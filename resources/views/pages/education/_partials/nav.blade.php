{{-- NAVIGASI STICKY --}}
<nav class="sticky top-20 z-30 -mx-2 overflow-x-auto rounded-2xl border border-line bg-white/95 p-2 shadow-sm backdrop-blur-md">
    <div class="flex min-w-max items-center gap-2">
        @foreach ($nav as $item)
            <a href="{{ $item[0] }}"
               class="rounded-xl px-4 py-2.5 text-[11px] font-bold text-muted transition hover:bg-brand-soft hover:text-[#c34b70]">
                {{ $item[1] }}
            </a>
        @endforeach
    </div>
</nav>
