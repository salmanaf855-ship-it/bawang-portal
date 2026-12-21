@extends('layouts.page')

@section('title', 'Edukasi Benih — Bawang Gemuk')
@section('label', 'PUSAT EDUKASI BENIH')

@section('heading')
Mengenal benih bawang merah lebih dekat.
@endsection

@section('description')
Pelajari berbagai jenis benih bawang merah, karakteristik umbi, cara memilih benih berkualitas, hingga persiapan sebelum penanaman.
@endsection

@section('page-content')

@php
    $seeds = [
    ['number' => '01', 'name' => 'Tajuk',        'tag' => 'BENIH TAJUK',        'description' => 'Kenali benih Tajuk, karakteristik umbi, label musim panen (Raya, Apitan, Labuhan), dan hal penting sebelum penanaman.', 'image' => 'tajuk.jpg',        'url' => route('education.variety.tajuk')],
    ['number' => '02', 'name' => 'Bima Brebes',  'tag' => 'BENIH BIMA BREBES',  'description' => 'Pelajari pengenalan benih Bima Brebes, varietas unggul lokal Brebes dengan umbi lonjong dan aroma tajam.',              'image' => 'bima-brebes.jpg',  'url' => route('education.variety.bima-brebes')],
    ['number' => '03', 'name' => 'Bauji',        'tag' => 'BENIH BAUJI',        'description' => 'Kenali benih Bauji, varietas lokal Nganjuk yang tangguh musim hujan dan memiliki beberapa tipe fisik.',                 'image' => 'bauji.jpg',        'url' => route('education.variety.bauji')],
    ['number' => '04', 'name' => 'Batu Ijo',     'tag' => 'BENIH BATU IJO',     'description' => 'Pelajari benih Batu Ijo, varietas berumbi besar yang cocok untuk dataran tinggi (1.000–1.500 mdpl).',                      'image' => 'batu-ijo.jpg',     'url' => route('education.variety.batu-ijo')],
    ['number' => '05', 'name' => 'Trisula',      'tag' => 'BENIH TRISULA',      'description' => 'Temukan informasi benih Trisula, varietas rakitan Balitsa yang tangguh musim hujan dan berdaya simpan panjang.',         'image' => 'trisula.jpg',      'url' => route('education.variety.trisula')],
    ['number' => '06', 'name' => 'Pancasona',    'tag' => 'BENIH PANCASONA',    'description' => 'Pelajari benih Pancasona, varietas rakitan Balitsa dengan potensi hasil tinggi dan adaptif lahan kering.',                'image' => 'pancasona.jpg',    'url' => route('education.variety.pancasona')],
    ['number' => '07', 'name' => 'Maja Cipanas', 'tag' => 'BENIH MAJA CIPANAS', 'description' => 'Kenali benih Maja Cipanas, varietas legendaris asal Cipanas yang adaptif di dataran rendah dan tinggi.',                  'image' => 'maja-cipanas.jpg', 'url' => route('education.variety.maja-cipanas')],
];

    $topics = [
        ['icon' => '🧅', 'category' => 'PENGENALAN BENIH', 'title' => 'Jenis Benih Bawang Merah', 'description' => 'Mengenal berbagai jenis benih bawang merah dan informasi dasar setiap jenisnya.'],
        ['icon' => '🔍', 'category' => 'PEMILIHAN BENIH', 'title' => 'Memilih Benih Berkualitas', 'description' => 'Memahami ciri fisik umbi yang sehat dan hal yang perlu diperhatikan saat memilih benih.'],
        ['icon' => '📦', 'category' => 'PENYIMPANAN', 'title' => 'Penyimpanan Benih', 'description' => 'Mengenal cara menjaga kondisi umbi sebelum digunakan untuk penanaman.'],
        ['icon' => '🌱', 'category' => 'PERSIAPAN TANAM', 'title' => 'Persiapan Benih', 'description' => 'Memahami proses pemeriksaan dan persiapan umbi sebelum masuk ke lahan.'],
        ['icon' => '📏', 'category' => 'KARAKTERISTIK', 'title' => 'Ukuran dan Bentuk Umbi', 'description' => 'Mengenali bentuk, ukuran, warna, dan kondisi fisik umbi bawang merah.'],
        ['icon' => '🚜', 'category' => 'BUDIDAYA', 'title' => 'Benih hingga Penanaman', 'description' => 'Mengenal hubungan pemilihan benih, persiapan lahan, dan proses penanaman.'],
    ];

    $articles = [
        ['number' => '01', 'category' => 'DASAR PENGETAHUAN', 'title' => 'Mengapa pemilihan benih penting?', 'description' => 'Mengenal peran benih sebagai salah satu faktor awal dalam budidaya bawang merah.'],
        ['number' => '02', 'category' => 'PEMILIHAN BENIH', 'title' => 'Ciri umbi yang layak dijadikan benih.', 'description' => 'Memahami pemeriksaan kondisi fisik umbi, kesehatan, kepadatan, dan tanda kerusakan.'],
        ['number' => '03', 'category' => 'PENYIMPANAN', 'title' => 'Cara memperhatikan penyimpanan benih.', 'description' => 'Mengenal hal-hal yang perlu diperhatikan selama benih disimpan sebelum penanaman.'],
        ['number' => '04', 'category' => 'PERSIAPAN TANAM', 'title' => 'Persiapan benih sebelum ditanam.', 'description' => 'Mempelajari pemeriksaan ulang, penyortiran, dan persiapan umbi sebelum dibawa ke lahan.'],
        ['number' => '05', 'category' => 'PERSIAPAN LAHAN', 'title' => 'Mengenal tahapan persiapan lahan.', 'description' => 'Mengenal rangkaian pekerjaan lahan sebelum penanaman.'],
        ['number' => '06', 'category' => 'PENANAMAN', 'title' => 'Hal yang diperhatikan saat penanaman.', 'description' => 'Mengenal beberapa hal dasar dalam penempatan benih dan penataan tanaman di lahan.'],
        ['number' => '07', 'category' => 'PERAWATAN TANAMAN', 'title' => 'Mengenal perawatan tanaman bawang merah.', 'description' => 'Memahami pentingnya pemantauan kondisi tanaman dan lahan selama masa pertumbuhan.'],
        ['number' => '08', 'category' => 'PANEN & PASCAPANEN', 'title' => 'Pengenalan panen dan penanganan hasil.', 'description' => 'Mengenal gambaran umum kegiatan panen dan penanganan hasil setelah dipanen.'],
    ];
