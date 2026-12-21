@extends('layouts.page')

@section('title', 'Benih Tajuk — Bawang Gemuk')

@section('label', 'EDUKASI BENIH BAWANG MERAH')

@section('heading')
Mengenal lebih dekat benih Tajuk.
@endsection

@section('description')
Pelajari identitas, karakteristik, keunggulan, pemilihan, persiapan tanam, siklus panen (Raya, Apitan, Labuhan), hingga penyimpanan benih bawang merah Tajuk berdasarkan referensi pertanian resmi.
@endsection

@section('page-content')

@php
    $seed = [
        'name'       => 'Tajuk',
        'image'      => 'tajuk.jpg',
        'asal'       => 'Thailand',
        'tahun'      => '2016',
        'labelPanen' => 'Raya · Apitan · Labuhan',
        'tagline'    => 'Kenali varietas Tajuk, mulai dari asal varietas, karakteristik umbi, umur panen, potensi hasil, label musim panen (Raya, Apitan, Labuhan), hingga penanganan benih sebelum penanaman.',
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
        'Tajuk merupakan salah satu varietas bawang merah yang memiliki deskripsi resmi berdasarkan Keputusan Menteri Pertanian Nomor 045/Kpts/SR.120/D.2.7/5/2016 tanggal 27 Mei 2016. Varietas ini berasal dari introduksi Thailand dan diperoleh melalui seleksi positif.',
        'Berdasarkan deskripsi varietas, Tajuk memiliki umbi berbentuk bulat dengan warna merah muda. Varietas ini juga dikenal memiliki aroma tajam dan disebut sesuai untuk bahan baku bawang goreng.',
        'Di lapangan, khususnya di sentra produksi Nganjuk, benih Tajuk sering diberi label musim panen seperti <strong>Raya</strong>, <strong>Apitan</strong>, dan <strong>Labuhan</strong>. Label ini membantu pembeli mengetahui umur simpan dan kesiapan dormansi umbi. Penjelasan lengkapnya ada di bagian Musim Panen.',
    ];

    $note = [
        'title' => 'Informasi pendaftaran varietas',
        'body'  => 'Tajuk tercatat dalam Keputusan Menteri Pertanian Nomor 045/Kpts/SR.120/D.2.7/5/2016 dengan nomor pendaftaran 0045/8.BwM/DKNGK/2016. Pendaftaran varietas tidak otomatis berarti setiap stok benih yang dijual telah memiliki sertifikasi benih.',
    ];

    $characteristics = [
        ['label' => 'Nama varietas', 'value' => 'Tajuk'],
        ['label' => 'Komoditas', 'value' => 'Bawang merah'],
        ['label' => 'Asal varietas', 'value' => 'Introduksi dari Thailand'],
        ['label' => 'Nomor pendaftaran', 'value' => '0045/8.BwM/DKNGK/2016'],
        ['label' => 'Bentuk umbi', 'value' => 'Bulat'],
        ['label' => 'Warna umbi', 'value' => 'Merah muda'],
        ['label' => 'Umur panen', 'value' => '52–59 hari'],
        ['label' => 'Jumlah umbi per rumpun', 'value' => '5–15 umbi'],
        ['label' => 'Daya simpan', 'value' => '3–4 bulan'],
    ];

    $techTable = [
        ['Tinggi tanaman', '26,4–40,0 cm'],
        ['Panjang daun', '27–32 cm'],
        ['Jumlah daun per umbi', '3–8 helai'],
        ['Jumlah daun per rumpun', '15–48 helai'],
        ['Berat per umbi', '5–12 gram'],
        ['Berat umbi per rumpun', '30–80 gram'],
        ['Jumlah anakan', '6–12 anakan'],
        ['Potensi hasil', '12–16 ton/hektare'],
        ['Populasi tanaman', '200.000 tanaman/hektare'],
        ['Kebutuhan benih', '1.000 kg/hektare'],
    ];

    $karakterParas = [
        'Tajuk memiliki karakteristik umbi berbentuk bulat dengan warna merah muda. Daunnya berwarna hijau muda dengan penampang berbentuk silindris dan bagian tengah berongga.',
        'Deskripsi varietas juga menyebutkan bahwa Tajuk memiliki aroma tajam, mampu beradaptasi dengan baik pada musim kemarau, serta cukup tahan terhadap hujan.',
    ];

    $fakta = [
        ['🧅', 'Bentuk Umbi', 'Bulat'],
        ['🎨', 'Warna Umbi', 'Merah muda'],
        ['🌿', 'Warna Daun', 'Hijau muda'],
        ['🌱', 'Jumlah Anakan', '6–12 anakan'],
    ];

    $adaptasi  = 'Deskripsi resmi menyebutkan Tajuk beradaptasi baik pada musim kemarau dan cukup tahan terhadap hujan. Wilayah adaptasi yang dicantumkan dalam deskripsi varietas adalah dataran rendah Kabupaten Nganjuk.';
    $kegunaan  = 'Tajuk memiliki aroma yang tajam dan disebut sesuai sebagai bahan baku bawang goreng. Pemanfaatan hasil tetap dapat disesuaikan dengan kebutuhan pengolahan dan pasar.';

    $selectionSteps = [
        ['title' => 'Periksa kondisi umbi', 'description' => 'Pilih umbi yang sehat, padat, tidak busuk, tidak berjamur, dan tidak menunjukkan kerusakan fisik.'],
        ['title' => 'Perhatikan warna dan bentuk', 'description' => 'Deskripsi varietas Tajuk menyebutkan umbi berbentuk bulat dengan warna merah muda. Gunakan karakteristik ini sebagai salah satu bahan pengenalan, bukan satu-satunya penentu keaslian.'],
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
        'title' => 'Informasi kebutuhan benih dalam deskripsi varietas',
        'body'  => 'Deskripsi resmi Tajuk mencantumkan kebutuhan benih sekitar 1.000 kg per hektare dan populasi 200.000 tanaman per hektare. Angka tersebut merupakan data deskripsi varietas dan perlu disesuaikan dengan ukuran umbi, jarak tanam, serta sistem budidaya yang digunakan.',
    ];

    $storageSteps = [
        'Simpan umbi di tempat yang bersih dan memiliki sirkulasi udara baik.',
        'Hindari kondisi penyimpanan yang terlalu lembap.',
        'Pisahkan umbi yang menunjukkan tanda pembusukan atau kerusakan.',
        'Lakukan pemeriksaan kondisi benih secara berkala.',
    ];

    $storageDesc = 'Deskripsi resmi varietas Tajuk mencatat daya simpan sekitar 3–4 bulan setelah panen pada suhu 27–30°C. Lama penyimpanan aktual tetap dipengaruhi kondisi umbi, tingkat kekeringan, dan lingkungan penyimpanan.';

    $storageBoxes = [
        [
            'label' => 'Data daya simpan varietas',
            'value' => '3–4 Bulan',
            'note'  => 'Setelah panen pada suhu 27–30°C berdasarkan deskripsi resmi varietas Tajuk.',
            'big'   => true,
        ],
        [
            'label' => 'Penyusutan bobot',
            'value' => '22–25%',
            'note'  => 'Angka penyusutan bobot dari kondisi basah ke penyimpanan kering dalam deskripsi varietas.',
            'big'   => false,
        ],
    ];

    $marketCycles = [
        [
            'badge'       => 'Panen Raya · Agustus–September',
            'title'       => 'Benih Raya',
            'description' => 'Umbi Tajuk hasil panen raya sekitar Agustus–September. Jika dibeli sekitar Desember, umur simpannya sudah sekitar 4 bulan — masa dormansi sudah terlewati dan siap tanam.',
            'status'      => 'Siap tanam setelah ±4 bulan simpan',
            'statusColor' => 'green',
        ],
        [
            'badge'       => 'Musim Peralihan · September–Oktober',
            'title'       => 'Benih Apitan',
            'description' => 'Umbi Tajuk hasil panen masa peralihan (apitan) antara musim kemarau dan musim hujan. Masa simpan dan kesiapan tunas berada di antara Raya dan Labuhan.',
            'status'      => 'Siap tanam setelah ±2–3 bulan simpan',
            'statusColor' => 'amber',
        ],
        [
            'badge'       => 'Musim Hujan · November–Januari',
            'title'       => 'Benih Labuhan (L1, L2, L3)',
            'description' => 'Umbi Tajuk hasil panen musim penghujan. Umur simpan paling muda atau berbeda siklusnya. Labuhan 1, 2, dan 3 menandai urutan panen pada musim tersebut.',
            'status'      => 'Perlu masa simpan lebih panjang',
            'statusColor' => 'rose',
        ],
    ];

    $readLabel     = 'Jika membeli <strong>Benih Raya</strong> sekitar Desember, umbi umumnya dipanen Agustus–September, sehingga umur simpannya sudah sekitar 4 bulan. Pada titik ini masa dormansi sudah lewat dan benih siap tumbuh saat ditanam. Semakin baru musim panennya, semakin panjang masa simpan yang diperlukan sebelum tanam.';
    $varietasNote  = 'Apa pun label musim panennya, umbi yang dijual sebagai Benih Raya, Apitan, atau Labuhan tetap merupakan <strong>varietas Tajuk</strong> (terdaftar Kementan No. 0045/8.BwM/DKNGK/2016). Perbedaan label hanya menandai waktu panen dan kesiapan dormansi umbi.';
    $catatanMP     = 'Raya, Apitan, dan Labuhan adalah penanda musim panen, bukan varietas resmi. Tanyakan langsung ke Bawang Gemuk mengenai label musim panen yang sedang tersedia agar kebutuhan masa simpan dan jadwal tanam dapat disesuaikan.';

    $faqs = [
        ['question' => 'Apa itu bawang merah varietas Tajuk?', 'answer' => 'Tajuk merupakan varietas bawang merah yang memiliki deskripsi resmi dalam Keputusan Menteri Pertanian Nomor 045/Kpts/SR.120/D.2.7/5/2016. Varietas ini berasal dari introduksi Thailand melalui seleksi positif.'],
        ['question' => 'Bagaimana ciri fisik umbi Tajuk?', 'answer' => 'Berdasarkan deskripsi resmi varietas, umbi Tajuk berbentuk bulat dan berwarna merah muda. Berat per umbi tercatat sekitar 5–12 gram, dengan jumlah umbi sekitar 5–15 per rumpun.'],
        ['question' => 'Berapa umur panen bawang merah Tajuk?', 'answer' => 'Deskripsi varietas mencatat umur panen sekitar 52–59 hari setelah tanam, dengan kriteria sekitar 80% bagian daun atau batang telah melemas. Kondisi lingkungan dan teknik budidaya dapat memengaruhi waktu panen aktual.'],
        ['question' => 'Berapa potensi hasil varietas Tajuk?', 'answer' => 'Deskripsi resmi varietas mencantumkan potensi hasil sekitar 12–16 ton per hektare. Angka ini merupakan data deskripsi varietas, bukan jaminan hasil panen pada setiap lahan.'],
        ['question' => 'Apakah Tajuk cocok ditanam pada musim hujan?', 'answer' => 'Dalam deskripsi varietas, Tajuk disebut mampu beradaptasi dengan baik pada musim kemarau dan cukup tahan terhadap hujan. Namun, kesesuaian penanaman tetap perlu mempertimbangkan kondisi lahan, drainase, cuaca, dan pengelolaan tanaman.'],
        ['question' => 'Berapa lama umbi Tajuk dapat disimpan?', 'answer' => 'Deskripsi varietas mencatat daya simpan sekitar 3–4 bulan setelah panen pada suhu 27–30°C. Lama penyimpanan aktual dapat dipengaruhi tingkat kematangan, kondisi umbi, proses pengeringan, dan lingkungan penyimpanan.'],
        ['question' => 'Apa itu Benih Raya, Apitan, dan Labuhan pada Tajuk?', 'answer' => 'Raya, Apitan, dan Labuhan bukan nama varietas, melainkan istilah pedagang benih di Nganjuk untuk menandai musim panen umbi Tajuk. Raya = panen raya Agustus–September (±4 bulan simpan, siap tanam). Apitan = musim peralihan September–Oktober. Labuhan = musim hujan November–Januari (L1, L2, L3 menandai urutan panen). Semua tetap varietas Tajuk, hanya waktu panen dan masa dormansinya berbeda.'],
        ['question' => 'Apakah Tajuk cocok untuk bawang goreng?', 'answer' => 'Deskripsi resmi varietas menyebutkan Tajuk memiliki aroma yang tajam dan sesuai sebagai bahan baku bawang goreng.'],
        ['question' => 'Apakah benih Tajuk Bawang Gemuk sudah pasti bersertifikat?', 'answer' => 'Pendaftaran varietas Tajuk dalam SK Kementerian Pertanian tidak otomatis membuktikan bahwa setiap stok benih yang dijual telah bersertifikat. Untuk mengetahui status stok yang tersedia, tanyakan langsung kepada Bawang Gemuk mengenai asal benih dan dokumen atau label yang menyertainya.'],
        ['question' => 'Bagaimana mengetahui ketersediaan benih Tajuk?', 'answer' => 'Hubungi Bawang Gemuk secara langsung untuk menanyakan ketersediaan stok, ukuran umbi, kondisi benih, label musim panen (Raya/Apitan/Labuhan), harga, dan informasi produk terbaru.'],
    ];

    $referensiIntro = 'Informasi varietas Tajuk dirujuk dari dokumen pendaftaran varietas Kementerian Pertanian dan publikasi lembaga penelitian pertanian. Penjelasan istilah Raya, Apitan, dan Labuhan dirujuk dari penelitian akademik dan pemberitaan mengenai pola tanam bawang merah di Nganjuk.';

    $refs = [
        ['kategori' => 'Referensi Utama', 'title' => 'Keputusan Menteri Pertanian tentang Tajuk', 'description' => 'Dokumen resmi pendaftaran dan deskripsi varietas bawang merah Tajuk. Cari "Tajuk" di portal benih Kementerian Pertanian.', 'url' => 'https://benih.pertanian.go.id/', 'cta' => 'Buka portal benih'],
        ['kategori' => 'Publikasi BRMP', 'title' => 'Bawang Merah Tajuk Disiapkan Jadi Benih Unggulan', 'description' => 'Publikasi BRMP Maluku mengenai pengembangan Tajuk sebagai sumber benih dan proses pengujian serta sertifikasi benih.', 'url' => 'https://maluku.brmp.pertanian.go.id/index.php/berita/bawang-merah-tajuk-disiapkan-jadi-benih-unggulan-brmp-maluku', 'cta' => 'Baca publikasi'],
        ['kategori' => 'Buku Panduan', 'title' => 'SOP Budidaya Bawang Merah', 'description' => 'Panduan umum persiapan benih, lahan, penanaman, pemeliharaan, panen, dan pascapanen bawang merah.', 'url' => 'https://hortikultura.pertanian.go.id/wp-content/uploads/2021/03/SOP-Budidaya-Bawang-Merah-Umbi.pdf', 'cta' => 'Baca dokumen PDF'],
        ['kategori' => 'Mutu Benih', 'title' => 'Sortasi untuk Menghasilkan Benih Bermutu', 'description' => 'Informasi dari BRMP Sayuran mengenai kegiatan sortasi dalam penanganan benih bawang merah.', 'url' => 'https://sayuran.brmp.pertanian.go.id/berita/sortasi-untuk-menghasilkan-benih-bawang-merah-bermutu', 'cta' => 'Baca publikasi'],
        ['kategori' => 'Penelitian Akademik', 'title' => 'Pola Tanam Bawang Merah di Nganjuk', 'description' => 'Telusuri penelitian mengenai musim tanam bawang merah di Nganjuk melalui Google Scholar. Kata kunci: "pola tanam bawang merah Nganjuk".', 'url' => 'https://scholar.google.com/scholar?q=pola+tanam+bawang+merah+nganjuk', 'cta' => 'Cari penelitian'],
        ['kategori' => 'Pemberitaan', 'title' => 'Istilah "Labuhan Kedua" di Nganjuk', 'description' => 'Pemberitaan mengenai penyebutan "labuhan kedua" oleh petani Nganjuk sebagai penanda musim tanam bawang merah.', 'url' => 'https://jatim.tribunnews.com/2018/05/12/emil-dardak-sebut-labuhan-kedua-tidak-disarankan-untuk-tanam-bawang-merah', 'cta' => 'Baca berita'],
    ];

    $otherSeeds = [
        ['name' => 'Bima Brebes', 'description' => 'Kenali informasi benih bawang merah Bima Brebes.', 'image' => 'Images/benih/bima-brebes.jpg', 'route' => 'education.variety.bima-brebes'],
        ['name' => 'Bauji', 'description' => 'Kenali karakteristik dan informasi benih Bauji.', 'image' => 'Images/benih/bauji.jpg', 'route' => 'education.variety.bauji'],
        ['name' => 'Batu Ijo', 'description' => 'Pelajari informasi dasar benih Batu Ijo.', 'image' => 'Images/benih/batu-ijo.jpg', 'route' => 'education.variety.batu-ijo'],
        ['name' => 'Trisula', 'description' => 'Temukan informasi pengenalan benih Trisula.', 'image' => 'Images/benih/trisula.jpg', 'route' => 'education.variety.trisula'],
    ];

    $catatanExtra = 'label musim panen,';
    $ctaExtra     = 'label musim panen (Raya/Apitan/Labuhan),';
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
    @include('pages.education._partials.faq', ['seed' => $seed, 'faqs' => $faqs, 'faqIntro' => 'Informasi yang sering ditanyakan mengenai karakteristik, budidaya, label musim panen, dan penyimpanan varietas Tajuk.'])
    @include('pages.education._partials.referensi', ['seed' => $seed, 'refs' => $refs, 'intro' => $referensiIntro])
    @include('pages.education._partials.benih-lainnya', ['items' => $otherSeeds])
    @include('pages.education._partials.catatan-bg', ['seed' => $seed, 'extra' => $catatanExtra])
    @include('pages.education._partials.cta', ['seed' => $seed, 'extra' => $ctaExtra])
    @include('pages.education._partials.navigasi-bawah')

</div>

@endsection
