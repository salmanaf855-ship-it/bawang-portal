@extends('layouts.page')

@section('title', 'Benih Batu Ijo — Bawang Gemuk')

@section('label', 'EDUKASI BENIH BAWANG MERAH')

@section('heading')
Mengenal lebih dekat benih Batu Ijo.
@endsection

@section('description')
Pelajari identitas, karakteristik, keunggulan, pemilihan, persiapan tanam, hingga penyimpanan benih bawang merah Batu Ijo berdasarkan referensi pertanian resmi.
@endsection

@section('page-content')

@php
    $seed = [
        'name'    => 'Batu Ijo',
        'image'   => 'batu-ijo.jpg',
        'asal'    => 'Kota Batu',
        'tahun'   => '2004',
        'tagline' => 'Kenali varietas Batu Ijo, mulai dari asal varietas, karakteristik umbi, umur panen, potensi hasil, hingga penanganan benih sebelum penanaman.',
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
        'Batu Ijo merupakan varietas bawang merah unggul nasional asal Kota Batu, Malang, Jawa Timur, yang dilepas resmi berdasarkan Keputusan Menteri Pertanian Nomor 368/Kpts/LB.240/6/2004. Di pasaran, varietas ini juga dikenal dengan nama lokal Bali Ijo atau Bali Karet.',
        'Berdasarkan deskripsi varietas, Batu Ijo memiliki umbi berbentuk bulat dengan warna merah kecoklatan. Varietas ini dikenal memiliki umbi berukuran besar dan beradaptasi baik di dataran tinggi.',
        'Informasi pada halaman ini merujuk pada deskripsi varietas resmi dan publikasi lembaga pertanian. Kondisi pertumbuhan, produktivitas, dan hasil panen aktual tetap dapat berbeda bergantung pada lingkungan serta teknik budidaya.',
    ];

    $note = [
        'title' => 'Informasi pelepasan varietas',
        'body'  => 'Batu Ijo tercatat dalam Keputusan Menteri Pertanian Nomor 368/Kpts/LB.240/6/2004. Pendaftaran varietas tidak otomatis berarti setiap stok benih yang dijual telah memiliki sertifikasi benih.',
    ];

    $characteristics = [
        ['label' => 'Nama varietas', 'value' => 'Batu Ijo'],
        ['label' => 'Nama lokal', 'value' => 'Bali Ijo / Bali Karet'],
        ['label' => 'Komoditas', 'value' => 'Bawang merah'],
        ['label' => 'Asal varietas', 'value' => 'Seleksi lokal Kota Batu, Malang'],
        ['label' => 'Nomor SK pelepasan', 'value' => '368/Kpts/LB.240/6/2004'],
        ['label' => 'Bentuk umbi', 'value' => 'Bulat'],
        ['label' => 'Warna umbi', 'value' => 'Merah kecoklatan'],
        ['label' => 'Umur panen', 'value' => '60–65 hari'],
        ['label' => 'Jumlah umbi per rumpun', 'value' => '4–6 umbi'],
        ['label' => 'Daya simpan', 'value' => '3–5 bulan'],
        ['label' => 'Berat per umbi', 'value' => '12–20 gram'],
        ['label' => 'Adaptasi lahan', 'value' => 'Dataran tinggi 1.000–1.500 mdpl'],
    ];

    $techTable = [
        ['Umur mulai berbunga', '± 45–50 hari'],
        ['Umur panen', '60–65 hari'],
        ['Tinggi tanaman', '45–60 cm'],
        ['Bentuk umbi', 'Bulat'],
        ['Warna umbi', 'Merah kecoklatan'],
        ['Berat per umbi', '12–20 gram'],
        ['Jumlah umbi per rumpun', '4–6 umbi'],
        ['Potensi hasil', '16 ton/hektare'],
        ['Daya simpan', '3–5 bulan'],
        ['Masa dormansi', '± 1,5–2 bulan'],
        ['Ketahanan penyakit', 'Toleran Fusarium & Alternaria'],
        ['Adaptasi lahan', 'Dataran tinggi 1.000–1.500 mdpl'],
    ];

    $karakterParas = [
        'Batu Ijo memiliki karakteristik umbi berbentuk bulat dengan warna merah kecoklatan. Ukuran umbinya relatif besar, dengan berat 12–20 gram per umbi.',
        'Deskripsi varietas juga menyebutkan bahwa Batu Ijo toleran terhadap Fusarium dan Alternaria. Namun, risiko serangan tetap dapat meningkat jika drainase kurang baik atau kelembapan terlalu tinggi.',
    ];

    $fakta = [
        ['🧅', 'Bentuk Umbi', 'Bulat'],
        ['🎨', 'Warna Umbi', 'Merah kecoklatan'],
        ['📏', 'Berat Umbi', '12–20 gram'],
        ['🌱', 'Jumlah Umbi', '4–6 per rumpun'],
    ];

    $adaptasi  = 'Batu Ijo lebih sesuai untuk dataran tinggi (sekitar 1.000–1.500 mdpl). Di dataran rendah, umur panen dapat lebih panjang dan hasil bisa kurang optimal. Kesesuaian lahan perlu dipertimbangkan sebelum menanam.';
    $kegunaan  = 'Batu Ijo memiliki aroma yang tidak menyengat. Pemanfaatan hasil tetap dapat disesuaikan dengan kebutuhan konsumsi, pengolahan, dan pasar.';

    $selectionSteps = [
        ['title' => 'Periksa kondisi umbi', 'description' => 'Pilih umbi yang sehat, padat, tidak busuk, tidak berjamur, dan tidak menunjukkan kerusakan fisik.'],
        ['title' => 'Perhatikan warna dan bentuk', 'description' => 'Deskripsi varietas Batu Ijo menyebutkan umbi berbentuk bulat dengan warna merah kecoklatan. Gunakan karakteristik ini sebagai salah satu bahan pengenalan, bukan satu-satunya penentu keaslian.'],
        ['title' => 'Perhatikan ukuran umbi', 'description' => 'Pilih benih dengan ukuran relatif seragam. Untuk Batu Ijo, ukuran umbi sedang (10–15 gram) umumnya menjadi pilihan agar kebutuhan benih dan hasil panen lebih seimbang.'],
        ['title' => 'Pastikan asal dan identitas', 'description' => 'Tanyakan asal benih, identitas varietas, kondisi penyimpanan, serta dokumen atau label pendukung dari pemasok.'],
    ];

    $preparationSteps = [
        ['title' => 'Persiapkan lahan', 'description' => 'Bersihkan lahan dari gulma dan sisa tanaman. Olah tanah sesuai kebutuhan budidaya bawang merah dan kondisi lahan.'],
        ['title' => 'Lakukan penyortiran', 'description' => 'Pisahkan umbi yang sehat dari benih yang busuk, berjamur, rusak, atau memiliki kondisi fisik yang kurang baik.'],
        ['title' => 'Periksa kondisi benih', 'description' => 'Pastikan benih dalam kondisi baik sebelum ditanam. Masa dormansi Batu Ijo relatif singkat (sekitar 1,5–2 bulan), sehingga pada umur simpan tersebut tunas biasanya sudah siap tumbuh.'],
        ['title' => 'Rencanakan kebutuhan tanam', 'description' => 'Karena ukuran umbi Batu Ijo besar, kebutuhan benih per hektare berkisar 1,5–2 ton. Jarak tanam yang disarankan 20×15 cm atau 20×20 cm agar diameter daun dan umbi yang besar tidak saling menutupi.'],
    ];

    $prepInfo = [
        'title' => 'Informasi ukuran benih dan jarak tanam',
        'body'  => 'Karena ukuran umbi Batu Ijo besar, kebutuhan benih per hektare berkisar 1,5–2 ton. Jarak tanam yang disarankan 20×15 cm atau 20×20 cm agar diameter daun dan umbi yang besar tidak saling menutupi.',
    ];

    $storageSteps = [
        'Simpan umbi di tempat yang bersih dan memiliki sirkulasi udara baik.',
        'Hindari kondisi penyimpanan yang terlalu lembap.',
        'Pisahkan umbi yang menunjukkan tanda pembusukan atau kerusakan.',
        'Lakukan pemeriksaan kondisi benih secara berkala.',
    ];

    $storageDesc = 'Deskripsi resmi varietas Batu Ijo mencatat daya simpan sekitar 3–5 bulan. Masa dormansi relatif singkat, sekitar 1,5–2 bulan, sehingga setelah masa tersebut tunas biasanya sudah siap tumbuh kembali. Lama penyimpanan aktual tetap dipengaruhi kondisi umbi dan lingkungan penyimpanan.';

    $storageBoxes = [
        [
            'label' => 'Data daya simpan varietas',
            'value' => '3–5 Bulan',
            'note'  => 'Berdasarkan deskripsi resmi varietas Batu Ijo.',
            'big'   => true,
        ],
        [
            'label' => 'Masa dormansi',
            'value' => '± 1,5–2 Bulan',
            'note'  => 'Setelah masa tersebut, tunas biasanya sudah siap tumbuh kembali.',
            'big'   => false,
        ],
    ];

    $faqs = [
        ['question' => 'Apa itu bawang merah varietas Batu Ijo?', 'answer' => 'Batu Ijo merupakan varietas bawang merah unggul nasional asal Kota Batu, Malang, Jawa Timur, yang dilepas resmi berdasarkan SK Menteri Pertanian Nomor 368/Kpts/LB.240/6/2004. Varietas ini juga dikenal dengan nama lokal Bali Ijo atau Bali Karet.'],
        ['question' => 'Bagaimana ciri fisik umbi Batu Ijo?', 'answer' => 'Berdasarkan deskripsi resmi varietas, umbi Batu Ijo berbentuk bulat dengan warna merah kecoklatan. Berat per umbi sekitar 12–20 gram, dengan jumlah umbi sekitar 4–6 per rumpun.'],
        ['question' => 'Berapa umur panen bawang merah Batu Ijo?', 'answer' => 'Deskripsi varietas mencatat umur panen sekitar 60–65 hari setelah tanam. Di dataran tinggi, umur panen bisa sedikit lebih panjang. Kondisi lingkungan dan teknik budidaya dapat memengaruhi waktu panen aktual.'],
        ['question' => 'Berapa potensi hasil varietas Batu Ijo?', 'answer' => 'Deskripsi resmi varietas mencantumkan potensi hasil sekitar 16 ton per hektare. Angka ini merupakan data deskripsi varietas, bukan jaminan hasil panen pada setiap lahan.'],
        ['question' => 'Apakah Batu Ijo tahan terhadap penyakit?', 'answer' => 'Batu Ijo tercatat toleran terhadap Fusarium sp. dan Alternaria. Namun, risiko serangan tetap dapat meningkat jika drainase kurang baik atau kelembapan terlalu tinggi. Pengelolaan lahan yang baik tetap diperlukan.'],
        ['question' => 'Berapa lama umbi Batu Ijo dapat disimpan?', 'answer' => 'Deskripsi varietas mencatat daya simpan sekitar 3–5 bulan. Masa dormansi relatif singkat, sekitar 1,5–2 bulan, sehingga setelah masa tersebut tunas biasanya sudah siap tumbuh kembali. Lama penyimpanan aktual tetap dipengaruhi kondisi umbi dan lingkungan penyimpanan.'],
        ['question' => 'Apakah Batu Ijo cocok ditanam di dataran rendah?', 'answer' => 'Batu Ijo lebih sesuai untuk dataran tinggi (sekitar 1.000–1.500 mdpl). Di dataran rendah, umur panen dapat lebih panjang dan hasil bisa kurang optimal. Kesesuaian lahan perlu dipertimbangkan sebelum menanam.'],
        ['question' => 'Berapa ukuran benih dan jarak tanam yang disarankan?', 'answer' => 'Ukuran umbi bibit sedang (10–15 gram) umumnya menjadi pilihan. Jarak tanam yang disarankan 20×15 cm atau 20×20 cm karena diameter daun dan umbi Batu Ijo besar. Kebutuhan benih per hektare berkisar 1,5–2 ton.'],
        ['question' => 'Apakah benih Batu Ijo Bawang Gemuk sudah pasti bersertifikat?', 'answer' => 'Pendaftaran varietas Batu Ijo dalam SK Kementerian Pertanian tidak otomatis membuktikan bahwa setiap stok benih yang dijual telah bersertifikat. Untuk mengetahui status stok yang tersedia, tanyakan langsung kepada Bawang Gemuk mengenai asal benih dan dokumen atau label yang menyertainya.'],
        ['question' => 'Bagaimana mengetahui ketersediaan benih Batu Ijo?', 'answer' => 'Hubungi Bawang Gemuk secara langsung untuk menanyakan ketersediaan stok, ukuran umbi, kondisi benih, harga, dan informasi produk terbaru.'],
    ];

    $referensiIntro = 'Informasi varietas Batu Ijo dirujuk dari dokumen pelepasan varietas Kementerian Pertanian dan publikasi lembaga penelitian pertanian.';

    $refs = [
        ['kategori' => 'Referensi Utama', 'title' => 'SK Mentan No. 368/Kpts/LB.240/6/2004', 'description' => 'Dokumen resmi pelepasan varietas bawang merah Batu Ijo, mencakup asal, karakteristik, umur panen, potensi hasil, dan ketahanan.', 'url' => 'https://hortikultura.pertanian.go.id/', 'cta' => 'Baca dokumen resmi'],
        ['kategori' => 'Buku Panduan', 'title' => 'SOP Budidaya Bawang Merah', 'description' => 'Panduan umum persiapan benih, lahan, penanaman, pemeliharaan, panen, dan pascapanen bawang merah.', 'url' => 'https://hortikultura.pertanian.go.id/wp-content/uploads/2021/03/SOP-Budidaya-Bawang-Merah-Umbi.pdf', 'cta' => 'Baca dokumen PDF'],
        ['kategori' => 'Mutu Benih', 'title' => 'Sortasi untuk Menghasilkan Benih Bermutu', 'description' => 'Informasi dari BRMP Sayuran mengenai kegiatan sortasi dalam penanganan benih bawang merah.', 'url' => 'https://sayuran.brmp.pertanian.go.id/berita/sortasi-untuk-menghasilkan-benih-bawang-merah-bermutu', 'cta' => 'Baca publikasi'],
        ['kategori' => 'Publikasi Kementan', 'title' => 'Deskripsi Varietas Batu Ijo', 'description' => 'Publikasi karakteristik lengkap varietas Batu Ijo dari Kementerian Pertanian.', 'url' => 'https://www.pertanian.go.id/', 'cta' => 'Baca publikasi'],
    ];

    $otherSeeds = [
        ['name' => 'Tajuk', 'description' => 'Kenali benih Tajuk, karakteristik umbi, dan label musim panennya.', 'image' => 'Images/benih/tajuk.jpg', 'route' => 'education.variety.tajuk'],
        ['name' => 'Bauji', 'description' => 'Kenali karakteristik dan informasi benih Bauji.', 'image' => 'Images/benih/bauji.jpg', 'route' => 'education.variety.bauji'],
        ['name' => 'Bima Brebes', 'description' => 'Kenali informasi benih bawang merah Bima Brebes.', 'image' => 'Images/benih/bima-brebes.jpg', 'route' => 'education.variety.bima-brebes'],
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
