{{-- 08 REFERENSI --}}
<section id="referensi" class="scroll-mt-36">
    <div class="rounded-[25px] border border-line bg-brand-tint p-7 sm:p-9">
        <p class="mb-3 text-[10px] font-black uppercase tracking-[2.5px] text-[#cf5278]">
            08 / Referensi Informasi
        </p>

        <h2 class="text-2xl font-black tracking-tight text-ink">
            Sumber informasi dan literatur pertanian.
        </h2>

        <p class="mt-3 max-w-2xl text-sm leading-7 text-muted">{{ $intro }}</p>

        <div class="mt-7 grid gap-4 sm:grid-cols-2">
            @foreach ($refs as $ref)
                <a href="{{ $ref['url'] }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="group rounded-2xl border border-[#f0e0e6] bg-white p-5 transition hover:-translate-y-1 hover:border-[#d6537b] hover:shadow-lg">
                    <span class="text-[10px] font-black uppercase tracking-wider text-[#cf5278]">{{ $ref['kategori'] }}</span>
                    <h3 class="mt-3 text-sm font-extrabold text-ink-soft">{{ $ref['title'] }}</h3>
                    <p class="mt-2 text-xs leading-6 text-muted">{{ $ref['description'] }}</p>
                    <div class="mt-4 flex items-center justify-between border-t border-line pt-4">
                        <span class="text-[10px] font-bold text-[#c34b70]">{{ $ref['cta'] }}</span>
                        <span class="text-[#c34b70] transition group-hover:translate-x-1">↗</span>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="mt-6 rounded-xl border border-[#f0dfc4] bg-[#fff9ed] p-4">
            <p class="text-xs leading-7 text-[#795d35]">
                <strong>Catatan:</strong> Data karakteristik {{ $seed['name'] }}
                pada halaman ini mengacu pada deskripsi varietas resmi
                Kementerian Pertanian. Potensi hasil dan daya simpan
                bukan jaminan hasil aktual. Status sertifikasi harus
                diperiksa berdasarkan label dan dokumen dari sumber
                benih yang bersangkutan.
            </p>
        </div>
    </div>
</section>
