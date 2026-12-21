@extends('layouts.page')

@section('title', 'Benih Bauji — Bawang Gemuk')

@section('label', 'EDUKASI BENIH BAWANG MERAH')

@section('heading')
Mengenal lebih dekat benih Bauji.
@endsection

@section('description')
Pelajari identitas, karakteristik, keunggulan, label musim panen (Raya, Apitan, Labuhan), pemilihan, persiapan tanam, hingga penyimpanan benih bawang merah Bauji berdasarkan referensi pertanian resmi.
@endsection

@section('page-content')

@php
    $seed = [
        'name'       => 'Bauji',
        'image'      => 'bauji.jpg',
        'asal'       => 'Nganjuk',
        'tahun'      => '2000',
        'labelPanen' => 'Raya · Apitan · Labuhan',
        'tagline'    => 'Kenali varietas Bauji, mulai dari asal varietas, karakteristik umbi, umur panen, potensi hasil, label musim panen (Raya, Apitan, Labuhan), hingga penanganan benih sebelum penanaman.',
    ];

    $nav = [
        ['#pengenalan', 'Pengenalan'],
        ['#identitas', 'Identitas'],
        ['#karakteristik', 'Karakteristik'],
        ['#pemilihan', 'Pemilihan'],
        ['#persiapan', 'Persiapan'],
        ['#penyimpanan', 'Penyimpanan'],
        ['#musim-panen', 'Musim Panen'],
        ['#faq', 'FAQ'],
        ['#referensi', 'Referensi'],
    ];

    $intro = [
        'Bauji merupakan varietas bawang merah lokal unggulan dari Nganjuk, Jawa Timur, yang telah dilepas resmi oleh Kementerian Pertanian melalui Keputusan Menteri Pertanian Nomor 65/Kpts/TP.240/2/2000 tanggal 25 Februari 2000.',
        'Berdasarkan deskripsi varietas, Bauji memiliki umbi berbentuk bulat lonjong dengan warna merah keunguan. Varietas ini beradaptasi baik di dataran rendah dan sesuai ditanam pada musim hujan.',
        'Di lapangan, khususnya di sentra produksi Nganjuk, benih Bauji sering diberi label musim panen seperti <strong>Raya</strong>, <strong>Apitan</strong>, dan <strong>Labuhan</strong>. Label ini membantu pembeli mengetahui umur simpan dan kesiapan dormansi umbi. Penjelasan lengkapnya ada di bagian Musim Panen.',
    ];

    $note = [
        'title' => 'Informasi pelepasan varietas',
        'body'  => 'Bauji tercatat dalam Keputusan Menteri Pertanian Nomor 65/Kpts/TP.240/2/2000 tanggal 25 Februari 2000. Nama "Bauci" yang kadang muncul di lapangan umumnya merupakan penyebutan lokal atau salah ketik dari Bauji.',
    ];

    $characteristics = [
        ['label' => 'Nama varietas', 'value' => 'Bauji'],
        ['label' => 'Nama lain', 'value' => 'Bauci (penyebutan lokal)'],
        ['label' => 'Komoditas', 'value' => 'Bawang merah'],
        ['label' => 'Asal varietas', 'value' => 'Lokal Nganjuk, Jawa Timur'],
        ['label' => 'Nomor SK pelepasan', 'value' => '65/Kpts/TP.240/2/2000'],
        ['label' => 'Tanggal pelepasan', 'value' => '25 Februari 2000'],
        ['label' => 'Bentuk umbi', 'value' => 'Bulat lonjong'],
        ['label' => 'Warna umbi', 'value' => 'Merah keunguan'],
        ['label' => 'Umur panen', 'value' => '58–60 hari'],
        ['label' => 'Jumlah umbi per rumpun', 'value' => '8–11 umbi'],
        ['label' => 'Daya simpan', 'value' => '3–4 bulan'],
        ['label' => 'Daya adaptasi', 'value' => 'Dataran rendah, sesuai musim hujan'],
    ];

    $techTable = [
        ['Umur mulai berbunga', '± 45 hari'],
        ['Umur panen', '58–60 hari'],
        ['Bentuk umbi', 'Bulat lonjong'],
        ['Warna umbi', 'Merah keunguan'],
        ['Berat per umbi', '6–10 gram'],
        ['Jumlah umbi per rumpun', '8–11 umbi'],
        ['Potensi hasil', '18 ton/hektare'],
        ['Produksi umbi kering', '13–14 ton/hektare'],
        ['Daya simpan', '3–4 bulan'],
        ['Susut bobot (basah–kering)', '25%'],
        ['Ketahanan penyakit', 'Agak tahan Fusarium'],
        ['Ketahanan hama', 'Agak tahan ulat grayak'],
    ];

    $karakterParas = [
        'Bauji memiliki karakteristik umbi berbentuk bulat lonjong dengan warna merah keunguan. Daunnya berbentuk silindris berlubang dengan warna hijau.',
        'Deskripsi varietas juga menyebutkan bahwa Bauji beradaptasi baik di dataran rendah, sesuai ditanam pada musim hujan, serta agak tahan terhadap Fusarium dan ulat grayak.',
    ];

    $fakta = [
        ['🧅', 'Bentuk Umbi', 'Bulat lonjong'],
        ['🎨', 'Warna Umbi', 'Merah keunguan'],
        ['🌿', 'Warna Daun', 'Hijau'],
        ['🌱', 'Jumlah Umbi', '8–11 per rumpun'],
    ];

    $adaptasi  = 'Bauji beradaptasi baik di dataran rendah dan sesuai ditanam pada musim hujan. Varietas ini juga agak tahan terhadap penyakit Fusarium dan hama ulat grayak.';
    $kegunaan  = 'Bauji memiliki aroma sedang dan cukup digemari. Pemanfaatan hasil dapat disesuaikan dengan kebutuhan konsumsi, pengolahan, dan pasar.';

    $selectionSteps = [
        ['title' => 'Periksa kondisi umbi', 'description' => 'Pilih umbi yang sehat, padat, tidak busuk, tidak berjamur, dan tidak menunjukkan kerusakan fisik.'],
        ['title' => 'Perhatikan warna dan bentuk', 'description' => 'Deskripsi varietas Bauji menyebutkan umbi berbentuk bulat lonjong dengan warna merah keunguan. Gunakan karakteristik ini sebagai salah satu bahan pengenalan, bukan satu-satunya penentu keaslian.'],
        ['title' => 'Perhatikan keseragaman ukuran', 'description' => 'Pilih benih dengan ukuran relatif seragam agar lebih mudah dalam pengaturan kebutuhan dan pelaksanaan penanaman.'],
        ['title' => 'Pastikan asal dan identitas', 'description' => 'Tanyakan asal benih, identitas varietas, label musim panen (Raya/Apitan/Labuhan), kondisi penyimpanan, serta dokumen atau label pendukung dari pemasok.'],
    ];

    $preparationSteps = [
        ['title' => 'Persiapkan lahan', 'description' => 'Bersihkan lahan dari gulma dan sisa tanaman. Olah tanah sesuai kebutuhan budidaya bawang merah dan kondisi lahan.'],
        ['title' => 'Lakukan penyortiran', 'description' => 'Pisahkan umbi yang sehat dari benih yang busuk, berjamur, rusak, atau memiliki kondisi fisik yang kurang baik.'],
        ['title' => 'Periksa kondisi benih', 'description' => 'Pastikan benih dalam kondisi baik sebelum ditanam. Penanganan khusus sebelum tanam perlu disesuaikan dengan kondisi umbi dan pedoman budidaya.'],
        ['title' => 'Rencanakan kebutuhan tanam', 'description' => 'Sesuaikan kebutuhan benih, jarak tanam, dan luas lahan dengan kondisi budidaya. Angka dalam deskripsi varietas merupakan informasi acuan, bukan ketentuan mutlak untuk semua lokasi.'],
    ];

    $prepInfo = [
        'title' => 'Informasi kebutuhan benih',
        'body'  => 'Deskripsi resmi Bauji mencantumkan potensi hasil sekitar 18 ton per hektare dengan produksi umbi kering 13–14 ton per hektare. Kebutuhan benih, populasi, dan jarak tanam perlu disesuaikan dengan ukuran umbi dan sistem budidaya yang digunakan.',
    ];

    $storageSteps = [
        'Simpan umbi di tempat yang bersih dan memiliki sirkulasi udara baik.',
        'Hindari kondisi penyimpanan yang terlalu lembap.',
        'Pisahkan umbi yang menunjukkan tanda pembusukan atau kerusakan.',
        'Lakukan pemeriksaan kondisi benih secara berkala.',
    ];

    $storageDesc = 'Deskripsi resmi varietas Bauji mencatat daya simpan sekitar 3–4 bulan. Masa dormansi Bauji umumnya lebih cepat (sekitar 3 bulan / 90 hari), sehingga pada umur simpan 4 bulan tunas biasanya sudah siap tumbuh serempak. Lama penyimpanan aktual tetap dipengaruhi kondisi umbi dan lingkungan penyimpanan.';

    $storageBoxes = [
        [
            'label' => 'Data daya simpan varietas',
            'value' => '3–4 Bulan',
            'note'  => 'Berdasarkan deskripsi resmi varietas Bauji.',
            'big'   => true,
        ],
        [
            'label' => 'Masa dormansi',
            'value' => '± 3 Bulan (90 hari)',
            'note'  => 'Umumnya tunas siap tumbuh serempak setelah melewati masa dormansi.',
            'big'   => false,
        ],
    ];

    $marketCycles = [
        [
            'badge'       => 'Panen Raya · Agustus–September',
            'title'       => 'Bauji Raya',
            'description' => 'Umbi Bauji hasil panen raya sekitar Agustus–September. Jika dibeli sekitar Desember, umur simpannya sudah sekitar 4 bulan — masa dormansi (sekitar 3 bulan / 90 hari) sudah terlewati dan siap tanam.',
            'status'      => 'Siap tanam setelah ±4 bulan simpan',
            'statusColor' => 'green',
        ],
        [
            'badge'       => 'Musim Peralihan · September–Oktober',
            'title'       => 'Bauji Apitan',
            'description' => 'Umbi Bauji hasil panen masa peralihan (apitan) antara musim kemarau dan musim hujan. Masa simpan dan kesiapan tunas berada di antara Raya dan Labuhan.',
            'status'      => 'Siap tanam setelah ±2–3 bulan simpan',
            'statusColor' => 'amber',
        ],
        [
            'badge'       => 'Musim Hujan · November–Januari',
            'title'       => 'Bauji Labuhan (L1, L2, L3)',
            'description' => 'Umbi Bauji hasil panen musim penghujan. Umur simpan paling muda atau berbeda siklusnya. Labuhan 1, 2, dan 3 menandai urutan panen pada musim tersebut.',
            'status'      => 'Perlu masa simpan lebih panjang',
            'statusColor' => 'rose',
        ],
    ];

    $readLabel     = 'Jika membeli <strong>Bauji Raya</strong> sekitar Desember, umbi umumnya dipanen Agustus–September, sehingga umur simpannya sudah sekitar 4 bulan. Pada titik ini masa dormansi sudah lewat dan benih siap tumbuh saat ditanam. Semakin baru musim panennya, semakin panjang masa simpan yang diperlukan sebelum tanam.';
    $varietasNote  = 'Apa pun label musim panennya, umbi yang dijual sebagai Bauji Raya, Apitan, atau Labuhan tetap merupakan <strong>varietas Bauji</strong> (SK Mentan No. 65/Kpts/TP.240/2/2000). Perbedaan label hanya menandai waktu panen dan kesiapan dormansi umbi. Di pasaran dikenal juga tipe fisik Manjung, Ijo, dan Plompong.';
    $catatanMP     = 'Raya, Apitan, dan Labuhan adalah penanda musim panen, bukan varietas resmi. Semua tetap merupakan benih bawang merah varietas <strong>Bauji</strong> (SK Mentan No. 65/Kpts/TP.240/2/2000). Tanyakan langsung ke Bawang Gemuk mengenai label musim panen dan tipe Bauji yang sedang tersedia.';

    $faqs = [
        ['question' => 'Apa itu bawang merah varietas Bauji?', 'answer' => 'Bauji adalah varietas bawang merah lokal unggulan dari Nganjuk, Jawa Timur, yang dilepas melalui Keputusan Menteri Pertanian Nomor 65/Kpts/TP.240/2/2000 tanggal 25 Februari 2000. Varietas ini beradaptasi baik di dataran rendah dan sesuai ditanam pada musim hujan.'],
        ['question' => 'Apakah Bauji sama dengan Bauci?', 'answer' => 'Bauci umumnya merupakan penyebutan lokal atau salah ketik dari Bauji. Nama varietas resmi yang tercatat adalah Bauji.'],
        ['question' => 'Bagaimana ciri fisik umbi Bauji?', 'answer' => 'Berdasarkan deskripsi resmi varietas, umbi Bauji berbentuk bulat lonjong dengan warna merah keunguan. Berat per umbi sekitar 6–10 gram, dengan jumlah umbi sekitar 8–11 per rumpun.'],
        ['question' => 'Berapa umur panen bawang merah Bauji?', 'answer' => 'Deskripsi varietas mencatat umur panen sekitar 58–60 hari setelah tanam, dengan mulai berbunga sekitar 45 hari. Kondisi lingkungan dan teknik budidaya dapat memengaruhi waktu panen aktual.'],
        ['question' => 'Berapa potensi hasil varietas Bauji?', 'answer' => 'Deskripsi resmi varietas mencantumkan potensi hasil sekitar 18 ton per hektare, dengan produksi umbi kering sekitar 13–14 ton per hektare. Angka ini merupakan data deskripsi varietas, bukan jaminan hasil panen pada setiap lahan.'],
        ['question' => 'Apakah Bauji cocok ditanam pada musim hujan?', 'answer' => 'Ya. Bauji dikenal beradaptasi baik di dataran rendah dan sesuai ditanam pada musim hujan. Varietas ini juga agak tahan terhadap penyakit Fusarium dan hama ulat grayak.'],
        ['question' => 'Berapa lama umbi Bauji dapat disimpan?', 'answer' => 'Deskripsi varietas mencatat daya simpan sekitar 3–4 bulan. Masa dormansi Bauji umumnya lebih cepat (sekitar 3 bulan / 90 hari) dibanding beberapa varietas lain, sehingga pada umur simpan 4 bulan tunas biasanya sudah siap tumbuh serempak.'],
        ['question' => 'Apa itu Bauji Raya, Apitan, dan Labuhan?', 'answer' => 'Raya, Apitan, dan Labuhan bukan nama varietas, melainkan istilah pedagang benih di Nganjuk untuk menandai musim panen umbi Bauji. Raya = panen raya Agustus–September (±4 bulan simpan, siap tanam). Apitan = musim peralihan September–Oktober. Labuhan = musim hujan November–Januari (L1, L2, L3 menandai urutan panen). Semua tetap varietas Bauji, hanya waktu panen dan masa dormansinya berbeda.'],
        ['question' => 'Apa saja tipe fisik Bauji di pasaran?', 'answer' => 'Di pasar bibit Nganjuk, Bauji sering dibagi menjadi tiga tipe fisik: Manjung (lonjong, merah menyala), Ijo (agak bulat, padat/berat), dan Plompong (lonjong besar, serat tebal). Ketiganya tetap varietas Bauji.'],
        ['question' => 'Apa yang perlu diperhatikan saat membeli Bauji Raya?', 'answer' => 'Karena umur simpannya sudah masuk ±4 bulan, pastikan umbi tidak kopong/kempes, tunas belum keluar terlalu panjang (idealnya di bawah 1 cm), umbi padat dan tidak berjamur, serta pastikan tipe Bauji (Manjung, Ijo, atau Plompong) sesuai kebutuhan.'],
        ['question' => 'Bagaimana mengetahui ketersediaan benih Bauji?', 'answer' => 'Hubungi Bawang Gemuk secara langsung untuk menanyakan ketersediaan stok, ukuran umbi, tipe Bauji, label musim panen (Raya/Apitan/Labuhan), harga, dan informasi produk terbaru.'],
    ];

    $referensiIntro = 'Informasi varietas Bauji dirujuk dari dokumen pelepasan varietas Kementerian Pertanian dan publikasi lembaga penelitian pertanian. Penjelasan istilah Raya, Apitan, dan Labuhan dirujuk dari penelitian akademik dan pemberitaan mengenai pola tanam bawang merah di Nganjuk.';

    $refs = [
        ['kategori' => 'Referensi Utama', 'title' => 'SK Mentan No. 65/Kpts/TP.240/2/2000', 'description' => 'Dokumen resmi pelepasan varietas bawang merah Bauji tanggal 25 Februari 2000, mencakup asal, karakteristik, umur panen, potensi hasil, dan ketahanan.', 'url' => 'https://benih.pertanian.go.id/', 'cta' => 'Baca dokumen resmi'],
        ['kategori' => 'Buku Panduan', 'title' => 'SOP Budidaya Bawang Merah', 'description' => 'Panduan umum persiapan benih, lahan, penanaman, pemeliharaan, panen, dan pascapanen bawang merah.', 'url' => 'https://hortikultura.pertanian.go.id/wp-content/uploads/2021/03/SOP-Budidaya-Bawang-Merah-Umbi.pdf', 'cta' => 'Baca dokumen PDF'],
        ['kategori' => 'Mutu Benih', 'title' => 'Sortasi untuk Menghasilkan Benih Bermutu', 'description' => 'Informasi dari BRMP Sayuran mengenai kegiatan sortasi dalam penanganan benih bawang merah.', 'url' => 'https://sayuran.brmp.pertanian.go.id/berita/sortasi-untuk-menghasilkan-benih-bawang-merah-bermutu', 'cta' => 'Baca publikasi'],
        ['kategori' => 'Penelitian Akademik', 'title' => 'Pola Tanam Bawang Merah di Nganjuk', 'description' => 'Telusuri penelitian mengenai musim tanam bawang merah di Nganjuk melalui Google Scholar. Kata kunci: "pola tanam bawang merah Nganjuk".', 'url' => 'https://scholar.google.com/scholar?q=pola+tanam+bawang+merah+nganjuk', 'cta' => 'Cari penelitian'],
        ['kategori' => 'Pemberitaan', 'title' => 'Istilah "Labuhan Kedua" di Nganjuk', 'description' => 'Pemberitaan mengenai penyebutan "labuhan kedua" oleh petani Nganjuk sebagai penanda musim tanam bawang merah.', 'url' => 'https://jatim.tribunnews.com/2018/05/12/emil-dardak-sebut-labuhan-kedua-tidak-disarankan-untuk-tanam-bawang-merah', 'cta' => 'Baca berita'],
        ['kategori' => 'Informasi Daerah', 'title' => 'Varietas Unggul Nganjuk', 'description' => 'Informasi resmi daerah mengenai varietas unggul bawang merah Nganjuk, termasuk Bauji dan Tajuk.', 'url' => 'https://nganjukkab.go.id/', 'cta' => 'Baca informasi'],
    ];

    $otherSeeds = [
        ['name' => 'Tajuk', 'description' => 'Kenali benih Tajuk, karakteristik umbi, dan label musim panennya.', 'image' => 'Images/benih/tajuk.jpg', 'route' => 'education.variety.tajuk'],
        ['name' => 'Bima Brebes', 'description' => 'Kenali informasi benih bawang merah Bima Brebes.', 'image' => 'Images/benih/bima-brebes.jpg', 'route' => 'education.variety.bima-brebes'],
        ['name' => 'Batu Ijo', 'description' => 'Pelajari informasi dasar benih Batu Ijo.', 'image' => 'Images/benih/batu-ijo.jpg', 'route' => 'education.variety.batu-ijo'],
        ['name' => 'Trisula', 'description' => 'Temukan informasi pengenalan benih Trisula.', 'image' => 'Images/benih/trisula.jpg', 'route' => 'education.variety.trisula'],
    ];

    $catatanExtra = 'label musim panen,';
    $ctaExtra     = 'label musim panen (Raya/Apitan/Labuhan), tipe Bauji,';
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
    @include('pages.education._partials.musim-panen', ['seed' => $seed, 'cycles' => $marketCycles, 'readLabel' => $readLabel, 'varietasNote' => $varietasNote, 'catatan' => $catatanMP])
    @include('pages.education._partials.faq', ['seed' => $seed, 'faqs' => $faqs, 'faqIntro' => 'Informasi yang sering ditanyakan mengenai karakteristik, budidaya, label musim panen, dan penyimpanan varietas Bauji.'])
    @include('pages.education._partials.referensi', ['seed' => $seed, 'refs' => $refs, 'intro' => $referensiIntro])
    @include('pages.education._partials.benih-lainnya', ['items' => $otherSeeds])
    @include('pages.education._partials.catatan-bg', ['seed' => $seed, 'extra' => $catatanExtra])
    @include('pages.education._partials.cta', ['seed' => $seed, 'extra' => $ctaExtra])
    @include('pages.education._partials.navigasi-bawah')

</div>

@endsection
