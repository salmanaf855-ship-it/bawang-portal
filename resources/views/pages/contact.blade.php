@extends('layouts.page')

@section('title', 'Kontak — Bawang Gemuk')
@section('label', 'HUBUNGI KAMI')

@section('heading')
Mari mulai percakapan bisnis.
@endsection

@section('description')
Punya pertanyaan mengenai produk, harga, benih, atau peluang kerja sama?
Kami siap menerima pertanyaan Anda.
@endsection

@section('page-content')

@php
    $whatsappNumber = preg_replace('/\D+/', '', (string) config('bawanggemuk.whatsapp_number'));
    $whatsappReady = preg_match('/^62[0-9]{8,13}$/', $whatsappNumber) === 1;
    $whatsappUrl = $whatsappReady ? (config('bawanggemuk.whatsapp_url') ?: 'https://wa.me/' . $whatsappNumber) : null;
    $whatsappText = (string) config('bawanggemuk.whatsapp_text', 'Halo Bawang Gemuk, saya mau tanya...');
    $whatsappChatUrl = $whatsappReady ? rtrim($whatsappUrl, '/') . '?text=' . rawurlencode($whatsappText) : null;
    $businessEmail = config('bawanggemuk.email');
    $businessPhone = config('bawanggemuk.phone');
    $businessAddress = config('bawanggemuk.business_address') ?: config('bawanggemuk.address');
    $googleMapsUrl = config('bawanggemuk.maps_url');
    $socialLinks = config('bawanggemuk.social', ['instagram' => null, 'facebook' => null, 'tiktok' => null]);

    $contactTopics = [
        ['number' => '01', 'icon' => '🧅', 'title' => 'Bawang merah konsumsi', 'description' => 'Informasi produk, kualitas, kebutuhan pembelian, dan penawaran bawang merah.', 'message' => 'Halo Bawang Gemuk, saya ingin bertanya mengenai bawang merah konsumsi.'],
        ['number' => '02', 'icon' => '🌱', 'title' => 'Benih bawang merah', 'description' => 'Informasi jenis benih, kebutuhan tanam, dan ketersediaan benih.', 'message' => 'Halo Bawang Gemuk, saya ingin bertanya mengenai benih bawang merah.'],
        ['number' => '03', 'icon' => '🤝', 'title' => 'Kemitraan petani', 'description' => 'Penawaran hasil panen, perkiraan jumlah, lokasi, dan peluang kerja sama.', 'message' => 'Halo Bawang Gemuk, saya ingin membicarakan peluang kemitraan petani.'],
        ['number' => '04', 'icon' => '🚚', 'title' => 'Distribusi dan perdagangan', 'description' => 'Kebutuhan pasokan, tujuan pengiriman, dan kerja sama perdagangan.', 'message' => 'Halo Bawang Gemuk, saya ingin bertanya mengenai distribusi dan kerja sama perdagangan.'],
    ];

    $faqs = [
        ['question' => 'Apa saja yang bisa ditanyakan melalui WhatsApp?', 'answer' => 'Anda dapat bertanya mengenai bawang merah konsumsi, benih, harga, kebutuhan pembelian, penawaran hasil panen, distribusi, dan peluang kerja sama.'],
        ['question' => 'Bagaimana cara menawarkan hasil panen?', 'answer' => 'Kirimkan informasi nama dan lokasi, jenis bawang, perkiraan jumlah panen, kondisi produk, serta perkiraan waktu panen. Penawaran dan ketentuan selanjutnya dapat dibicarakan bersama.'],
        ['question' => 'Apakah harga dan ketersediaan produk selalu sama?', 'answer' => 'Harga dan ketersediaan dapat berubah mengikuti kondisi produk dan pasar. Hubungi kami untuk mengonfirmasi informasi terbaru sebelum melakukan transaksi.'],
        ['question' => 'Apakah harus memiliki akun untuk menghubungi Bawang Gemuk?', 'answer' => 'Tidak. Anda dapat menghubungi Bawang Gemuk secara langsung melalui WhatsApp atau formulir di halaman ini tanpa perlu membuat akun di website.'],
        ['question' => 'Apakah Bawang Gemuk melayani pengiriman luar kota?', 'answer' => 'Bawang Gemuk memiliki kegiatan distribusi ke berbagai wilayah. Silakan sampaikan kota tujuan dan kebutuhan pasokan untuk mendapatkan informasi lebih lanjut.'],
    ];
