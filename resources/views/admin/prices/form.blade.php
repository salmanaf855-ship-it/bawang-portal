@extends('layouts.admin')

@section('title', $price->exists ? 'Edit Harga' : 'Tambah Harga')

@section('content')

    <div class="mb-6">
        <p class="text-[10px] font-extrabold uppercase tracking-[1.8px] text-brand">Harga</p>
        <h2 class="mt-1 text-2xl font-extrabold text-ink">
            {{ $price->exists ? 'Edit Harga' : 'Tambah Harga' }}
        </h2>
        <p class="mt-1 text-xs text-muted">
            {{ $price->exists ? 'Perubahan harga otomatis dicatat ke riwayat.' : 'Isi detail harga baru.' }}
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

    <form action="{{ $price->exists ? route('admin.prices.update', $price->id) : route('admin.prices.store') }}"
          method="POST"
          class="max-w-2xl space-y-5 rounded-2xl border border-line bg-white p-6">

        @csrf
        @if ($price->exists)
            @method('PUT')
        @endif

        <div>
            <label class="mb-2 block text-[10px] font-extrabold uppercase tracking-[1.4px] text-muted">Nama Produk *</label>
            <input name="name" type="text" required
                   value="{{ old('name', $price->name) }}"
                   placeholder="Contoh: Bawang Merah Konsumsi"
                   class="min-h-11 w-full rounded-xl border border-line bg-white px-4 text-sm outline-none transition focus:border-brand focus:ring-4 focus:ring-brand-soft">
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label class="mb-2 block text-[10px] font-extrabold uppercase tracking-[1.4px] text-muted">Kategori *</label>
                <select name="category" required
                        class="min-h-11 w-full rounded-xl border border-line bg-white px-4 text-sm outline-none transition focus:border-brand focus:ring-4 focus:ring-brand-soft">
                    <option value="BAWANG KONSUMSI" @selected(old('category', $price->category) === 'BAWANG KONSUMSI')>Bawang Konsumsi</option>
                    <option value="BENIH BUDIDAYA" @selected(old('category', $price->category) === 'BENIH BUDIDAYA')>Benih Budidaya</option>
                </select>
            </div>

            <div>
                <label class="mb-2 block text-[10px] font-extrabold uppercase tracking-[1.4px] text-muted">Satuan *</label>
                <input name="unit" type="text" required
                       value="{{ old('unit', $price->unit ?? 'Kilogram (kg)') }}"
                       placeholder="Kilogram (kg)"
                       class="min-h-11 w-full rounded-xl border border-line bg-white px-4 text-sm outline-none transition focus:border-brand focus:ring-4 focus:ring-brand-soft">
            </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label class="mb-2 block text-[10px] font-extrabold uppercase tracking-[1.4px] text-muted">Harga (Rp)</label>
                <input name="price" type="number" step="1" min="0"
                       value="{{ old('price', $price->price ? (int) $price->price : '') }}"
                       placeholder="35000"
                       class="min-h-11 w-full rounded-xl border border-line bg-white px-4 text-sm outline-none transition focus:border-brand focus:ring-4 focus:ring-brand-soft">
            </div>

            <div>
                <label class="mb-2 block text-[10px] font-extrabold uppercase tracking-[1.4px] text-muted">Status</label>
                <select name="is_active"
                        class="min-h-11 w-full rounded-xl border border-line bg-white px-4 text-sm outline-none transition focus:border-brand focus:ring-4 focus:ring-brand-soft">
                    <option value="1" @selected((string) old('is_active', (int) ($price->is_active ?? 1)) === '1')>Aktif</option>
                    <option value="0" @selected((string) old('is_active', (int) ($price->is_active ?? 1)) === '0')>Draft</option>
                </select>
            </div>
        </div>

        <div>
            <label class="mb-2 block text-[10px] font-extrabold uppercase tracking-[1.4px] text-muted">Deskripsi</label>
            <textarea name="description" rows="3" placeholder="Deskripsi harga..."
                      class="w-full resize-y rounded-xl border border-line bg-white px-4 py-3 text-sm outline-none transition focus:border-brand focus:ring-4 focus:ring-brand-soft">{{ old('description', $price->description) }}</textarea>
        </div>

        <div class="flex flex-wrap gap-3 border-t border-line pt-5">
            <button type="submit"
                    class="inline-flex min-h-11 items-center justify-center rounded-xl bg-brand px-5 py-3 text-xs font-extrabold text-white transition hover:bg-brand-dark">
                {{ $price->exists ? 'Simpan Perubahan' : 'Simpan Harga' }}
            </button>
            <a href="{{ route('admin.prices.index') }}"
               class="inline-flex min-h-11 items-center justify-center rounded-xl border border-line bg-white px-5 py-3 text-xs font-extrabold text-muted transition hover:border-brand hover:text-brand">
                Batal
            </a>
        </div>
    </form>

@endsection
