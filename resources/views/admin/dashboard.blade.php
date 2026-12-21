@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

    {{-- STATS --}}
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($stats as $stat)
            <div class="rounded-2xl border border-line bg-white p-5">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-extrabold uppercase tracking-[1.6px] text-muted">
                        {{ $stat['label'] }}
                    </span>
                    <span class="text-2xl">{{ $stat['icon'] }}</span>
                </div>
                <p class="mt-4 text-3xl font-black tracking-tight text-ink">{{ $stat['value'] }}</p>
                <p class="mt-1 text-xs text-muted">{{ $stat['hint'] }}</p>
            </div>
        @endforeach
    </div>

    {{-- SHORTCUT --}}
    <div class="mt-6 grid gap-4 lg:grid-cols-2">
        <a href="{{ route('admin.products.index') }}"
           class="group rounded-2xl border border-line bg-white p-6 transition hover:-translate-y-1 hover:border-brand-soft hover:shadow-lg">
            <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-soft text-2xl">🧅</span>
            <h3 class="mt-4 text-base font-extrabold text-ink">Kelola Produk</h3>
            <p class="mt-2 text-xs leading-6 text-muted">
                Tambah, ubah, dan lihat daftar produk Bawang Gemuk.
            </p>
        </a>

        <a href="{{ route('admin.prices.index') }}"
           class="group rounded-2xl border border-line bg-white p-6 transition hover:-translate-y-1 hover:border-brand-soft hover:shadow-lg">
            <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-soft text-2xl">💰</span>
            <h3 class="mt-4 text-base font-extrabold text-ink">Kelola Harga</h3>
            <p class="mt-2 text-xs leading-6 text-muted">
                Atur harga bawang merah, benih, dan riwayatnya.
            </p>
        </a>

        <a href="{{ route('admin.messages.index') }}"
   class="group rounded-2xl border border-line bg-white p-6 transition hover:-translate-y-1 hover:border-brand-soft hover:shadow-lg">
    <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-soft text-2xl">💬</span>
    <h3 class="mt-4 text-base font-extrabold text-ink">Pesan Masuk</h3>
    <p class="mt-2 text-xs leading-6 text-muted">
        Lihat pesan dan pertanyaan dari pengunjung website.
    </p>
        </a>
    </div>

    {{-- RECENT MESSAGES --}}
    <div class="mt-6 rounded-2xl border border-line bg-white">
        <div class="flex items-center justify-between border-b border-line px-6 py-4">
            <h2 class="text-sm font-extrabold text-ink">Pesan Terbaru</h2>
            <a href="{{ route('admin.messages.index') }}" class="text-[11px] font-bold text-brand hover:underline">
                Lihat semua →
            </a>
        </div>

        @forelse ($recentMessages as $message)
            <div class="border-b border-line px-6 py-4 last:border-b-0">
                <div class="flex items-start justify-between gap-4">
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <p class="text-sm font-bold text-ink">{{ $message->name }}</p>
                            @if (! $message->is_read)
                                <span class="rounded-md bg-brand px-2 py-0.5 text-[9px] font-bold text-white">BARU</span>
                            @endif
                        </div>
                        <p class="mt-1 text-xs text-muted">{{ $message->subject }}</p>
                        <p class="mt-2 line-clamp-2 text-xs text-muted">{{ $message->message }}</p>
                    </div>
                    <span class="shrink-0 text-[10px] text-muted">
                        {{ $message->created_at->diffForHumans() }}
                    </span>
                </div>
            </div>
        @empty
            <div class="px-6 py-8 text-center text-xs text-muted">
                Belum ada pesan masuk.
            </div>
        @endforelse
    </div>

@endsection