@endphp

<div class="space-y-16 overflow-hidden text-ink sm:space-y-20">

    <section class="relative isolate overflow-hidden rounded-2xl border border-pink-100 bg-gradient-to-br from-[#fff8fa] via-[#fff0f4] to-white px-6 py-10 sm:px-10 sm:py-14 lg:px-14 lg:py-16">
        <div class="absolute -right-20 -top-24 -z-10 h-72 w-72 rounded-full border border-pink-200/60 sm:h-96 sm:w-96"></div>
        <div class="absolute -right-8 -top-12 -z-10 h-56 w-56 rounded-full border border-pink-200/40 sm:h-80 sm:w-80"></div>
        <div class="relative grid items-end gap-8 lg:grid-cols-[1fr_auto]">
            <div class="max-w-2xl">
                <div class="inline-flex items-center gap-2 rounded-full border border-pink-200 bg-white/80 px-3 py-2 text-[9px] font-extrabold tracking-[2px] text-[#a3264d]">
                    <span class="h-1.5 w-1.5 rounded-full bg-brand"></span>
                    LET'S CONNECT WITH US
                </div>
                <h2 class="mt-6 text-3xl font-extrabold leading-tight tracking-tight sm:text-4xl lg:text-5xl">
                    Terhubung dengan <span class="text-brand">Bawang Gemuk.</span>
                </h2>
                <p class="mt-5 max-w-xl text-sm leading-8 text-muted">
                    Dari kebutuhan bawang merah hingga peluang kemitraan, ceritakan apa yang Anda perlukan. Mari mulai komunikasi dengan jelas, terbuka, dan saling menguntungkan.
                </p>
            </div>
            <div class="flex flex-wrap gap-2 lg:max-w-52 lg:justify-end">
                @foreach(['Produk', 'Benih', 'Kemitraan', 'Distribusi'] as $tag)
                    <span class="rounded-full border border-pink-100 bg-white px-4 py-2 text-[10px] font-bold text-[#765e68] shadow-sm">{{ $tag }}</span>
                @endforeach
            </div>
        </div>
    </section>

    <section class="grid gap-5 lg:grid-cols-2">
        <div class="relative isolate flex min-h-[390px] flex-col overflow-hidden rounded-2xl bg-gradient-to-br from-[#34252d] to-[#251b21] p-7 text-white sm:p-9">
            <div class="absolute -right-20 -top-20 -z-10 h-64 w-64 rounded-full border border-white/10"></div>
            <div class="absolute -right-10 -top-10 -z-10 h-48 w-48 rounded-full border border-white/10"></div>
            <div class="flex items-center justify-between gap-3">
                <span class="text-[9px] font-extrabold tracking-[2px] text-pink-200">KONTAK LANGSUNG</span>
                <span class="rounded-full border border-white/15 bg-white/5 px-3 py-2 text-[9px] font-bold text-white/70">BAWANG GEMUK</span>
            </div>
            <div class="mt-9 flex h-14 w-14 items-center justify-center rounded-2xl border border-white/10 bg-white/10 text-2xl">💬</div>
            <h2 class="mt-6 max-w-md text-3xl font-extrabold leading-tight tracking-tight">Ada yang ingin Anda diskusikan?</h2>
            <p class="mt-4 max-w-md text-xs leading-7 text-white/65">Hubungi kami untuk membicarakan kebutuhan produk, informasi benih, penawaran hasil panen, atau peluang kerja sama perdagangan.</p>
            <div class="mt-auto pt-8">
                @if($whatsappReady)
                    <a href="{{ $whatsappChatUrl }}" target="_blank" rel="noopener noreferrer" style="color:#ffffff !important;" class="inline-flex min-h-12 items-center justify-center gap-3 rounded-lg bg-[#a3264d] px-6 py-3 text-xs font-extrabold !text-white shadow-lg shadow-black/10 transition hover:-translate-y-1 hover:bg-[#8a1f40]">
                        Mulai Chat WhatsApp <span>↗</span>
                    </a>
                @else
                    <span class="inline-flex min-h-12 items-center rounded-lg bg-white/10 px-5 py-3 text-xs font-bold text-white/60">WhatsApp Belum Dikonfigurasi</span>
                @endif
                <p class="mt-4 text-[10px] leading-6 text-white/40">Tidak perlu membuat akun. Sampaikan kebutuhan Anda secara langsung.</p>
            </div>
        </div>

        <div class="rounded-2xl border border-[#eee5e9] bg-white p-6 sm:p-9">
            <div class="text-[9px] font-extrabold tracking-[2px] text-brand">INFORMASI USAHA</div>
            <h2 class="mt-4 text-2xl font-extrabold tracking-tight sm:text-3xl">Kenali jalur komunikasi kami.</h2>
            <p class="mt-3 text-xs leading-7 text-muted">Gunakan informasi berikut untuk memulai komunikasi dengan tim Bawang Gemuk.</p>
            <div class="mt-6 divide-y divide-[#f0e9ec]">
                <div class="flex gap-4 py-5">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-soft text-lg">💬</div>
                    <div class="min-w-0">
                        <h3 class="text-xs font-extrabold">WhatsApp</h3>
                        <p class="mt-2 text-[11px] leading-6 text-muted">Untuk pertanyaan produk, harga, benih, transaksi, dan kerja sama.</p>
                        @if($whatsappReady)
                            <a href="{{ $whatsappChatUrl }}" target="_blank" rel="noopener noreferrer" class="mt-2 inline-block text-[10px] font-extrabold text-[#a3264d] hover:underline">Hubungi melalui WhatsApp ↗</a>
                        @else
                            <span class="mt-2 inline-block text-[10px] font-bold text-[#a3264d]">Nomor WhatsApp belum tersedia</span>
                        @endif
                    </div>
                </div>
                <div class="flex gap-4 py-5">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-soft text-lg">✉️</div>
                    <div class="min-w-0">
                        <h3 class="text-xs font-extrabold">Email</h3>
                        @if($businessEmail)
                            <a href="mailto:{{ $businessEmail }}" class="mt-2 inline-block break-all text-[11px] font-semibold leading-6 text-[#a3264d] hover:underline">{{ $businessEmail }}</a>
                        @else
                            <p class="mt-2 text-[11px] leading-6 text-muted">Email belum dikonfigurasi.</p>
                        @endif
                    </div>
                </div>
                <div class="flex gap-4 py-5">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-soft text-lg">☎️</div>
                    <div class="min-w-0">
                        <h3 class="text-xs font-extrabold">Telepon</h3>
                        @if($businessPhone)
                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $businessPhone) }}" class="mt-2 inline-block text-[11px] font-semibold leading-6 text-[#a3264d] hover:underline">{{ $businessPhone }}</a>
                        @else
                            <p class="mt-2 text-[11px] leading-6 text-muted">Nomor telepon belum dikonfigurasi.</p>
                        @endif
                    </div>
                </div>
                <div class="flex gap-4 py-5">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-soft text-lg">📍</div>
                    <div class="min-w-0">
                        <h3 class="text-xs font-extrabold">Lokasi usaha</h3>
                        <p class="mt-2 text-[11px] leading-6 text-muted">{{ $businessAddress ?: 'Informasi alamat dan titik lokasi dapat dikonfirmasi melalui WhatsApp.' }}</p>
                    </div>
                </div>
                <div class="flex gap-4 py-5">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-soft text-lg">🕒</div>
                    <div class="min-w-0">
                        <h3 class="text-xs font-extrabold">Jam layanan</h3>
                        <p class="mt-2 text-[11px] leading-6 text-muted">Silakan kirim pesan terlebih dahulu. Waktu respons mengikuti aktivitas operasional.</p>
                    </div>
                </div>
            </div>
            <div class="rounded-xl bg-brand-tint p-4 text-[10px] leading-6 text-[#8b707a]"><strong>Catatan:</strong> Pastikan harga, stok, kualitas, dan ketentuan transaksi telah dikonfirmasi sebelum pemesanan.</div>
        </div>
    </section>

    <section>
        <div class="text-[9px] font-extrabold tracking-[2px] text-brand">LAYANAN DAN KEBUTUHAN</div>
        <h2 class="mt-4 text-2xl font-extrabold tracking-tight sm:text-3xl">Apa yang ingin Anda bicarakan?</h2>
        <p class="mt-3 max-w-2xl text-xs leading-7 text-muted">Pilih topik yang paling sesuai. Pesan WhatsApp akan disiapkan berdasarkan kebutuhan Anda.</p>
        <div class="mt-7 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach($contactTopics as $topic)
                <article class="group flex min-h-[235px] flex-col rounded-xl border border-[#eee5e9] bg-white p-5 transition duration-300 hover:-translate-y-1.5 hover:border-pink-200 hover:shadow-xl hover:shadow-pink-900/5">
                    <div class="flex items-center justify-between">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-soft text-xl transition group-hover:bg-[#fce2eb]">{{ $topic['icon'] }}</div>
                        <span class="text-[10px] font-extrabold tracking-widest text-[#cba6b2]">{{ $topic['number'] }}</span>
                    </div>
                    <h3 class="mt-5 text-sm font-extrabold leading-6">{{ $topic['title'] }}</h3>
                    <p class="mt-2 flex-1 text-[10px] leading-6 text-muted">{{ $topic['description'] }}</p>
                    @if($whatsappReady)
                        <a href="{{ $whatsappUrl }}?text={{ urlencode($topic['message']) }}" target="_blank" rel="noopener noreferrer" class="mt-4 inline-flex items-center gap-2 text-[10px] font-extrabold text-[#a3264d] transition group-hover:gap-3">Tanyakan topik ini <span>↗</span></a>
                    @else
                        <span class="mt-4 text-[10px] font-bold text-[#a3264d]">WhatsApp belum tersedia</span>
                    @endif
                </article>
            @endforeach
        </div>
    </section>

    <section class="grid gap-8 rounded-2xl border border-[#f0e5e9] bg-[#fcf8f9] p-6 sm:p-9 lg:grid-cols-[.8fr_1.2fr] lg:p-11">
        <div>
            <div class="text-[9px] font-extrabold tracking-[2px] text-brand">KIRIM PERTANYAAN</div>
            <h2 class="mt-4 text-3xl font-extrabold leading-tight tracking-tight">Ceritakan kebutuhan Anda.</h2>
            <p class="mt-4 text-xs leading-8 text-muted">Isi informasi singkat berikut. Setelah menekan tombol, pesan akan dikirim ke admin Bawang Gemuk dan tercatat di sistem. Anda juga dapat menghubungi lewat WhatsApp untuk respons lebih cepat.</p>
            <div class="mt-7 rounded-xl border border-pink-100 bg-white p-4">
                <div class="flex items-center gap-3">
                    <span class="text-xl">🔒</span>
                    <p class="text-[10px] leading-6 text-muted">Data yang Anda isi hanya digunakan untuk keperluan komunikasi bisnis dan tidak dibagikan ke pihak ketiga.</p>
                </div>
            </div>
        </div>
        <div class="rounded-xl border border-[#eee5e9] bg-white p-5 sm:p-7">
            @if (session('success'))
                <div class="mb-5 rounded-xl border border-[#dcebdd] bg-[#f5faf5] px-4 py-3 text-xs font-bold text-[#526f57]">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-[#f0dfc4] bg-[#fff9ed] px-4 py-3 text-xs text-[#795d35]">
                    <p class="font-bold">Ada kesalahan:</p>
                    <ul class="mt-1 list-disc pl-4">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form action="{{ route('contact.submit') }}" method="POST" class="space-y-5">
                @csrf
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="contactName" class="mb-2 block text-[10px] font-extrabold text-ink-soft">Nama lengkap *</label>
                        <input id="contactName" name="name" type="text" maxlength="100" value="{{ old('name') }}" placeholder="Masukkan nama Anda" required class="min-h-11 w-full rounded-lg border border-[#eee3e8] bg-white px-3 text-xs outline-none transition placeholder:text-[#b6a7ad] focus:border-[#d98da7] focus:ring-2 focus:ring-pink-100">
                    </div>
                    <div>
                        <label for="contactPhone" class="mb-2 block text-[10px] font-extrabold text-ink-soft">Nomor WhatsApp *</label>
                        <input id="contactPhone" name="phone" type="tel" maxlength="20" value="{{ old('phone') }}" placeholder="Contoh: 081234567890" required class="min-h-11 w-full rounded-lg border border-[#eee3e8] bg-white px-3 text-xs outline-none transition placeholder:text-[#b6a7ad] focus:border-[#d98da7] focus:ring-2 focus:ring-pink-100">
                    </div>
                </div>
                <div>
                    <label for="contactSubject" class="mb-2 block text-[10px] font-extrabold text-ink-soft">Topik pertanyaan *</label>
                    <select id="contactSubject" name="subject" required class="min-h-11 w-full rounded-lg border border-[#eee3e8] bg-white px-3 text-xs outline-none transition focus:border-[#d98da7] focus:ring-2 focus:ring-pink-100">
                        <option value="">Pilih kebutuhan Anda</option>
                        <option value="Bawang merah konsumsi" @selected(old('subject') === 'Bawang merah konsumsi')>Bawang merah konsumsi</option>
                        <option value="Benih bawang merah" @selected(old('subject') === 'Benih bawang merah')>Benih bawang merah</option>
                        <option value="Kemitraan petani" @selected(old('subject') === 'Kemitraan petani')>Kemitraan petani</option>
                        <option value="Distribusi dan perdagangan" @selected(old('subject') === 'Distribusi dan perdagangan')>Distribusi dan perdagangan</option>
                        <option value="Informasi harga" @selected(old('subject') === 'Informasi harga')>Informasi harga</option>
                        <option value="Lainnya" @selected(old('subject') === 'Lainnya')>Lainnya</option>
                    </select>
                </div>
                <div>
                    <label for="contactMessage" class="mb-2 block text-[10px] font-extrabold text-ink-soft">Pesan Anda *</label>
                    <textarea id="contactMessage" name="message" maxlength="1500" required placeholder="Ceritakan kebutuhan atau pertanyaan Anda..." class="min-h-32 w-full resize-y rounded-lg border border-[#eee3e8] bg-white px-3 py-3 text-xs leading-6 outline-none transition placeholder:text-[#b6a7ad] focus:border-[#d98da7] focus:ring-2 focus:ring-pink-100">{{ old('message') }}</textarea>
                </div>
                <div class="flex flex-col gap-3 sm:flex-row">
                    <button type="submit" style="color:#ffffff !important;" class="inline-flex min-h-12 flex-1 items-center justify-center gap-3 rounded-lg bg-[#a3264d] px-6 py-3 text-xs font-extrabold !text-white shadow-lg shadow-black/10 transition hover:-translate-y-1 hover:bg-[#8a1f40]">
                        Kirim Pesan <span>↗</span>
                    </button>
                    @if($whatsappReady)
                        <a href="{{ $whatsappChatUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-12 items-center justify-center gap-2 rounded-lg border border-line bg-white px-6 py-3 text-xs font-extrabold text-muted transition hover:border-brand hover:text-brand">Via WhatsApp</a>
                    @endif
                </div>
                <p class="text-[9px] leading-6 text-[#9a8c92]">Pesan akan disimpan di sistem admin Bawang Gemuk. Kami akan menghubungi Anda melalui nomor WhatsApp yang tertera.</p>
            </form>
        </div>
    </section>

    <section class="grid gap-7 rounded-2xl bg-[#faf6f7] p-6 sm:p-9 lg:grid-cols-[.8fr_1.2fr] lg:items-center">
        <div>
            <div class="text-[9px] font-extrabold tracking-[2px] text-brand">AGAR LEBIH MUDAH</div>
            <h2 class="mt-4 text-2xl font-extrabold leading-tight tracking-tight sm:text-3xl">Siapkan informasi sebelum menghubungi kami.</h2>
            <p class="mt-4 text-xs leading-8 text-muted">Informasi awal yang jelas membantu kami memahami kebutuhan Anda dan menindaklanjuti percakapan dengan lebih efektif.</p>
        </div>
        <div class="grid gap-3 sm:grid-cols-2">
            @php
                $preparations = [
                    ['01', 'Kebutuhan produk', 'Jenis produk dan jumlah yang dibutuhkan.'],
                    ['02', 'Lokasi tujuan', 'Kota atau wilayah tujuan pengiriman.'],
                    ['03', 'Informasi hasil panen', 'Jenis, perkiraan jumlah, kualitas, dan waktu panen.'],
                    ['04', 'Rencana kerja sama', 'Ceritakan bentuk kerja sama yang ingin dibahas.'],
                ];
            @endphp
            @foreach($preparations as $item)
                <div class="flex gap-3 rounded-xl border border-white bg-white p-4">
                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-brand-soft text-[10px] font-extrabold text-[#a3264d]">{{ $item[0] }}</div>
                    <div>
                        <h3 class="text-[10px] font-extrabold">{{ $item[1] }}</h3>
                        <p class="mt-2 text-[9px] leading-6 text-muted">{{ $item[2] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    @if($businessAddress || $googleMapsUrl)
        <section>
            <div class="text-[9px] font-extrabold tracking-[2px] text-brand">TEMUKAN KAMI</div>
            <h2 class="mt-4 text-2xl font-extrabold sm:text-3xl">Lokasi Bawang Gemuk.</h2>
            <p class="mt-3 text-xs leading-7 text-muted">Informasi lokasi usaha untuk membantu Anda mengenal dan menemukan Bawang Gemuk.</p>
            <div class="mt-6 flex flex-col justify-between gap-5 rounded-xl border border-[#eee5e9] bg-white p-6 sm:flex-row sm:items-center">
                <div>
                    <h3 class="text-xs font-extrabold">📍 Alamat usaha</h3>
                    <p class="mt-3 text-xs leading-7 text-muted">{{ $businessAddress ?: 'Silakan hubungi kami untuk informasi lokasi.' }}</p>
                </div>
                @if($googleMapsUrl && filter_var($googleMapsUrl, FILTER_VALIDATE_URL))
                    <a href="{{ $googleMapsUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-11 shrink-0 items-center justify-center gap-2 rounded-lg border border-pink-200 px-5 py-3 text-[10px] font-extrabold text-[#a3264d] transition hover:bg-brand-soft">Buka Google Maps ↗</a>
                @endif
            </div>
        </section>
    @endif

    <section>
        <div class="mx-auto max-w-2xl text-center">
            <div class="text-[9px] font-extrabold tracking-[2px] text-brand">PERTANYAAN UMUM</div>
            <h2 class="mt-4 text-2xl font-extrabold tracking-tight sm:text-3xl">Sebelum memulai percakapan.</h2>
            <p class="mt-3 text-xs leading-7 text-muted">Temukan jawaban dari beberapa pertanyaan yang sering berkaitan dengan layanan Bawang Gemuk.</p>
        </div>
        <div id="contactFaq" class="mx-auto mt-8 max-w-3xl overflow-hidden rounded-xl border border-[#eee5e9] bg-white">
            @foreach($faqs as $index => $faq)
                <div class="faq-item border-b border-[#eee5e9] last:border-b-0">
                    <button type="button" class="faq-question flex w-full items-center justify-between gap-4 px-5 py-5 text-left transition hover:bg-[#fffafb]" aria-expanded="{{ $index === 0 ? 'true' : 'false' }}">
                        <span class="text-xs font-extrabold leading-6 text-ink">{{ $faq['question'] }}</span>
                        <span class="faq-icon flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-brand-soft text-lg font-medium leading-none text-[#a3264d] transition">{{ $index === 0 ? '−' : '+' }}</span>
                    </button>
                    <div class="faq-answer {{ $index === 0 ? '' : 'hidden' }} px-5 pb-5 pr-12 text-[11px] leading-7 text-muted">{{ $faq['answer'] }}</div>
                </div>
            @endforeach
        </div>
    </section>

    @if($socialLinks['instagram'] || $socialLinks['facebook'] || $socialLinks['tiktok'])
        <section class="text-center">
            <div class="text-[9px] font-extrabold tracking-[2px] text-brand">IKUTI PERJALANAN KAMI</div>
            <h2 class="mt-4 text-2xl font-extrabold tracking-tight sm:text-3xl">Temukan Bawang Gemuk di media sosial.</h2>
            <p class="mx-auto mt-3 max-w-xl text-xs leading-7 text-muted">Ikuti informasi dan aktivitas Bawang Gemuk melalui kanal media sosial resmi kami.</p>
            <div class="mt-6 flex flex-wrap justify-center gap-3">
                @foreach($socialLinks as $platform => $url)
                    @if($url && filter_var($url, FILTER_VALIDATE_URL))
                        <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="rounded-lg border border-[#eee5e9] bg-white px-5 py-3 text-[10px] font-extrabold text-[#705b65] transition hover:-translate-y-1 hover:border-pink-200 hover:text-[#a3264d]">{{ ucfirst($platform) }} ↗</a>
                    @endif
                @endforeach
            </div>
        </section>
    @endif

    <section class="relative isolate overflow-hidden rounded-2xl bg-gradient-to-r from-[#a3264d] to-[#79233e] px-6 py-12 text-center text-white sm:px-10 sm:py-16">
        <div class="absolute -left-20 -top-32 -z-10 h-64 w-64 rounded-full border border-white/10"></div>
        <div class="absolute -bottom-32 -right-20 -z-10 h-64 w-64 rounded-full border border-white/10"></div>
        <div class="text-[9px] font-extrabold tracking-[3px] text-pink-200">BAWANG GEMUK</div>
        <h2 class="mx-auto mt-5 max-w-2xl text-2xl font-extrabold leading-tight tracking-tight sm:text-4xl">Setiap kerja sama dimulai dari percakapan.</h2>
        <p class="mx-auto mt-4 max-w-xl text-xs leading-7 text-white/75">Sampaikan kebutuhan dan rencana Anda. Kami terbuka untuk menjajaki komunikasi dan peluang kerja sama bersama Bawang Gemuk.</p>
        @if($whatsappReady)
            <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" style="color:#92243b !important; background:#ffffff !important;" class="mt-7 inline-flex min-h-12 items-center justify-center gap-3 rounded-lg bg-white px-6 py-3 text-xs font-extrabold !text-[#92243b] shadow-lg shadow-black/10 transition hover:-translate-y-1 hover:!bg-pink-50 hover:shadow-xl">
                Hubungi Bawang Gemuk <span>↗</span>
            </a>
        @else
            <span class="mt-7 inline-flex min-h-12 items-center rounded-lg bg-white/15 px-6 py-3 text-xs font-bold text-white/70">WhatsApp Belum Dikonfigurasi</span>
        @endif
    </section>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const faq = document.getElementById('contactFaq');
    if (faq) {
        const items = Array.from(faq.querySelectorAll('.faq-item'));
        items.forEach(function (item) {
            const button = item.querySelector('.faq-question');
            const answer = item.querySelector('.faq-answer');
            const icon = item.querySelector('.faq-icon');
            button.addEventListener('click', function () {
                const shouldOpen = answer.classList.contains('hidden');
                items.forEach(function (otherItem) {
                    otherItem.querySelector('.faq-answer').classList.add('hidden');
                    otherItem.querySelector('.faq-question').setAttribute('aria-expanded', 'false');
                    otherItem.querySelector('.faq-icon').textContent = '+';
                });
                if (shouldOpen) {
                    answer.classList.remove('hidden');
                    button.setAttribute('aria-expanded', 'true');
                    icon.textContent = '−';
                }
            });
        });
    }
});
</script>
@endpush
