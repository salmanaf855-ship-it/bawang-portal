{{-- 07 FAQ --}}
<section id="faq" class="scroll-mt-36">
    <div class="mb-7 max-w-2xl">
        <p class="mb-3 text-[10px] font-black uppercase tracking-[2.5px] text-[#cf5278]">
            07 / Pertanyaan Umum
        </p>
        <h2 class="text-3xl font-black tracking-tight text-ink">
            Pertanyaan seputar Benih {{ $seed['name'] }}.
        </h2>
        <p class="mt-3 text-sm leading-7 text-muted">
            {{ $faqIntro ?? 'Informasi yang sering ditanyakan mengenai karakteristik, budidaya, dan penyimpanan varietas ' . $seed['name'] . '.' }}
        </p>
    </div>

    <div class="space-y-3">
        @foreach ($faqs as $index => $faq)
            <details class="group rounded-2xl border border-line bg-white p-5 transition hover:border-[#e8bdcc]">
                <summary class="flex cursor-pointer list-none items-center justify-between gap-4">
                    <span class="flex items-center gap-3 text-sm font-extrabold text-ink-soft">
                        <span class="text-xs font-black text-[#cf5278]">{{ sprintf('%02d', $index + 1) }}</span>
                        {{ $faq['question'] }}
                    </span>
                    <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-brand-soft text-[#c34b70] transition group-open:rotate-45">+</span>
                </summary>
                <div class="mt-4 border-t border-line pt-4">
                    <p class="text-xs leading-7 text-muted">{{ $faq['answer'] }}</p>
                </div>
            </details>
        @endforeach
    </div>
</section>
