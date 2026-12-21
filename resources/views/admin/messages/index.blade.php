@extends('layouts.admin')

@section('title', 'Pesan')

@section('content')

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-[10px] font-extrabold uppercase tracking-[1.8px] text-brand">Pesan</p>
            <h2 class="mt-1 text-2xl font-extrabold text-ink">Pesan Masuk</h2>
            <p class="mt-1 text-xs text-muted">Pesan dari pengunjung website.</p>
        </div>
    </div>

    @if (session('success'))
        <div class="mt-5 rounded-xl border border-[#dcebdd] bg-[#f5faf5] px-4 py-3 text-xs font-bold text-[#526f57]">
            {{ session('success') }}
        </div>
    @endif

    <div class="mt-6 overflow-hidden rounded-2xl border border-line bg-white">
        @forelse ($messages as $message)
            <div class="border-b border-line px-6 py-5 last:border-b-0 {{ ! $message->is_read ? 'bg-brand-tint/40' : '' }}">
                <div class="flex items-start justify-between gap-4">
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <p class="text-sm font-extrabold text-ink">{{ $message->name }}</p>
                            @if (! $message->is_read)
                                <span class="rounded-md bg-brand px-2 py-0.5 text-[9px] font-bold text-white">BARU</span>
                            @endif
                        </div>
                        <p class="mt-1 text-[11px] text-muted">
                            📱 {{ $message->phone }} · 📌 {{ $message->subject }}
                        </p>
                        <p class="mt-3 text-sm leading-7 text-ink-soft">{{ $message->message }}</p>
                        <p class="mt-2 text-[10px] text-muted">
                            {{ $message->created_at->translatedFormat('d M Y · H:i') }}
                        </p>
                    </div>

                    <div class="flex shrink-0 flex-col gap-2">
                        @if (! $message->is_read)
                            <form action="{{ route('admin.messages.read', $message->id) }}" method="POST">
                                @csrf
                                <button type="submit"
                                        class="w-full rounded-lg border border-line px-3 py-1.5 text-[10px] font-bold text-muted transition hover:border-brand hover:text-brand">
                                    Tandai Dibaca
                                </button>
                            </form>
                        @endif

                        <form action="{{ route('admin.messages.destroy', $message->id) }}" method="POST" onsubmit="return confirm('Hapus pesan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="w-full rounded-lg border border-line px-3 py-1.5 text-[10px] font-bold text-[#c34b70] transition hover:border-[#c34b70] hover:bg-[#fff0f4]">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="flex flex-col items-center justify-center px-6 py-16 text-center">
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-soft text-2xl">💬</div>
                <h3 class="mt-5 text-base font-extrabold text-ink">Belum ada pesan</h3>
                <p class="mt-2 max-w-sm text-xs leading-6 text-muted">
                    Pesan dari pengunjung website akan muncul di sini setelah form kontak terhubung ke database.
                </p>
            </div>
        @endforelse
    </div>

@endsection
