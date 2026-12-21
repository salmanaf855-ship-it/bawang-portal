{{-- 02 IDENTITAS --}}
<section id="identitas" class="scroll-mt-36">
    <div class="mb-7 max-w-2xl">
        <p class="mb-3 text-[10px] font-black uppercase tracking-[2.5px] text-[#cf5278]">
            02 / Identitas Benih
        </p>
        <h2 class="text-3xl font-black tracking-tight text-ink">
            Informasi dasar varietas {{ $seed['name'] }}.
        </h2>
        <p class="mt-3 text-sm leading-7 text-muted">
            Ringkasan identitas dan karakteristik teknis berdasarkan
            deskripsi resmi varietas bawang merah {{ $seed['name'] }}.
        </p>
    </div>

    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($characteristics as $item)
            <div class="group rounded-2xl border border-line bg-white p-5 transition duration-300 hover:-translate-y-1 hover:border-[#e8bdcc] hover:shadow-lg hover:shadow-[#d6537b]/5">
                <p class="text-[11px] font-semibold text-muted">{{ $item['label'] }}</p>
                <p class="mt-2 text-sm font-extrabold text-ink-soft">{{ $item['value'] }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-5 overflow-hidden rounded-2xl border border-line bg-white">
        <div class="border-b border-line bg-brand-tint px-5 py-4">
            <h3 class="text-sm font-extrabold text-ink-soft">
                Data teknis dalam deskripsi varietas
            </h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[520px] text-left text-xs">
                <tbody class="divide-y divide-[#f3e9ed]">
                    @foreach ($techTable as $item)
                        <tr>
                            <td class="w-1/2 px-5 py-4 font-semibold text-muted">{{ $item[0] }}</td>
                            <td class="px-5 py-4 font-extrabold text-ink-soft">{{ $item[1] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="border-t border-line bg-brand-tint px-5 py-4">
            <p class="text-[10px] leading-6 text-muted">
                Data merupakan deskripsi varietas resmi. Kebutuhan benih,
                populasi, dan hasil aktual perlu disesuaikan dengan sistem
                penanaman serta kondisi lahan.
            </p>
        </div>
    </div>
</section>
