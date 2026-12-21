@extends('layouts.page')

@section('title', 'Benih Pancasona — Bawang Gemuk')

@section('label', 'EDUKASI BENIH BAWANG MERAH')

@section('heading')
Mengenal lebih dekat benih Pancasona.
@endsection

@section('description')
Pelajari identitas, karakteristik, keunggulan, pemilihan, persiapan tanam, hingga penyimpanan benih bawang merah Pancasona berdasarkan referensi pertanian resmi.
@endsection

@section('page-content')

@php
    $seed = [
        'name'    => 'Pancasona',
        'image'   => 'pancasona.jpg',
        'asal'    => 'Balitsa Lembang',
        'tahun'   => '2011',
        'tagline' => 'Kenali varietas Pancasona, mulai dari asal varietas, karakteristik umbi, umur panen, potensi hasil, hingga penanganan benih sebelum penanaman.',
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
        'Pancasona merupakan varietas bawang merah unggul nasional rakitan Balai Penelitian Tanaman Sayuran (Balitsa) Lembang yang dilepas resmi melalui Keputusan Menteri Pertanian Nomor 4581/Kpts/SR.120/11/2011.',
        'Berdasarkan deskripsi varietas, Pancasona memiliki umbi berbentuk bulat dengan warna merah keunguan. Varietas ini dirilis bersama Pikatan, Trisula, dan Mentes sebagai paket varietas unggul berdaya hasil tinggi.',
        'Informasi pada halaman ini merujuk pada deskripsi varietas resmi dan publikasi lembaga pertanian. Kondisi pertumbuhan, produktivitas, dan hasil panen aktual tetap dapat berbeda bergantung pada lingkungan serta teknik budidaya.',
    ];

    $note = [
        'title' => 'Informasi pelepasan varietas',
        'body'  => 'Pancasona tercatat dalam Keputusan Menteri Pertanian Nomor 4581/Kpts/SR.120/11/2011. Pendaftaran varietas tidak otomatis berarti setiap stok benih yang dijual telah memiliki sertifikasi benih.',
    ];

    $characteristics = [
        ['label' => 'Nama varietas', 'value' => 'Pancasona'],
        ['label' => 'Komoditas', 'value' => 'Bawang merah'],
        ['label' => 'Asal varietas', 'value' => 'Balitsa Lembang'],
        ['label' => 'Silsilah', 'value' => 'B-2275 × B-4127'],
        ['label' => 'Nomor SK pelepasan', 'value' => '4581/Kpts/SR.120/11/2011'],
        ['label' => 'Bentuk umbi', 'value' => 'Bulat'],
        ['label' => 'Warna umbi', 'value' => 'Merah keunguan'],
        ['label' => 'Umur panen', 'value' => '50–57 hari'],
        ['label' => 'Jumlah umbi per rumpun', 'value' => '3–7 umbi'],
        ['label' => 'Daya simpan', 'value' => '3–4 bulan'],
        ['label' => 'Potensi hasil', 'value' => '6,90–23,70 ton/ha'],
        ['label' => 'Adaptasi lahan', 'value' => 'Dataran rendah 6–85 mdpl'],
    ];

    $techTable = [
        ['Umur mulai berbunga', '± 25–35 hari'],
        ['Umur panen', '50–57 hari'],
        ['Tinggi tanaman', '41,13 cm'],
        ['Bentuk umbi', 'Bulat'],
        ['Warna umbi', 'Merah keunguan'],
        ['Jumlah umbi per rumpun', '3–7 umbi'],
        ['Potensi hasil', '6,90–23,70 ton/hektare'],
        ['Susut bobot (basah–kering)', '28,1%'],
        ['Daya simpan', '3–4 bulan'],
        ['Populasi tanaman', '325.000–330.000 tanaman/ha'],
        ['Kebutuhan benih', '600–1.300 kg/ha'],
        ['Ketahanan penyakit', 'Tahan Botrytis allii'],
        ['Kepekaan penyakit', 'Peka Phytophthora porii'],
    ];

    $karakterParas = [
        'Pancasona memiliki karakteristik umbi berbentuk bulat dengan warna merah keunguan. Daunnya agak pipih, tumbuh tegak, dan berwarna hijau tua.',
        'Varietas ini direkomendasikan untuk penanaman di luar musim (off-season) maupun saat curah hujan tinggi, serta adaptif di lahan kering dan suboptimal.',
    ];

    $fakta = [
        ['🧅', 'Bentuk Umbi', 'Bulat'],
        ['🎨', 'Warna Umbi', 'Merah keunguan'],
        ['🌿', 'Warna Daun', 'Hijau tua'],
        ['🌱', 'Jumlah Umbi', '3–7 per rumpun'],
    ];

    $adaptasi  = 'Deskripsi resmi menyebutkan Pancasona beradaptasi baik di dataran rendah (ketinggian 6–85 mdpl). Varietas ini juga adaptif di lahan kering dan suboptimal.';
    $kegunaan  = 'Pancasona memiliki warna kulit merah keunguan pekat dengan bentuk umbi bulat, sehingga menarik untuk pasar konsumsi segar maupun olahan.';

    $selectionSteps = [
        ['title' => 'Periksa kondisi umbi', 'description' => 'Pilih umbi yang sehat, padat, tidak busuk, tidak berjamur, dan tidak menunjukkan kerusakan fisik.'],
        ['title' => 'Perhatikan warna dan bentuk', 'description' => 'Deskripsi varietas Pancasona menyebutkan umbi berbentuk bulat dengan warna merah keunguan. Gunakan karakteristik ini sebagai salah satu bahan pengenalan, bukan satu-satunya penentu keaslian.'],
        ['title' => 'Perhatikan keseragaman ukuran', 'description' => 'Pilih benih dengan ukuran relatif seragam agar lebih mudah dalam pengaturan kebutuhan dan pelaksanaan penanaman.'],
        ['title' => 'Pastikan asal dan identitas', 'description' => 'Tanyakan asal benih, identitas varietas, kondisi penyimpanan, serta dokumen atau label pendukung dari pemasok.'],
    ];

    $preparationSteps = [
        ['title' => 'Persiapkan lahan', 'description' => 'Bersihkan lahan dari gulma dan sisa tanaman. Olah tanah sesuai kebutuhan budidaya bawang merah dan kondisi lahan.'],
        ['title' => 'Lakukan penyortiran', 'description' => 'Pisahkan umbi yang sehat dari benih yang busuk, berjamur, rusak, atau memiliki kondisi fisik yang kurang baik.'],
        ['title' => 'Periksa kondisi benih', 'description' => 'Pastikan benih dalam kondisi baik sebelum ditanam. Penanganan khusus sebelum tanam perlu disesuaikan dengan kondisi umbi dan pedoman budidaya.'],
        ['title' => 'Rencanakan kebutuhan tanam', 'description' => 'Sesuaikan kebutuhan benih, jarak tanam, dan luas lahan dengan kondisi budidaya. Kebutuhan benih Pancasona sekitar 600–1.300 kg/ha untuk populasi 325.000–330.000 tanaman/ha.'],
    ];

    $prepInfo = [
        'title' => 'Informasi ukuran benih dan jarak tanam',
        'body'  => 'Kebutuhan benih Pancasona sekitar 600–1.300 kg per hektare untuk populasi 325.000–330.000 tanaman per hektare. Ukuran umbi bibit dan jarak tanam perlu disesuaikan dengan kondisi lahan.',
    ];

    $storageSteps = [
        'Simpan umbi di tempat yang bersih dan memiliki sirkulasi udara baik.',
        'Hindari kondisi penyimpanan yang terlalu lembap.',
        'Pisahkan umbi yang menunjukkan tanda pembusukan atau kerusakan.',
        'Lakukan pemeriksaan kondisi benih secara berkala.',
    ];

    $storageDesc = 'Deskripsi resmi varietas Pancasona mencatat daya simpan sekitar 3–4 bulan. Lama penyimpanan aktual tetap dipengaruhi kondisi umbi, tingkat kekeringan, dan lingkungan penyimpanan.';

    $storageBoxes = [
        [
            'label' => 'Data daya simpan varietas',
            'value' => '3–4 Bulan',
            'note'  => 'Berdasarkan deskripsi resmi varietas Pancasona.',
            'big'   => true,
        ],
        [
            'label' => 'Susut bobot',
            'value' => '28,1%',
            'note'  => 'Angka susut bobot dari kondisi basah ke kering dalam deskripsi varietas.',
            'big'   => false,
        ],
    ];

    $faqs = [
        ['question' => 'Apa itu bawang merah varietas Pancasona?', 'answer' => 'Pancasona merupakan varietas bawang merah unggul nasional rakitan Balai Penelitian Tanaman Sayuran (Balitsa) Lembang yang dilepas resmi melalui SK Menteri Pertanian Nomor 4581/Kpts/SR.120/11/2011. Varietas ini dirilis bersama Pikatan, Trisula, dan Mentes sebagai paket varietas unggul berdaya hasil tinggi.'],
        ['question' => 'Bagaimana ciri fisik umbi Pancasona?', 'answer' => 'Berdasarkan deskripsi resmi varietas, umbi Pancasona berbentuk bulat dengan warna merah keunguan. Jumlah umbi sekitar 3–7 per rumpun.'],
        ['question' => 'Berapa umur panen bawang merah Pancasona?', 'answer' => 'Deskripsi varietas mencatat umur panen sekitar 50–57 hari setelah tanam. Kondisi lingkungan dan teknik budidaya dapat memengaruhi waktu panen aktual.'],
        ['question' => 'Berapa potensi hasil varietas Pancasona?', 'answer' => 'Deskripsi resmi varietas mencantumkan potensi hasil sekitar 6,90–23,70 ton per hektare umbi kering. Rentang yang lebar menunjukkan hasil sangat dipengaruhi kondisi lahan, musim, dan teknik budidaya. Angka ini merupakan data deskripsi varietas, bukan jaminan hasil panen pada setiap lahan.'],
        ['question' => 'Apakah Pancasona tahan terhadap penyakit?', 'answer' => 'Pancasona tercatat tahan terhadap busuk umbi (Botrytis allii), tetapi peka terhadap busuk ujung daun (Phytophthora porii). Penelitian lain juga menunjukkan Pancasona tergolong rentan terhadap layu Fusarium. Pengelolaan OPT yang baik tetap diperlukan.'],
        ['question' => 'Berapa lama umbi Pancasona dapat disimpan?', 'answer' => 'Deskripsi varietas mencatat daya simpan sekitar 3–4 bulan. Susut bobot dari kondisi basah ke kering sekitar 28,1%. Lama penyimpanan aktual tetap dipengaruhi kondisi umbi dan lingkungan penyimpanan.'],
        ['question' => 'Apakah Pancasona bisa diperbanyak lewat biji (TSS)?', 'answer' => 'Ya. Pancasona terdaftar sebagai varietas TSS dengan SK yang sama. Produksi biji TSS mencapai 4,18 g per rumpun dengan persentase tanaman berbunga sekitar 90% di dataran tinggi. Dengan aplikasi GA₃ 200 ppm, hasil TSS mencapai 137,11 kg/ha.'],
        ['question' => 'Apakah Pancasona cocok ditanam di musim hujan?', 'answer' => 'Pancasona direkomendasikan untuk penanaman di luar musim (off-season) maupun saat curah hujan tinggi, bersama Trisula dan Sembrani. Varietas ini juga adaptif di lahan kering dan suboptimal.'],
        ['question' => 'Berapa ukuran benih dan jarak tanam yang disarankan?', 'answer' => 'Kebutuhan benih Pancasona sekitar 600–1.300 kg/ha untuk populasi 325.000–330.000 tanaman/ha. Ukuran umbi bibit dan jarak tanam perlu disesuaikan dengan kondisi lahan.'],
        ['question' => 'Apakah benih Pancasona Bawang Gemuk sudah pasti bersertifikat?', 'answer' => 'Pendaftaran varietas Pancasona dalam SK Kementerian Pertanian tidak otomatis membuktikan bahwa setiap stok benih yang dijual telah bersertifikat. Untuk mengetahui status stok yang tersedia, tanyakan langsung kepada Bawang Gemuk mengenai asal benih dan dokumen atau label yang menyertainya.'],
        ['question' => 'Bagaimana mengetahui ketersediaan benih Pancasona?', 'answer' => 'Hubungi Bawang Gemuk secara langsung untuk menanyakan ketersediaan stok, ukuran umbi, kondisi benih, harga, dan informasi produk terbaru.'],
    ];

    $referensiIntro = 'Informasi varietas Pancasona dirujuk dari dokumen pelepasan varietas Kementerian Pertanian dan publikasi lembaga penelitian pertanian.';

    $refs = [
        ['kategori' => 'Referensi Utama', 'title' => 'SK Mentan No. 4581/Kpts/SR.120/11/2011', 'description' => 'Dokumen resmi pelepasan varietas bawang merah Pancasona, mencakup asal, karakteristik, umur panen, potensi hasil, dan daya simpan.', 'url' => 'https://hortikultura.pertanian.go.id/', 'cta' => 'Baca dokumen resmi'],
        ['kategori' => 'Buku Panduan', 'title' => 'SOP Budidaya Bawang Merah', 'description' => 'Panduan umum persiapan benih, lahan, penanaman, pemeliharaan, panen, dan pascapanen bawang merah.', 'url' => 'https://hortikultura.pertanian.go.id/wp-content/uploads/2021/03/SOP-Budidaya-Bawang-Merah-Umbi.pdf', 'cta' => 'Baca dokumen PDF'],
        ['kategori' => 'Mutu Benih', 'title' => 'Sortasi untuk Menghasilkan Benih Bermutu', 'description' => 'Informasi dari BRMP Sayuran mengenai kegiatan sortasi dalam penanganan benih bawang merah.', 'url' => 'https://sayuran.brmp.pertanian.go.id/berita/sortasi-untuk-menghasilkan-benih-bawang-merah-bermutu', 'cta' => 'Baca publikasi'],
        ['kategori' => 'Publikasi Kementan', 'title' => 'Deskripsi Varietas Pancasona', 'description' => 'Publikasi karakteristik lengkap varietas Pancasona dari Kementerian Pertanian.', 'url' => 'https://www.pertanian.go.id/', 'cta' => 'Baca publikasi'],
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