@endphp


<div class="knowledge-page">

    {{-- HERO --}}
    <section class="feature">
        <div class="feature-circle"></div>

        <div class="feature-content">
            <div class="feature-label">BELAJAR BERSAMA BAWANG GEMUK</div>

            <h2 class="feature-title">
                Kenali benihnya, pahami budidayanya.
            </h2>

            <p class="feature-description">
                Setiap benih memiliki identitas dan karakteristik tersendiri.
                Temukan informasi seputar benih bawang merah untuk membantu
                mengenali pilihan sebelum memulai penanaman.
            </p>

            <a href="#daftar-benih" class="feature-button">
                Jelajahi Edukasi Benih <span>↗</span>
            </a>
        </div>

        <div class="feature-caption">BAWANG GEMUK / SEED KNOWLEDGE</div>
    </section>

    {{-- KATALOG BENIH --}}
    <section class="section" id="daftar-benih">
        <div class="section-kicker">KATALOG EDUKASI BENIH</div>

        <h2 class="section-heading">Mengenal jenis benih bawang merah.</h2>

        <p class="section-description">
            Pelajari jenis benih bawang merah yang menjadi bagian dari
            informasi dan produk Bawang Gemuk. Pilih benih untuk membaca
            informasi lebih lanjut.
        </p>

        <div class="catalog-tools">
            <div class="search-box">
                <span>⌕</span>
                <input type="search" id="seedSearch" class="search-input"
                    placeholder="Cari nama benih, misalnya Tajuk..."
                    aria-label="Cari benih bawang merah">
            </div>
        </div>

        <p class="catalog-result" id="seedResult" aria-live="polite">
            Menampilkan <strong>{{ count($seeds) }}</strong> varietas benih.
        </p>

        <div class="seed-grid" id="seedGrid">
            @foreach($seeds as $seed)
                <article class="seed-card" data-seed-card
                    data-seed-name="{{ strtolower($seed['name']) }}">

                    <div class="seed-image">
                        <img
                            src="{{ asset('Images/benih/'.$seed['image']) }}"
                            alt="Foto benih bawang merah {{ $seed['name'] }}"
                            loading="lazy"
                            onerror="this.onerror=null;this.src='{{ asset('Images/about/01-hasil-bawang.jpg') }}';">

                        <span class="seed-image-label">
                            BAWANG GEMUK / {{ $seed['number'] }}
                        </span>
                    </div>

                    <div class="seed-body">
                        <div class="seed-number">BENIH / {{ $seed['number'] }}</div>

                        <span class="seed-tag">{{ $seed['tag'] }}</span>

                        <h3 class="seed-title">{{ $seed['name'] }}</h3>

                        <p class="seed-description">{{ $seed['description'] }}</p>

                        <a href="{{ $seed['url'] }}" class="seed-link">
                            Pelajari benih <span>↗</span>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="empty-state" id="seedEmpty">
            <strong>Benih tidak ditemukan.</strong>
            <p>Coba gunakan kata pencarian yang berbeda.</p>
        </div>

        <div class="pagination" id="seedPagination"></div>
        <p class="pagination-info" id="seedPaginationInfo"></p>
    </section>

    {{-- TOPIK EDUKASI --}}
    <section class="section">
        <div class="section-kicker">JELAJAHI PENGETAHUAN</div>

        <h2 class="section-heading">Apa yang bisa dipelajari?</h2>

        <p class="section-description">
            Geser untuk menjelajahi berbagai topik pengetahuan seputar
            benih dan budidaya bawang merah.
        </p>

        <div class="topic-track">
            @foreach($topics as $topic)
                <article class="topic-card">
                    <div class="topic-icon">{{ $topic['icon'] }}</div>
                    <span class="topic-category">{{ $topic['category'] }}</span>
                    <h3 class="topic-title">{{ $topic['title'] }}</h3>
                    <p class="topic-description">{{ $topic['description'] }}</p>
                </article>
            @endforeach
        </div>
    </section>

    {{-- ARTIKEL --}}
    <section class="section">
        <div class="section-kicker">WAWASAN PERTANIAN</div>

        <h2 class="section-heading">Belajar dari dasar.</h2>

        <p class="section-description">
            Delapan materi pengenalan seputar benih dan budidaya bawang merah.
            Materi akan dikembangkan secara bertahap.
        </p>

        <div class="article-grid">
            @foreach($articles as $article)
                <article class="article-card">
                    <div class="article-top">
                        <span class="article-number">MATERI / {{ $article['number'] }}</span>
                        <span class="article-category">{{ $article['category'] }}</span>
                    </div>

                    <h3 class="article-title">{{ $article['title'] }}</h3>

                    <p class="article-description">{{ $article['description'] }}</p>

                    <div class="article-status">
                        <span class="status-dot"></span>
                        MATERI SEGERA HADIR
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    {{-- CATATAN --}}
    <section class="note">
        <div class="note-icon">i</div>
        <div>
            <div class="note-title">Tentang informasi benih</div>
            <p class="note-description">
                Setiap jenis benih dapat memiliki karakteristik yang berbeda.
                Informasi mengenai asal, bentuk, ukuran, umur panen, dan daya
                simpan perlu disesuaikan dengan sumber atau deskripsi
                masing-masing benih. Tidak semua karakteristik dapat disamaratakan.
            </p>
        </div>
    </section>

    {{-- CTA --}}
    <section class="cta">
        <div class="cta-label">BAWANG GEMUK</div>

        <h2 class="cta-title">Sedang mencari benih bawang merah?</h2>

        <p class="cta-description">
            Hubungi Bawang Gemuk untuk mendapatkan informasi mengenai jenis
            benih, ketersediaan, harga, dan kebutuhan pemesanan.
        </p>

        <a href="{{ route('contact') }}" class="cta-button">
            Hubungi Bawang Gemuk <span>↗</span>
        </a>
    </section>

