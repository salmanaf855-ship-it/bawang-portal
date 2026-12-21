@extends('layouts.admin')

@section('title', $history->exists ? 'Edit Riwayat Harga' : 'Tambah Riwayat Harga')

@section('content')

    <div class="mb-6">
        <p class="text-[10px] font-extrabold uppercase tracking-[1.8px] text-brand">Harga</p>
        <h2 class="mt-1 text-2xl font-extrabold text-ink">
            {{ $history->exists ? 'Edit Riwayat Harga' : 'Tambah Riwayat Harga' }}
        </h2>
        <p class="mt-1 text-xs text-muted">
            {{ $history->exists ? 'Ubah catatan riwayat harga.' : 'Catat riwayat harga baru secara manual.' }}
        </p>
    </div>

    @if ($errors->any())
        <div class="mb-5 max-w-2xl rounded-xl border border-[#f0dfc4] bg-[#fff9ed] px-4 py-3 text-xs text-[#795d35]">
            <p class="font-bold">Ada kesalahan:</p>
            <ul class="mt-1 list-disc pl-4">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ $history->exists ? route('admin.prices.history.update', $history->id) : route('admin.prices.history.store') }}"
          method="POST"
          class="max-w-2xl space-y-5 rounded-2xl border border-line bg-white p-6">

        @csrf
        @if ($history->exists)
            @method('PUT')
        @endif

        <div>
            <label class="mb-2 block text-[10px] font-extrabold uppercase tracking-[1.4px] text-muted">Produk (opsional — link ke harga utama)</label>
            <select name="price_id"
                    class="min-h-11 w-full rounded-xl border border-line bg-white px-4 text-sm outline-none transition focus:border-brand focus:ring-4 focus:ring-brand-soft">
                <option value="">— Tidak terhubung —</option>
                @foreach ($prices as $price)
                    <option value="{{ $price->id }}" @selected(old('price_id', $history->price_id) == $price->id)>
                        {{ $price->name }} (Rp {{ number_format((float) $price->price, 0, ',', '.') }}/{{ $price->unit }})
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="mb-2 block text-[10px] font-extrabold uppercase tracking-[1.4px] text-muted">Nama Produk *</label>
            <input name="product_name" type="text" required
                   value="{{ old('product_name', $history->product_name) }}"
                   placeholder="Contoh: Bawang Merah Konsumsi"
                   class="min-h-11 w-full rounded-xl border border-line bg-white px-4 text-sm outline-none transition focus:border-brand focus:ring-4 focus:ring-brand-soft">
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label class="mb-2 block text-[10px] font-extrabold uppercase tracking-[1.4px] text-muted">Harga (Rp) *</label>
                <input name="price" type="number" step="1" min="0" required
                       value="{{ old('price', $history->price ? (int) $history->price : '') }}"
                       placeholder="35000"
                       class="min-h-11 w-full rounded-xl border border-line bg-white px-4 text-sm outline-none transition focus:border-brand focus:ring-4 focus:ring-brand-soft">
            </div>

            <div>
                <label class="mb-2 block text-[10px] font-extrabold uppercase tracking-[1.4px] text-muted">Satuan *</label>
                <input name="unit" type="text" required
                       value="{{ old('unit', $history->unit ?? 'kg') }}"
                       placeholder="kg"
                       class="min-h-11 w-full rounded-xl border border-line bg-white px-4 text-sm outline-none transition focus:border-brand focus:ring-4 focus:ring-brand-soft">
            </div>
        </div>

        <div>
            <label class="mb-2 block text-[10px] font-extrabold uppercase tracking-[1.4px] text-muted">Tanggal *</label>
            <input name="recorded_at" type="date" required
                   value="{{ old('recorded_at', $history->recorded_at?->format('Y-m-d') ?? now()->toDateString()) }}"
                   class="min-h-11 w-full rounded-xl border border-line bg-white px-4 text-sm outline-none transition focus:border-brand focus:ring-4 focus:ring-brand-soft">
        </div>

        <div>
            <label class="mb-2 block text-[10px] font-extrabold uppercase tracking-[1.4px] text-muted">Keterangan</label>
            <textarea name="description" rows="3" placeholder="Contoh: Harga stabil menjelang akhir tahun"
                      class="w-full resize-y rounded-xl border border-line bg-white px-4 py-3 text-sm outline-none transition focus:border-brand focus:ring-4 focus:ring-brand-soft">{{ old('description', $history->description) }}</textarea>
        </div>

        <div class="flex flex-wrap gap-3 border-t border-line pt-5">
            <button type="submit"
                    class="inline-flex min-h-11 items-center justify-center rounded-xl bg-brand px-5 py-3 text-xs font-extrabold text-white transition hover:bg-brand-dark">
                {{ $history->exists ? 'Simpan Perubahan' : 'Simpan Riwayat' }}
            </button>
            <a href="{{ route('admin.prices.history') }}"
               class="inline-flex min-h-11 items-center justify-center rounded-xl border border-line bg-white px-5 py-3 text-xs font-extrabold text-muted transition hover:border-brand hover:text-brand">
                Batal
            </a>
        </div>
    </form>

@endsection
