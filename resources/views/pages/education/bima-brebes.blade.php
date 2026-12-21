@extends('layouts.page')

@section('title', 'Benih Bima Brebes — Bawang Gemuk')

@section('label', 'EDUKASI BENIH BAWANG MERAH')

@section('heading')
Mengenal lebih dekat benih Bima Brebes.
@endsection

@section('description')
Pelajari identitas, karakteristik, keunggulan, pemilihan, persiapan tanam, hingga penyimpanan benih bawang merah Bima Brebes berdasarkan referensi pertanian resmi.
@endsection

@section('page-content')

@php
    $seed = [
        'name'    => 'Bima Brebes',
        'image'   => 'bima-brebes.jpg',
        'asal'    => 'Brebes',
        'tahun'   => '1984',
        'tagline' => 'Kenali varietas Bima Brebes, mulai dari asal varietas, karakteristik umbi, umur panen, potensi hasil, hingga penanganan benih sebelum penanaman.',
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
        'Bima Brebes merupakan varietas bawang merah unggul nasional asal Kabupaten Brebes, Jawa Tengah, yang dilepas resmi berdasarkan Keputusan Menteri Pertanian Nomor 594/Kpts/TP.240/8/1984.',
        'Berdasarkan deskripsi varietas, Bima Brebes memiliki umbi berbentuk lonjong dengan cincin kecil pada leher cakram dan warna merah muda. Varietas ini dikenal luas karena adaptasinya dan aromanya yang tajam.',
        'Informasi pada halaman ini merujuk pada deskripsi varietas resmi dan publikasi lembaga pertanian. Kondisi pertumbuhan, produktivitas, dan hasil panen aktual tetap dapat berbeda bergantung pada lingkungan serta teknik budidaya.',
    ];

    $note = [
        'title' => 'Informasi pelepasan varietas',
        'body'  => 'Bima Brebes tercatat dalam Keputusan Menteri Pertanian Nomor 594/Kpts/TP.240/8/1984. Pendaftaran varietas tidak otomatis berarti setiap stok benih yang dijual telah memiliki sertifikasi benih.',
    ];

    $characteristics = [
        ['label' => 'Nama varietas', 'value' => 'Bima Brebes'],
        ['label' => 'Komoditas', 'value' => 'Bawang merah'],
        ['label' => 'Asal varietas', 'value' => 'Lokal Brebes, Jawa Tengah'],
        ['label' => 'Nomor SK pelepasan', 'value' => '594/Kpts/TP.240/8/1984'],
        ['label' => 'Bentuk umbi', 'value' => 'Lonjong bercincin kecil'],
        ['label' => 'Warna umbi', 'value' => 'Merah muda'],
        ['label' => 'Umur panen', 'value' => '55–60 hari'],
        ['label' => 'Jumlah umbi per rumpun', 'value' => '7–12 umbi'],
        ['label' => 'Daya simpan', 'value' => 'Sekitar 2–3 bulan'],
    ];

    $techTable = [
        ['Umur mulai berbunga', '± 50 hari'],
        ['Umur panen', '55–60 hari'],
        ['Tinggi tanaman', '25–44 cm'],
        ['Bentuk umbi', 'Lonjong bercincin kecil'],
        ['Warna umbi', 'Merah muda'],
        ['Jumlah umbi per rumpun', '7–12 umbi'],
        ['Produksi umbi kering', '9,9 ton/hektare'],
        ['Susut bobot (basah–kering)', '21,5%'],
        ['Masa dormansi', '± 2–2,5 bulan'],
        ['Ketahanan penyakit', 'Cukup tahan Botrytis allii'],
        ['Kepekaan penyakit', 'Peka Phytophthora porii'],
        ['Adaptasi lahan', 'Dataran rendah'],
    ];

    $karakterParas = [
        'Bima Brebes memiliki karakteristik umbi berbentuk lonjong dengan cincin kecil pada leher cakram dan warna merah muda. Daunnya berbentuk silindris berlubang dengan warna hijau.',
        'Deskripsi varietas juga menyebutkan bahwa Bima Brebes cukup tahan terhadap busuk umbi (Botrytis allii), tetapi peka terhadap busuk ujung daun (Phytophthora porii), terutama saat curah hujan tinggi dan kabut tebal.',
    ];

    $fakta = [
        ['🧅', 'Bentuk Umbi', 'Lonjong bercincin'],
        ['🎨', 'Warna Umbi', 'Merah muda'],
        ['🌿', 'Warna Daun', 'Hijau'],
        ['🌱', 'Jumlah Umbi', '7–12 per rumpun'],
    ];

    $adaptasi  = 'Deskripsi resmi menyebutkan Bima Brebes sesuai untuk dataran rendah. Pengalaman budidaya menunjukkan adaptasi luas pada berbagai jenis tanah, tetapi risiko penyakit daun meningkat saat curah hujan tinggi.';
    $kegunaan  = 'Bima Brebes dikenal memiliki aroma tajam dan tekstur renyah, sehingga banyak digunakan untuk kebutuhan bumbu masak maupun bahan baku bawang goreng.';

    $selectionSteps = [
        ['title' => 'Periksa kondisi umbi', 'description' => 'Pilih umbi yang sehat, padat, tidak busuk, tidak berjamur, dan tidak menunjukkan kerusakan fisik.'],
        ['title' => 'Perhatikan warna dan bentuk', 'description' => 'Deskripsi varietas Bima Brebes menyebutkan umbi berbentuk lonjong dengan cincin kecil pada leher cakram dan warna merah muda. Gunakan karakteristik ini sebagai salah satu bahan pengenalan, bukan satu-satunya penentu keaslian.'],
        ['title' => 'Perhatikan keseragaman ukuran', 'description' => 'Pilih benih dengan ukuran relatif seragam (idealnya 5–10 gram per umbi) agar lebih mudah dalam pengaturan kebutuhan dan pelaksanaan penanaman.'],
        ['title' => 'Pastikan asal dan identitas', 'description' => 'Tanyakan asal benih, identitas varietas, kondisi penyimpanan, serta dokumen atau label pendukung dari pemasok.'],
    ];

    $preparationSteps = [
        ['title' => 'Persiapkan lahan', 'description' => 'Bersihkan lahan dari gulma dan sisa tanaman. Olah tanah sesuai kebutuhan budidaya bawang merah dan kondisi lahan.'],
        ['title' => 'Lakukan penyortiran', 'description' => 'Pisahkan umbi yang sehat dari benih yang busuk, berjamur, rusak, atau memiliki kondisi fisik yang kurang baik.'],
        ['title' => 'Periksa kondisi benih', 'description' => 'Pastikan benih dalam kondisi baik sebelum ditanam. Jika masa simpan baru sekitar 2 bulan dan ujung umbi belum terlihat titik tumbuh, pemotongan ujung umbi (wiwil) sekitar 1/4 bagian dapat membantu tunas tumbuh serempak.'],
        ['title' => 'Rencanakan kebutuhan tanam', 'description' => 'Sesuaikan kebutuhan benih, jarak tanam, dan luas lahan dengan kondisi budidaya. Untuk musim kemarau dapat menggunakan jarak 15×15 cm atau 15×10 cm; pada musim hujan perlebar menjadi 20×15 cm agar sirkulasi udara lancar.'],
    ];

    $prepInfo = [
        'title' => 'Informasi ukuran benih dan jarak tanam',
        'body'  => 'Riset menunjukkan ukuran umbi sedang (5–10 gram) dengan jarak tanam rapat (15×10 cm) memberikan bobot umbi tertinggi. Pada musim hujan, jarak tanam dapat diperlebar menjadi 20×15 cm agar sirkulasi udara lebih baik dan risiko jamur daun berkurang.',
    ];

    $storageSteps = [
        'Simpan umbi di tempat yang bersih dan memiliki sirkulasi udara baik.',
        'Hindari kondisi penyimpanan yang terlalu lembap.',
        'Pisahkan umbi yang menunjukkan tanda pembusukan atau kerusakan.',
        'Lakukan pemeriksaan kondisi benih secara berkala.',
    ];

    $storageDesc = 'Masa dormansi Bima Brebes relatif singkat, sekitar 2–2,5 bulan. Setelah masa simpan tersebut, tunas biasanya sudah siap tumbuh kembali. Lama penyimpanan aktual tetap dipengaruhi kondisi umbi dan lingkungan penyimpanan.';

    $storageBoxes = [
        [
            'label' => 'Masa dormansi',
            'value' => '± 2–2,5 Bulan',
            'note'  => 'Setelah masa simpan tersebut, tunas siap tumbuh kembali. Angka ini berasal dari pengalaman budidaya dan riset.',
            'big'   => true,
        ],
        [
            'label' => 'Susut bobot',
            'value' => '21,5%',
            'note'  => 'Angka susut bobot dari kondisi basah ke kering dalam deskripsi varietas.',
            'big'   => false,
        ],
    ];

    $faqs = [
        ['question' => 'Apa itu bawang merah varietas Bima Brebes?', 'answer' => 'Bima Brebes merupakan varietas bawang merah unggul nasional asal Kabupaten Brebes, Jawa Tengah, yang dilepas resmi berdasarkan SK Menteri Pertanian Nomor 594/Kpts/TP.240/8/1984. Varietas ini dikenal luas karena adaptasinya dan aromanya yang tajam.'],
        ['question' => 'Bagaimana ciri fisik umbi Bima Brebes?', 'answer' => 'Berdasarkan deskripsi resmi varietas, umbi Bima Brebes berbentuk lonjong dengan cincin kecil pada leher cakram dan berwarna merah muda. Jumlah anakan sekitar 7–12 umbi per rumpun.'],
        ['question' => 'Berapa umur panen bawang merah Bima Brebes?', 'answer' => 'Deskripsi varietas mencatat umur panen sekitar 55–60 hari setelah tanam, dengan kriteria siap panen saat 50–60% pangkal daun telah melemas. Umur berbunga sekitar 50 hari setelah tanam.'],
        ['question' => 'Berapa potensi hasil varietas Bima Brebes?', 'answer' => 'Deskripsi resmi varietas mencantumkan produksi umbi kering rata-rata 9,9 ton per hektare. Penelitian di dataran tinggi menunjukkan potensi hingga sekitar 14,13 ton per hektare, tetapi angka ini sangat dipengaruhi kondisi lingkungan dan teknik budidaya.'],
        ['question' => 'Apakah Bima Brebes tahan terhadap penyakit?', 'answer' => 'Bima Brebes cukup tahan terhadap penyakit busuk umbi (Botrytis allii), tetapi peka terhadap busuk ujung daun atau embun bulu (Phytophthora porii), terutama saat curah hujan tinggi dan kabut tebal.'],
        ['question' => 'Berapa lama umbi Bima Brebes dapat disimpan?', 'answer' => 'Masa dormansi Bima Brebes relatif singkat, sekitar 2–2,5 bulan, sehingga setelah masa simpan tersebut tunas sudah siap tumbuh kembali. Angka ini berasal dari pengalaman budidaya dan riset, bukan deskripsi resmi varietas. Susut bobot dari kondisi basah ke kering sekitar 21,5%.'],
        ['question' => 'Apakah Bima Brebes cocok ditanam di musim hujan?', 'answer' => 'Bima Brebes dapat ditanam di musim hujan, tetapi perlu diperhatikan risiko penyakit busuk ujung daun saat curah hujan tinggi dan kabut tebal. Pengaturan jarak tanam yang lebih lebar (20×15 cm) dan drainase yang baik dapat membantu mengurangi risiko.'],
        ['question' => 'Berapa ukuran benih dan jarak tanam yang disarankan?', 'answer' => 'Riset menunjukkan ukuran umbi sedang (5–10 gram) dengan jarak tanam rapat (15×10 cm) memberikan bobot umbi tertinggi. Pada musim hujan, jarak tanam dapat diperlebar menjadi 20×15 cm untuk sirkulasi udara yang lebih baik.'],
        ['question' => 'Apakah benih Bima Brebes Bawang Gemuk sudah pasti bersertifikat?', 'answer' => 'Pendaftaran varietas Bima Brebes dalam SK Kementerian Pertanian tidak otomatis membuktikan bahwa setiap stok benih yang dijual telah bersertifikat. Untuk mengetahui status stok yang tersedia, tanyakan langsung kepada Bawang Gemuk mengenai asal benih dan dokumen atau label yang menyertainya.'],
        ['question' => 'Bagaimana mengetahui ketersediaan benih Bima Brebes?', 'answer' => 'Hubungi Bawang Gemuk secara langsung untuk menanyakan ketersediaan stok, ukuran umbi, kondisi benih, harga, dan informasi produk terbaru.'],
    ];

    $referensiIntro = 'Informasi varietas Bima Brebes dirujuk dari dokumen pelepasan varietas Kementerian Pertanian dan publikasi lembaga penelitian pertanian.';

    $refs = [
        ['kategori' => 'Referensi Utama', 'title' => 'SK Mentan No. 594/Kpts/TP.240/8/1984', 'description' => 'Dokumen resmi pelepasan varietas bawang merah Bima Brebes, mencakup asal, karakteristik, umur panen, potensi hasil, dan ketahanan.', 'url' => 'https://hortikultura.pertanian.go.id/', 'cta' => 'Baca dokumen resmi'],
        ['kategori' => 'Buku Panduan', 'title' => 'SOP Budidaya Bawang Merah', 'description' => 'Panduan umum persiapan benih, lahan, penanaman, pemeliharaan, panen, dan pascapanen bawang merah.', 'url' => 'https://hortikultura.pertanian.go.id/wp-content/uploads/2021/03/SOP-Budidaya-Bawang-Merah-Umbi.pdf', 'cta' => 'Baca dokumen PDF'],
        ['kategori' => 'Mutu Benih', 'title' => 'Sortasi untuk Menghasilkan Benih Bermutu', 'description' => 'Informasi dari BRMP Sayuran mengenai kegiatan sortasi dalam penanganan benih bawang merah.', 'url' => 'https://sayuran.brmp.pertanian.go.id/berita/sortasi-untuk-menghasilkan-benih-bawang-merah-bermutu', 'cta' => 'Baca publikasi'],
        ['kategori' => 'Publikasi Kementan', 'title' => 'Deskripsi Varietas Bima Brebes', 'description' => 'Publikasi karakteristik lengkap varietas Bima Brebes dari Kementerian Pertanian.', 'url' => 'https://www.pertanian.go.id/', 'cta' => 'Baca publikasi'],
    ];

    $otherSeeds = [
        ['name' => 'Tajuk', 'description' => 'Kenali benih Tajuk, karakteristik umbi, dan label musim panennya.', 'image' => 'Images/benih/tajuk.jpg', 'route' => 'education.variety.tajuk'],
        ['name' => 'Bauji', 'description' => 'Kenali karakteristik dan informasi benih Bauji.', 'image' => 'Images/benih/bauji.jpg', 'route' => 'education.variety.bauji'],
        ['name' => 'Batu Ijo', 'description' => 'Pelajari informasi dasar benih Batu Ijo.', 'image' => 'Images/benih/batu-ijo.jpg', 'route' => 'education.variety.batu-ijo'],
        ['name' => 'Trisula', 'description' => 'Temukan informasi pengenalan benih Trisula.', 'image' => 'Images/benih/trisula.jpg', 'route' => 'education.variety.trisula'],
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
