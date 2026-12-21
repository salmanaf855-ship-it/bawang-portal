@extends('layouts.page')

@section('title', 'Benih Maja Cipanas — Bawang Gemuk')

@section('label', 'EDUKASI BENIH BAWANG MERAH')

@section('heading')
Mengenal lebih dekat benih Maja Cipanas.
@endsection

@section('description')
Pelajari identitas, karakteristik, keunggulan, pemilihan, persiapan tanam, hingga penyimpanan benih bawang merah Maja Cipanas berdasarkan referensi pertanian resmi.
@endsection

@section('page-content')

@php
    $seed = [
        'name'    => 'Maja Cipanas',
        'image'   => 'maja-cipanas.jpg',
        'asal'    => 'Cipanas',
        'tahun'   => '1984',
        'tagline' => 'Kenali varietas Maja Cipanas, mulai dari asal varietas, karakteristik umbi, umur panen, potensi hasil, hingga penanganan benih sebelum penanaman.',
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
        'Maja Cipanas merupakan varietas bawang merah unggul nasional asal lokal Cipanas, Jawa Barat, yang dilepas resmi melalui Keputusan Menteri Pertanian Nomor 597/Kpts/TP.290/8/1984.',
        'Berdasarkan deskripsi varietas, Maja Cipanas memiliki umbi berbentuk bulat dengan warna merah tua. Varietas ini dirilis pada tahun yang sama dengan Bima Brebes dan dikenal adaptif di dataran rendah maupun dataran tinggi.',
        'Informasi pada halaman ini merujuk pada deskripsi varietas resmi dan publikasi lembaga pertanian. Kondisi pertumbuhan, produktivitas, dan hasil panen aktual tetap dapat berbeda bergantung pada lingkungan serta teknik budidaya.',
    ];

    $note = [
        'title' => 'Informasi pelepasan varietas',
        'body'  => 'Maja Cipanas tercatat dalam Keputusan Menteri Pertanian Nomor 597/Kpts/TP.290/8/1984. Pendaftaran varietas tidak otomatis berarti setiap stok benih yang dijual telah memiliki sertifikasi benih.',
    ];

    $characteristics = [
        ['label' => 'Nama varietas', 'value' => 'Maja Cipanas'],
        ['label' => 'Komoditas', 'value' => 'Bawang merah'],
        ['label' => 'Asal varietas', 'value' => 'Lokal Cipanas, Jawa Barat'],
        ['label' => 'Nomor SK pelepasan', 'value' => '597/Kpts/TP.290/8/1984'],
        ['label' => 'Bentuk umbi', 'value' => 'Bulat'],
        ['label' => 'Warna umbi', 'value' => 'Merah tua'],
        ['label' => 'Umur panen', 'value' => '60 hari'],
        ['label' => 'Jumlah umbi per rumpun', 'value' => '6–12 umbi'],
        ['label' => 'Potensi hasil', 'value' => '10,9 ton/ha'],
        ['label' => 'Susut bobot', 'value' => '24,9%'],
        ['label' => 'Adaptasi lahan', 'value' => 'Dataran rendah & tinggi'],
        ['label' => 'Ketahanan penyakit', 'value' => 'Cukup tahan Botrytis allii'],
    ];

    $techTable = [
        ['Umur mulai berbunga', '± 50 hari'],
        ['Umur panen', '60 hari'],
        ['Tinggi tanaman', '24,3–43,7 cm (rata-rata 34,1 cm)'],
        ['Bentuk umbi', 'Bulat'],
        ['Warna umbi', 'Merah tua'],
        ['Jumlah umbi per rumpun', '6–12 umbi'],
        ['Jumlah daun per rumpun', '16–49 helai'],
        ['Warna daun', 'Hijau agak tua'],
        ['Banyak bunga per tangkai', '100–130 (rata-rata 128)'],
        ['Banyak buah per tangkai', '60–100 (rata-rata 81)'],
        ['Tangkai bunga per rumpun', '2–7'],
        ['Potensi hasil', '10,9 ton/hektare'],
        ['Susut bobot (basah–kering)', '24,9%'],
        ['Ketahanan penyakit', 'Cukup tahan Botrytis allii'],
        ['Kepekaan penyakit', 'Peka Phytophthora porii'],
        ['Adaptasi lahan', 'Dataran rendah & tinggi'],
    ];

    $karakterParas = [
        'Maja Cipanas memiliki karakteristik umbi berbentuk bulat dengan warna merah tua. Daunnya berbentuk silindris berlubang dengan warna hijau agak tua.',
        'Varietas ini cukup tahan terhadap busuk umbi (Botrytis allii), tetapi peka terhadap busuk ujung daun (Phytophthora porii), terutama saat curah hujan tinggi atau kondisi berkabut tebal.',
    ];

    $fakta = [
        ['🧅', 'Bentuk Umbi', 'Bulat'],
        ['🎨', 'Warna Umbi', 'Merah tua'],
        ['🌿', 'Warna Daun', 'Hijau agak tua'],
        ['🌱', 'Jumlah Umbi', '6–12 per rumpun'],
    ];

    $adaptasi  = 'Deskripsi resmi menyebutkan Maja Cipanas baik untuk dataran rendah dan dataran tinggi. Di dataran tinggi, umur panen bisa lebih panjang dibanding di dataran rendah.';
    $kegunaan  = 'Maja Cipanas memiliki warna umbi merah tua dan bentuk bulat, sehingga banyak digunakan untuk kebutuhan konsumsi segar maupun olahan.';

    $selectionSteps = [
        ['title' => 'Periksa kondisi umbi', 'description' => 'Pilih umbi yang sehat, padat, tidak busuk, tidak berjamur, dan tidak menunjukkan kerusakan fisik.'],
        ['title' => 'Perhatikan warna dan bentuk', 'description' => 'Deskripsi varietas Maja Cipanas menyebutkan umbi berbentuk bulat dengan warna merah tua. Gunakan karakteristik ini sebagai salah satu bahan pengenalan, bukan satu-satunya penentu keaslian.'],
        ['title' => 'Perhatikan keseragaman ukuran', 'description' => 'Pilih benih dengan ukuran relatif seragam agar lebih mudah dalam pengaturan kebutuhan dan pelaksanaan penanaman.'],
        ['title' => 'Pastikan asal dan identitas', 'description' => 'Tanyakan asal benih, identitas varietas, kondisi penyimpanan, serta dokumen atau label pendukung dari pemasok.'],
    ];

    $preparationSteps = [
        ['title' => 'Persiapkan lahan', 'description' => 'Bersihkan lahan dari gulma dan sisa tanaman. Olah tanah sesuai kebutuhan budidaya bawang merah dan kondisi lahan.'],
        ['title' => 'Lakukan penyortiran', 'description' => 'Pisahkan umbi yang sehat dari benih yang busuk, berjamur, rusak, atau memiliki kondisi fisik yang kurang baik.'],
        ['title' => 'Periksa kondisi benih', 'description' => 'Pastikan benih dalam kondisi baik sebelum ditanam. Penanganan khusus sebelum tanam perlu disesuaikan dengan kondisi umbi dan pedoman budidaya.'],
        ['title' => 'Rencanakan kebutuhan tanam', 'description' => 'Sesuaikan kebutuhan benih, jarak tanam, dan luas lahan dengan kondisi budidaya. Angka dalam deskripsi varietas merupakan informasi acuan, bukan ketentuan mutlak untuk semua lokasi.'],
    ];

    $prepInfo = [
        'title' => 'Informasi ukuran benih dan jarak tanam',
        'body'  => 'Deskripsi resmi Maja Cipanas mencantumkan produksi umbi kering rata-rata 10,9 ton per hektare. Kebutuhan benih, populasi, dan jarak tanam perlu disesuaikan dengan ukuran umbi dan sistem budidaya yang digunakan.',
    ];

    $storageSteps = [
        'Simpan umbi di tempat yang bersih dan memiliki sirkulasi udara baik.',
        'Hindari kondisi penyimpanan yang terlalu lembap.',
        'Pisahkan umbi yang menunjukkan tanda pembusukan atau kerusakan.',
        'Lakukan pemeriksaan kondisi benih secara berkala.',
    ];

    $storageDesc = 'Deskripsi resmi tidak mencantumkan angka daya simpan spesifik. Pengalaman budidaya menunjukkan masa dormansi sekitar 45–60 hari (1,5–2 bulan) setelah panen sudah mulai pecah dormansi. Lama penyimpanan aktual tetap dipengaruhi kondisi umbi dan lingkungan penyimpanan.';

    $storageBoxes = [
        [
            'label' => 'Masa dormansi',
            'value' => '± 1,5–2 Bulan',
            'note'  => 'Berdasarkan pengalaman budidaya, bukan deskripsi resmi varietas.',
            'big'   => true,
        ],
        [
            'label' => 'Susut bobot',
            'value' => '24,9%',
            'note'  => 'Angka susut bobot dari kondisi basah ke kering dalam deskripsi varietas.',
            'big'   => false,
        ],
    ];

    $faqs = [
        ['question' => 'Apa itu bawang merah varietas Maja Cipanas?', 'answer' => 'Maja Cipanas merupakan varietas bawang merah unggul nasional asal lokal Cipanas, Jawa Barat, yang dilepas resmi melalui SK Menteri Pertanian Nomor 597/Kpts/TP.290/8/1984. Varietas ini dirilis pada tahun yang sama dengan Bima Brebes dan dikenal adaptif di dataran rendah maupun dataran tinggi.'],
        ['question' => 'Bagaimana ciri fisik umbi Maja Cipanas?', 'answer' => 'Berdasarkan deskripsi resmi varietas, umbi Maja Cipanas berbentuk bulat dengan warna merah tua. Jumlah anakan sekitar 6–12 umbi per rumpun.'],
        ['question' => 'Berapa umur panen bawang merah Maja Cipanas?', 'answer' => 'Deskripsi varietas mencatat umur panen sekitar 60 hari setelah tanam di dataran rendah, dengan kriteria 60% batang melemas. Umur mulai berbunga sekitar 50 hari setelah tanam.'],
        ['question' => 'Berapa potensi hasil varietas Maja Cipanas?', 'answer' => 'Deskripsi resmi varietas mencantumkan produksi umbi kering rata-rata 10,9 ton per hektare. Angka ini merupakan data deskripsi varietas, bukan jaminan hasil panen pada setiap lahan.'],
        ['question' => 'Apakah Maja Cipanas tahan terhadap penyakit?', 'answer' => 'Maja Cipanas cukup tahan terhadap busuk umbi (Botrytis allii), tetapi peka terhadap busuk ujung daun atau embun bulu (Phytophthora porri), terutama saat curah hujan tinggi atau kondisi berkabut tebal.'],
        ['question' => 'Apakah Maja Cipanas cocok ditanam di dataran tinggi?', 'answer' => 'Ya. Deskripsi resmi menyebutkan Maja Cipanas baik untuk dataran rendah dan dataran tinggi. Di dataran tinggi, umur panen bisa lebih panjang dibanding di dataran rendah.'],
        ['question' => 'Berapa lama umbi Maja Cipanas dapat disimpan?', 'answer' => 'Deskripsi resmi tidak mencantumkan angka daya simpan spesifik. Pengalaman budidaya menunjukkan masa dormansi sekitar 45–60 hari (1,5–2 bulan) setelah panen sudah mulai pecah dormansi. Susut bobot dari kondisi basah ke kering sekitar 24,9%.'],
        ['question' => 'Bagaimana perbandingan Maja Cipanas dengan Bima Brebes?', 'answer' => 'Keduanya dilepas bersamaan pada Agustus 1984. Maja Cipanas berbentuk bulat dengan warna merah tua, sedangkan Bima Brebes berbentuk lonjong bercincin dengan warna merah muda. Potensi rata-rata Maja Cipanas sedikit lebih tinggi (10,9 ton/ha) dibanding Bima Brebes (9,9 ton/ha), tetapi susut bobotnya juga sedikit lebih besar (24,9% vs 21,5%).'],
        ['question' => 'Apakah benih Maja Cipanas Bawang Gemuk sudah pasti bersertifikat?', 'answer' => 'Pendaftaran varietas Maja Cipanas dalam SK Kementerian Pertanian tidak otomatis membuktikan bahwa setiap stok benih yang dijual telah bersertifikat. Untuk mengetahui status stok yang tersedia, tanyakan langsung kepada Bawang Gemuk mengenai asal benih dan dokumen atau label yang menyertainya.'],
        ['question' => 'Bagaimana mengetahui ketersediaan benih Maja Cipanas?', 'answer' => 'Hubungi Bawang Gemuk secara langsung untuk menanyakan ketersediaan stok, ukuran umbi, kondisi benih, harga, dan informasi produk terbaru.'],
    ];

    $referensiIntro = 'Informasi varietas Maja Cipanas dirujuk dari dokumen pelepasan varietas Kementerian Pertanian dan publikasi lembaga penelitian pertanian.';

    $refs = [
        ['kategori' => 'Referensi Utama', 'title' => 'SK Mentan No. 597/Kpts/TP.290/8/1984', 'description' => 'Dokumen resmi pelepasan varietas bawang merah Maja Cipanas, mencakup asal, karakteristik, umur panen, potensi hasil, dan ketahanan.', 'url' => 'https://hortikultura.pertanian.go.id/', 'cta' => 'Baca dokumen resmi'],
        ['kategori' => 'Buku Panduan', 'title' => 'SOP Budidaya Bawang Merah', 'description' => 'Panduan umum persiapan benih, lahan, penanaman, pemeliharaan, panen, dan pascapanen bawang merah.', 'url' => 'https://hortikultura.pertanian.go.id/wp-content/uploads/2021/03/SOP-Budidaya-Bawang-Merah-Umbi.pdf', 'cta' => 'Baca dokumen PDF'],
        ['kategori' => 'Mutu Benih', 'title' => 'Sortasi untuk Menghasilkan Benih Bermutu', 'description' => 'Informasi dari BRMP Sayuran mengenai kegiatan sortasi dalam penanganan benih bawang merah.', 'url' => 'https://sayuran.brmp.pertanian.go.id/berita/sortasi-untuk-menghasilkan-benih-bawang-merah-bermutu', 'cta' => 'Baca publikasi'],
        ['kategori' => 'Publikasi Kementan', 'title' => 'Deskripsi Varietas Maja Cipanas', 'description' => 'Publikasi karakteristik lengkap varietas Maja Cipanas dari Kementerian Pertanian.', 'url' => 'https://www.pertanian.go.id/', 'cta' => 'Baca publikasi'],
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
