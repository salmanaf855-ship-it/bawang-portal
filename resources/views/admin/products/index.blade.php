@extends('layouts.admin')

@section('title', 'Produk')

@section('content')

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-[10px] font-extrabold uppercase tracking-[1.8px] text-brand">Produk</p>
            <h2 class="mt-1 text-2xl font-extrabold text-ink">Daftar Produk</h2>
            <p class="mt-1 text-xs text-muted">Kelola katalog produk bawang merah dan benih.</p>
        </div>

        <a href="{{ route('admin.products.create') }}"
           class="inline-flex min-h-11 shrink-0 items-center justify-center gap-2 rounded-xl bg-brand px-5 py-3 text-xs font-extrabold text-white transition hover:bg-brand-dark">
            + Tambah Produk
        </a>
    </div>

    @if (session('success'))
        <div class="mt-5 rounded-xl border border-[#dcebdd] bg-[#f5faf5] px-4 py-3 text-xs font-bold text-[#526f57]">
            {{ session('success') }}
        </div>
    @endif

    <div class="mt-6 overflow-hidden rounded-2xl border border-line bg-white">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[640px] text-left text-xs">
                <thead class="bg-brand-tint text-[10px] font-extrabold uppercase tracking-[1.4px] text-muted">
                    <tr>
                        <th class="px-5 py-4">#</th>
                        <th class="px-5 py-4">Nama Produk</th>
                        <th class="px-5 py-4">Kategori</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse ($products as $product)
                        <tr class="hover:bg-brand-tint/50">
                            <td class="px-5 py-4 font-bold text-muted">{{ $product->id }}</td>
                            <td class="px-5 py-4">
                                <p class="font-extrabold text-ink">{{ $product->name }}</p>
                                <p class="mt-1 text-[10px] text-muted">{{ $product->description }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <span class="rounded-md bg-brand-soft px-2.5 py-1 text-[10px] font-bold text-brand">
                                    {{ $product->category }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                @if ($product->is_active)
                                    <span class="inline-flex items-center gap-1.5 rounded-md bg-[#f0f7ef] px-2.5 py-1 text-[10px] font-bold text-[#55794d]">
                                        <span class="h-1.5 w-1.5 rounded-full bg-[#719767]"></span>
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-md bg-[#faf4f1] px-2.5 py-1 text-[10px] font-bold text-[#94715f]">
                                        Draft
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.products.edit', $product->id) }}"
                                       class="rounded-lg border border-line px-3 py-1.5 text-[10px] font-bold text-muted transition hover:border-brand hover:text-brand">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')" class="inline">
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
                            <td colspan="5" class="px-5 py-12 text-center text-xs text-muted">
                                Belum ada produk. Klik <strong>+ Tambah Produk</strong> untuk mulai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection
