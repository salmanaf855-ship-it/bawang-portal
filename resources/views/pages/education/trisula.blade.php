@extends('layouts.page')

@section('title', 'Benih Trisula — Bawang Gemuk')

@section('label', 'EDUKASI BENIH BAWANG MERAH')

@section('heading')
Mengenal lebih dekat benih Trisula.
@endsection

@section('description')
Pelajari identitas, karakteristik, keunggulan, pemilihan, persiapan tanam, hingga penyimpanan benih bawang merah Trisula berdasarkan referensi pertanian resmi.
@endsection

@section('page-content')

@php
    $seed = [
        'name'    => 'Trisula',
        'image'   => 'trisula.jpg',
        'asal'    => 'Balitsa Lembang',
        'tahun'   => '2011',
        'tagline' => 'Kenali varietas Trisula, mulai dari asal varietas, karakteristik umbi, umur panen, potensi hasil, hingga penanganan benih sebelum penanaman.',
    ];

    $nav = [
        ['#pengenalan', 'Pengenalan'],
        ['#identitas', 'Identitas'],
        ['#karakteristik', 'Karakteristik'],
        ['#pemilihan', 'Pemilihan'],
        ['#persiapan', 'Persiapan'],
        ['#penyimpanan', 'Penyimpanan'],
        ['#faq', 'FAQ'],
        ['#referensi', 'Referensi'],
    ];

    $intro = [
        'Trisula merupakan varietas bawang merah unggul nasional rakitan Balai Penelitian Tanaman Sayuran (Balitsa) Lembang yang dilepas resmi melalui Keputusan Menteri Pertanian Nomor 4580/Kpts/SR.120/11/2011. Varietas ini merupakan hasil persilangan klon B 2558 × B 4127.',
        'Berdasarkan deskripsi varietas, Trisula memiliki umbi berbentuk bulat dengan ujung meruncing dan warna merah tua keunguan. Varietas ini dikenal tangguh di musim hujan karena daunnya yang tebal dan liat.',
        'Informasi pada halaman ini merujuk pada deskripsi varietas resmi dan publikasi lembaga pertanian. Kondisi pertumbuhan, produktivitas, dan hasil panen aktual tetap dapat berbeda bergantung pada lingkungan serta teknik budidaya.',
    ];

    $note = [
        'title' => 'Informasi pelepasan varietas',
        'body'  => 'Trisula tercatat dalam Keputusan Menteri Pertanian Nomor 4580/Kpts/SR.120/11/2011. Pendaftaran varietas tidak otomatis berarti setiap stok benih yang dijual telah memiliki sertifikasi benih.',
    ];

    $characteristics = [
        ['label' => 'Nama varietas', 'value' => 'Trisula'],
        ['label' => 'Komoditas', 'value' => 'Bawang merah'],
        ['label' => 'Asal varietas', 'value' => 'Balitsa Lembang'],
        ['label' => 'Silsilah', 'value' => 'B 2558 × B 4127'],
        ['label' => 'Nomor SK pelepasan', 'value' => '4580/Kpts/SR.120/11/2011'],
        ['label' => 'Bentuk umbi', 'value' => 'Bulat, ujung meruncing'],
        ['label' => 'Warna umbi', 'value' => 'Merah tua keunguan'],
        ['label' => 'Umur panen', 'value' => '50–55 hari'],
        ['label' => 'Jumlah umbi per rumpun', 'value' => '5–8 umbi'],
        ['label' => 'Daya simpan', 'value' => '5 bulan'],
        ['label' => 'Potensi hasil', 'value' => '6,50–23,21 ton/ha'],
        ['label' => 'Adaptasi lahan', 'value' => 'Dataran rendah 6–85 mdpl'],
    ];

    $techTable = [
        ['Umur mulai berbunga', '24–35 hari'],
        ['Umur panen', '50–55 hari'],
        ['Tinggi tanaman', '39,92 cm'],
        ['Bentuk umbi', 'Bulat, ujung meruncing'],
        ['Warna umbi', 'Merah tua keunguan'],
        ['Jumlah umbi per rumpun', '5–8 umbi'],
        ['Bobot umbi per rumpun', '39,0–93,3 gram'],
        ['Potensi hasil', '6,50–23,21 ton/hektare'],
        ['Susut bobot (basah–kering)', '39,04%'],
        ['Daya simpan', '5 bulan'],
        ['Populasi tanaman', '320.000–330.000 tanaman/ha'],
        ['Kebutuhan benih', '600–1.300 kg/ha'],
    ];

    $karakterParas = [
        'Trisula memiliki karakteristik umbi berbentuk bulat dengan ujung meruncing dan warna merah tua keunguan. Daunnya tebal, liat, dan berwarna hijau tua.',
        'Varietas ini dikenal tangguh di musim hujan karena daunnya yang tebal dan liat membantu mengurangi risiko serangan bercak ungu serta tidak mudah rebah saat terpaan hujan.',
    ];

    $fakta = [
        ['🧅', 'Bentuk Umbi', 'Bulat, ujung meruncing'],
        ['🎨', 'Warna Umbi', 'Merah tua keunguan'],
        ['🌿', 'Warna Daun', 'Hijau tua'],
        ['🌱', 'Jumlah Umbi', '5–8 per rumpun'],
    ];

    $adaptasi  = 'Deskripsi resmi menyebutkan Trisula beradaptasi baik di dataran rendah (ketinggian 6–85 mdpl). Di dataran tinggi, umur panen bisa molor dan hasil bisa kurang optimal.';
    $kegunaan  = 'Trisula memiliki aroma pedas yang kuat dan warna merah tua pekat, sehingga banyak digunakan untuk kebutuhan bumbu segar maupun bahan baku bawang goreng.';

    $selectionSteps = [
        ['title' => 'Periksa kondisi umbi', 'description' => 'Pilih umbi yang sehat, padat, tidak busuk, tidak berjamur, dan tidak menunjukkan kerusakan fisik.'],
        ['title' => 'Perhatikan warna dan bentuk', 'description' => 'Deskripsi varietas Trisula menyebutkan umbi berbentuk bulat dengan ujung meruncing dan warna merah tua keunguan. Gunakan karakteristik ini sebagai salah satu bahan pengenalan, bukan satu-satunya penentu keaslian.'],
        ['title' => 'Perhatikan keseragaman ukuran', 'description' => 'Pilih benih dengan ukuran relatif seragam agar lebih mudah dalam pengaturan kebutuhan dan pelaksanaan penanaman.'],
        ['title' => 'Pastikan asal dan identitas', 'description' => 'Tanyakan asal benih, identitas varietas, kondisi penyimpanan, serta dokumen atau label pendukung dari pemasok.'],
    ];

    $preparationSteps = [
        ['title' => 'Persiapkan lahan', 'description' => 'Bersihkan lahan dari gulma dan sisa tanaman. Olah tanah sesuai kebutuhan budidaya bawang merah dan kondisi lahan.'],
        ['title' => 'Lakukan penyortiran', 'description' => 'Pisahkan umbi yang sehat dari benih yang busuk, berjamur, rusak, atau memiliki kondisi fisik yang kurang baik.'],
        ['title' => 'Periksa kondisi benih', 'description' => 'Pastikan benih dalam kondisi baik sebelum ditanam. Penanganan khusus sebelum tanam perlu disesuaikan dengan kondisi umbi dan pedoman budidaya.'],
        ['title' => 'Rencanakan kebutuhan tanam', 'description' => 'Sesuaikan kebutuhan benih, jarak tanam, dan luas lahan dengan kondisi budidaya. Kebutuhan benih Trisula sekitar 600–1.300 kg/ha untuk populasi 320.000–330.000 tanaman/ha.'],
    ];

    $prepInfo = [
        'title' => 'Informasi ukuran benih dan jarak tanam',
        'body'  => 'Kebutuhan benih Trisula sekitar 600–1.300 kg per hektare untuk populasi 320.000–330.000 tanaman per hektare. Ukuran umbi bibit yang relatif ramping dan padat membuat kebutuhan benih lebih hemat dibanding varietas berumbi besar.',
    ];

    $storageSteps = [
        'Simpan umbi di tempat yang bersih dan memiliki sirkulasi udara baik.',
        'Hindari kondisi penyimpanan yang terlalu lembap.',
        'Pisahkan umbi yang menunjukkan tanda pembusukan atau kerusakan.',
        'Lakukan pemeriksaan kondisi benih secara berkala.',
    ];

    $storageDesc = 'Deskripsi resmi varietas Trisula mencatat daya simpan hingga 5 bulan pada suhu kamar setelah panen. Lama penyimpanan aktual tetap dipengaruhi kondisi umbi, tingkat kekeringan, dan lingkungan penyimpanan.';

    $storageBoxes = [
        [
            'label' => 'Data daya simpan varietas',
            'value' => '5 Bulan',
            'note'  => 'Berdasarkan deskripsi resmi varietas Trisula.',
            'big'   => true,
        ],
        [
            'label' => 'Susut bobot',
            'value' => '39,04%',
            'note'  => 'Angka susut bobot dari kondisi basah ke kering dalam deskripsi varietas.',
            'big'   => false,
        ],
    ];

    $faqs = [
        ['question' => 'Apa itu bawang merah varietas Trisula?', 'answer' => 'Trisula merupakan varietas bawang merah unggul nasional rakitan Balai Penelitian Tanaman Sayuran (Balitsa) Lembang yang dilepas resmi melalui SK Menteri Pertanian Nomor 4580/Kpts/SR.120/11/2011. Varietas ini merupakan hasil persilangan klon B 2558 × B 4127.'],
        ['question' => 'Bagaimana ciri fisik umbi Trisula?', 'answer' => 'Berdasarkan deskripsi resmi varietas, umbi Trisula berbentuk bulat dengan ujung meruncing dan warna merah tua keunguan. Jumlah umbi sekitar 5–8 per rumpun dengan bobot umbi per rumpun 39,0–93,3 gram.'],
        ['question' => 'Berapa umur panen bawang merah Trisula?', 'answer' => 'Deskripsi varietas mencatat umur panen sekitar 50–55 hari setelah tanam. Umur mulai berbunga sekitar 24–35 hari setelah tanam. Kondisi lingkungan dan teknik budidaya dapat memengaruhi waktu panen aktual.'],
        ['question' => 'Berapa potensi hasil varietas Trisula?', 'answer' => 'Deskripsi resmi varietas mencantumkan potensi hasil sekitar 6,50–23,21 ton per hektare umbi kering. Rentang yang lebar menunjukkan hasil sangat dipengaruhi kondisi lahan, musim, dan teknik budidaya. Angka ini merupakan data deskripsi varietas, bukan jaminan hasil panen pada setiap lahan.'],
        ['question' => 'Apakah Trisula tahan terhadap penyakit?', 'answer' => 'Trisula tidak memiliki ketahanan khusus terhadap penyakit. Namun, daunnya yang tebal dan liat membantu mengurangi risiko serangan bercak ungu (Alternaria porri) dan tidak mudah rebah saat musim hujan. Pengelolaan OPT yang baik tetap diperlukan.'],
        ['question' => 'Berapa lama umbi Trisula dapat disimpan?', 'answer' => 'Deskripsi varietas mencatat daya simpan hingga 5 bulan pada suhu kamar setelah panen. Susut bobot dari kondisi basah ke kering sekitar 39,04%. Lama penyimpanan aktual tetap dipengaruhi kondisi umbi dan lingkungan penyimpanan.'],
        ['question' => 'Apakah Trisula bisa diperbanyak lewat biji (TSS)?', 'answer' => 'Ya. Trisula mudah berbunga (24–35 HST) dan terdaftar sebagai varietas TSS dengan SK yang sama. Petani dapat memperbanyak sendiri lewat biji untuk menekan biaya pengadaan bibit umbi. Namun, produksi TSS butuh keahlian khusus dan biasanya dilakukan di dataran tinggi.'],
        ['question' => 'Apakah Trisula cocok ditanam di musim hujan?', 'answer' => 'Trisula dikenal tangguh di musim hujan karena daunnya yang tebal dan liat. Namun, hasil di musim hujan bisa lebih rendah dibanding kondisi optimal. Pengelolaan lahan dan drainase yang baik tetap diperlukan.'],
        ['question' => 'Berapa ukuran benih dan jarak tanam yang disarankan?', 'answer' => 'Kebutuhan benih Trisula sekitar 600–1.300 kg/ha untuk populasi 320.000–330.000 tanaman/ha. Ukuran umbi bibit yang relatif ramping dan padat membuat kebutuhan benih lebih hemat dibanding varietas berumbi besar.'],
        ['question' => 'Apakah benih Trisula Bawang Gemuk sudah pasti bersertifikat?', 'answer' => 'Pendaftaran varietas Trisula dalam SK Kementerian Pertanian tidak otomatis membuktikan bahwa setiap stok benih yang dijual telah bersertifikat. Untuk mengetahui status stok yang tersedia, tanyakan langsung kepada Bawang Gemuk mengenai asal benih dan dokumen atau label yang menyertainya.'],
        ['question' => 'Bagaimana mengetahui ketersediaan benih Trisula?', 'answer' => 'Hubungi Bawang Gemuk secara langsung untuk menanyakan ketersediaan stok, ukuran umbi, kondisi benih, harga, dan informasi produk terbaru.'],
    ];

    $referensiIntro = 'Informasi varietas Trisula dirujuk dari dokumen pelepasan varietas Kementerian Pertanian dan publikasi lembaga penelitian pertanian.';

    $refs = [
        ['kategori' => 'Referensi Utama', 'title' => 'SK Mentan No. 4580/Kpts/SR.120/11/2011', 'description' => 'Dokumen resmi pelepasan varietas bawang merah Trisula, mencakup asal, karakteristik, umur panen, potensi hasil, dan daya simpan.', 'url' => 'https://hortikultura.pertanian.go.id/', 'cta' => 'Baca dokumen resmi'],
        ['kategori' => 'Buku Panduan', 'title' => 'SOP Budidaya Bawang Merah', 'description' => 'Panduan umum persiapan benih, lahan, penanaman, pemeliharaan, panen, dan pascapanen bawang merah.', 'url' => 'https://hortikultura.pertanian.go.id/wp-content/uploads/2021/03/SOP-Budidaya-Bawang-Merah-Umbi.pdf', 'cta' => 'Baca dokumen PDF'],
        ['kategori' => 'Mutu Benih', 'title' => 'Sortasi untuk Menghasilkan Benih Bermutu', 'description' => 'Informasi dari BRMP Sayuran mengenai kegiatan sortasi dalam penanganan benih bawang merah.', 'url' => 'https://sayuran.brmp.pertanian.go.id/berita/sortasi-untuk-menghasilkan-benih-bawang-merah-bermutu', 'cta' => 'Baca publikasi'],
        ['kategori' => 'Publikasi Kementan', 'title' => 'Deskripsi Varietas Trisula', 'description' => 'Publikasi karakteristik lengkap varietas Trisula dari Kementerian Pertanian.', 'url' => 'https://www.pertanian.go.id/', 'cta' => 'Baca publikasi'],
    ];

    $otherSeeds = [
        ['name' => 'Tajuk', 'description' => 'Kenali benih Tajuk, karakteristik umbi, dan label musim panennya.', 'image' => 'Images/benih/tajuk.jpg', 'route' => 'education.variety.tajuk'],
        ['name' => 'Bauji', 'description' => 'Kenali karakteristik dan informasi benih Bauji.', 'image' => 'Images/benih/bauji.jpg', 'route' => 'education.variety.bauji'],
        ['name' => 'Bima Brebes', 'description' => 'Kenali informasi benih bawang merah Bima Brebes.', 'image' => 'Images/benih/bima-brebes.jpg', 'route' => 'education.variety.bima-brebes'],
        ['name' => 'Batu Ijo', 'description' => 'Pelajari informasi dasar benih Batu Ijo.', 'image' => 'Images/benih/batu-ijo.jpg', 'route' => 'education.variety.batu-ijo'],
    ];