</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('seedSearch');
    const grid = document.getElementById('seedGrid');
    const pagination = document.getElementById('seedPagination');
    const paginationInfo = document.getElementById('seedPaginationInfo');
    const resultInfo = document.getElementById('seedResult');
    const emptyState = document.getElementById('seedEmpty');

    if (!searchInput || !grid || !pagination) return;

    const cards = Array.from(grid.querySelectorAll('[data-seed-card]'));
    const pageSize = 6;

    let currentPage = 1;
    let filteredCards = [...cards];

    function filterSeeds() {
        const keyword = searchInput.value.trim().toLowerCase();

        filteredCards = cards.filter(function (card) {
            const name = card.dataset.seedName || '';
            return name.includes(keyword);
        });

        currentPage = 1;
        renderSeeds();
    }

    function createButton(label, page, disabled, active, ariaLabel) {
        const button = document.createElement('button');
        button.type = 'button';
        button.textContent = label;
        button.disabled = disabled;

        if (active) button.classList.add('is-active');
        if (ariaLabel) button.setAttribute('aria-label', ariaLabel);

        button.addEventListener('click', function () {
            currentPage = page;
            renderSeeds();

            document.getElementById('daftar-benih').scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        });

        return button;
    }

    function renderSeeds() {
        const total = filteredCards.length;
        const totalPages = Math.ceil(total / pageSize);
        const start = (currentPage - 1) * pageSize;
        const end = Math.min(start + pageSize, total);

        cards.forEach(function (card) {
            card.hidden = true;
        });

        filteredCards.forEach(function (card, index) {
            card.hidden = index < start || index >= end;
        });

        resultInfo.innerHTML = 'Menampilkan <strong>' + total +
            '</strong> varietas benih.';

        emptyState.style.display = total === 0 ? 'block' : 'none';
        grid.style.display = total === 0 ? 'none' : 'grid';

        pagination.innerHTML = '';
        paginationInfo.textContent = '';

        if (total === 0) return;

        if (totalPages > 1) {
            pagination.appendChild(
                createButton('← Sebelumnya', currentPage - 1,
                    currentPage === 1, false, 'Halaman sebelumnya')
            );

            for (let page = 1; page <= totalPages; page++) {
                pagination.appendChild(
                    createButton(String(page), page, false,
                        page === currentPage, 'Halaman ' + page)
                );
            }

            pagination.appendChild(
                createButton('Berikutnya →', currentPage + 1,
                    currentPage === totalPages, false, 'Halaman berikutnya')
            );
        }

        paginationInfo.textContent =
            'Menampilkan ' + (start + 1) + '–' + end +
            ' dari ' + total + ' varietas';
    }

    searchInput.addEventListener('input', filterSeeds);

    renderSeeds();
});
</script>
@endpush

@endsection
