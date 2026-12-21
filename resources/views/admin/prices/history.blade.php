@extends('layouts.admin')

@section('title', 'Riwayat Harga')

@section('content')

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-[10px] font-extrabold uppercase tracking-[1.8px] text-brand">Harga</p>
            <h2 class="mt-1 text-2xl font-extrabold text-ink">Riwayat Harga</h2>
            <p class="mt-1 text-xs text-muted">Catatan perubahan harga dari waktu ke waktu.</p>
        </div>

        <div class="flex shrink-0 items-center gap-2">
            <a href="{{ route('admin.prices.index') }}"
               class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl border border-line bg-white px-5 py-3 text-xs font-extrabold text-muted transition hover:border-brand hover:text-brand">
                ← Harga Utama
            </a>
            <a href="{{ route('admin.prices.history.create') }}"
               class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-brand px-5 py-3 text-xs font-extrabold text-white transition hover:bg-brand-dark">
                + Tambah Riwayat
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="mt-5 rounded-xl border border-[#dcebdd] bg-[#f5faf5] px-4 py-3 text-xs font-bold text-[#526f57]">
            {{ session('success') }}
        </div>
    @endif

    <div class="mt-6 overflow-hidden rounded-2xl border border-line bg-white">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[820px] text-left text-xs">
                <thead class="bg-brand-tint text-[10px] font-extrabold uppercase tracking-[1.4px] text-muted">
                    <tr>
                        <th class="px-5 py-4">Tanggal</th>
                        <th class="px-5 py-4">Produk</th>
                        <th class="px-5 py-4">Harga</th>
                        <th class="px-5 py-4">Satuan</th>
                        <th class="px-5 py-4">Keterangan</th>
                        <th class="px-5 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse ($histories as $history)
                        <tr class="hover:bg-brand-tint/50">
                            <td class="px-5 py-4 font-bold text-ink whitespace-nowrap">
                                {{ $history->recorded_at->translatedFormat('d M Y') }}
                            </td>
                            <td class="px-5 py-4 font-extrabold text-ink">
                                {{ $history->product_name }}
                            </td>
                            <td class="px-5 py-4 font-black text-brand whitespace-nowrap">
                                Rp {{ number_format((float) $history->price, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-4 text-muted">{{ $history->unit }}</td>
                            <td class="px-5 py-4 text-muted">{{ $history->description }}</td>
                            <td class="px-5 py-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.prices.history.edit', $history->id) }}"
                                       class="rounded-lg border border-line px-3 py-1.5 text-[10px] font-bold text-muted transition hover:border-brand hover:text-brand">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.prices.history.destroy', $history->id) }}" method="POST" onsubmit="return confirm('Hapus riwayat harga ini?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="rounded-lg border border-line px-3 py-1.5 text-[10px] font-bold text-[#c34b70] transition hover:border-[#c34b70] hover:bg-[#fff0f4]">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-xs text-muted">
                                Belum ada riwayat harga. Klik <strong>+ Tambah Riwayat</strong> atau edit harga utama untuk mencatat perubahan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($histories->hasPages())
            <div class="border-t border-line px-5 py-4">
                {{ $histories->links() }}
            </div>
        @endif
    </div>

@endsection