@endphp

<div class="space-y-16 overflow-hidden text-ink">

    @include('pages.education._partials.hero', ['seed' => $seed])
    @include('pages.education._partials.nav', ['nav' => $nav])
    @include('pages.education._partials.pengenalan', ['seed' => $seed, 'intro' => $intro, 'note' => $note])
    @include('pages.education._partials.identitas', ['seed' => $seed, 'characteristics' => $characteristics, 'techTable' => $techTable])
    @include('pages.education._partials.karakteristik', ['seed' => $seed, 'karakterParas' => $karakterParas, 'fakta' => $fakta, 'adaptasi' => $adaptasi, 'kegunaan' => $kegunaan])
    @include('pages.education._partials.pemilihan', ['seed' => $seed, 'steps' => $selectionSteps])
    @include('pages.education._partials.persiapan', ['seed' => $seed, 'steps' => $preparationSteps, 'infoBox' => $prepInfo])
    @include('pages.education._partials.penyimpanan', ['seed' => $seed, 'desc' => $storageDesc, 'steps' => $storageSteps, 'boxes' => $storageBoxes])
    @include('pages.education._partials.faq', ['seed' => $seed, 'faqs' => $faqs])
    @include('pages.education._partials.referensi', ['seed' => $seed, 'refs' => $refs, 'intro' => $referensiIntro])
    @include('pages.education._partials.benih-lainnya', ['items' => $otherSeeds])
    @include('pages.education._partials.catatan-bg', ['seed' => $seed])
    @include('pages.education._partials.cta', ['seed' => $seed])
    @include('pages.education._partials.navigasi-bawah')

</div>

@endsection
