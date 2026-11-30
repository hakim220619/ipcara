<?php

/**
 * Soal pre-test: 11 kewaspadaan standar × 5 soal (2 pengetahuan + 3 keterampilan) = 55 soal.
 * Soal keterampilan berbentuk kasus/situasi tindakan.
 *
 * Topik dicocokkan berdasarkan kode; topik yang belum ada dibuat (belum dipublikasikan sampai materinya tersedia).
 * Format soal: [dimensi, teks soal, pilihan A–D, kunci A–D].
 */
return [
    [
        'code' => 'PPI-02',
        'title' => 'Hand Hygiene',
        'description' => 'Kebersihan tangan: lima momen, cuci tangan dengan sabun dan air, serta handrub berbasis alkohol.',
        'questions' => [
            ['pengetahuan', 'Berapa lama waktu yang dianjurkan untuk melakukan cuci tangan menggunakan sabun dan air?', ['10–20 detik', '20–30 detik', '40–60 detik', '60–90 detik'], 'C'],
            ['pengetahuan', 'Berapa lama waktu yang dianjurkan untuk melakukan handrub berbasis alkohol?', ['5–10 detik', '20–30 detik', '40–60 detik', '60–90 detik'], 'B'],
            ['keterampilan', 'Setelah memeriksa pasien, tangan petugas terlihat tidak kotor. Tindakan yang tepat sebelum berpindah ke pasien berikutnya adalah ...', ['Langsung memakai sarung tangan baru', 'Melakukan handrub', 'Mencuci tangan hanya dengan air', 'Mengelap tangan dengan kain'], 'B'],
            ['keterampilan', 'Petugas akan melakukan tindakan yang memerlukan kontak langsung dengan pasien. Sebelum tindakan, petugas seharusnya ...', ['Melakukan kebersihan tangan sesuai indikasi', 'Langsung menggunakan APD tanpa kebersihan tangan', 'Hanya menggunakan masker', 'Menunggu tangan terlihat kotor'], 'A'],
            ['keterampilan', 'Saat melakukan cuci tangan, petugas harus menggosok seluruh permukaan tangan termasuk sela-sela jari. Tujuannya adalah ...', ['Mengeringkan tangan', 'Membersihkan seluruh permukaan tangan', 'Mengurangi penggunaan sabun', 'Mempercepat tindakan'], 'B'],
        ],
    ],
    [
        'code' => 'PPI-03',
        'title' => 'Penggunaan APD',
        'description' => 'Alat pelindung diri: pemilihan berdasarkan risiko pajanan, pemakaian, dan pelepasan.',
        'questions' => [
            ['pengetahuan', 'Tujuan utama penggunaan APD dalam PPI adalah ...', ['Mengurangi waktu pelayanan', 'Melindungi petugas dan pasien dari risiko pajanan', 'Menggantikan kebersihan tangan', 'Membuat petugas lebih nyaman'], 'B'],
            ['pengetahuan', 'Pemilihan APD terutama didasarkan pada ...', ['Usia petugas', 'Warna APD', 'Risiko pajanan selama tindakan', 'Lama bekerja'], 'C'],
            ['keterampilan', 'Petugas akan melakukan tindakan yang berisiko terkena percikan cairan tubuh. Tindakan yang tepat adalah ...', ['Menggunakan APD sesuai risiko pajanan', 'Tidak menggunakan APD', 'Hanya menggunakan sepatu', 'Hanya mencuci tangan setelah tindakan'], 'A'],
            ['keterampilan', 'Setelah selesai melakukan tindakan, petugas akan melepas APD. Prinsip yang harus diperhatikan adalah ...', ['Melepas APD sembarangan', 'Melepas APD dengan cara yang mencegah kontaminasi', 'Menyimpan APD bekas untuk pasien berikutnya', 'Menyentuh bagian luar APD sebanyak mungkin'], 'B'],
            ['keterampilan', 'Sarung tangan petugas telah digunakan untuk menangani pasien. Setelah tindakan selesai, petugas seharusnya ...', ['Mencuci sarung tangan untuk digunakan kembali', 'Melepas sarung tangan dengan benar dan melakukan kebersihan tangan', 'Menyimpan sarung tangan', 'Menggunakan sarung tangan yang sama untuk pasien lain'], 'B'],
        ],
    ],
    [
        'code' => 'PPI-06',
        'title' => 'Pengelolaan Peralatan Perawatan Pasien',
        'description' => 'Dekontaminasi dan pengelolaan peralatan perawatan pasien sebelum digunakan kembali.',
        'questions' => [
            ['pengetahuan', 'Tujuan dekontaminasi peralatan perawatan pasien adalah ...', ['Membuat alat terlihat baru', 'Mengurangi atau menghilangkan kontaminasi', 'Mengurangi jumlah alat', 'Mempercepat pelayanan'], 'B'],
            ['pengetahuan', 'Pengelolaan peralatan perawatan pasien merupakan bagian dari upaya ...', ['Pencegahan dan pengendalian infeksi', 'Administrasi pasien', 'Promosi rumah sakit', 'Pengaturan jadwal petugas'], 'A'],
            ['keterampilan', 'Setelah digunakan pada pasien, alat perawatan pasien akan digunakan kembali. Tindakan petugas adalah ...', ['Langsung digunakan pada pasien lain', 'Melakukan pengelolaan/dekontaminasi sesuai prosedur', 'Menyimpan alat tanpa tindakan', 'Membersihkan hanya jika terlihat kotor'], 'B'],
            ['keterampilan', 'Petugas menemukan peralatan yang telah digunakan dan berpotensi terkontaminasi. Petugas sebaiknya ...', ['Menangani sesuai prosedur dekontaminasi', 'Meletakkannya di sembarang tempat', 'Memberikannya langsung kepada pasien lain', 'Membilas sekilas tanpa prosedur'], 'A'],
            ['keterampilan', 'Sebelum menggunakan kembali alat perawatan pasien, petugas perlu memastikan bahwa alat tersebut ...', ['Hanya memiliki warna yang baik', 'Telah melalui proses pengelolaan yang sesuai', 'Berada di dekat pasien', 'Tidak perlu dibersihkan'], 'B'],
        ],
    ],
    [
        'code' => 'PPI-07',
        'title' => 'Pengendalian Lingkungan',
        'description' => 'Menjaga kebersihan lingkungan pelayanan dan penanganan permukaan yang terkontaminasi.',
        'questions' => [
            ['pengetahuan', 'Pengendalian lingkungan dalam PPI bertujuan untuk ...', ['Menjaga lingkungan tetap mendukung pencegahan infeksi', 'Mengurangi jumlah pasien', 'Mengurangi jumlah petugas', 'Mengubah jadwal pelayanan'], 'A'],
            ['pengetahuan', 'Salah satu bagian dari pengendalian lingkungan adalah menjaga ...', ['Kebersihan lingkungan pelayanan', 'Warna pakaian petugas', 'Jumlah pengunjung', 'Jadwal makan pasien'], 'A'],
            ['keterampilan', 'Petugas menemukan permukaan lingkungan pelayanan yang terkena cairan tubuh. Tindakan yang tepat adalah ...', ['Membiarkannya hingga kering', 'Membersihkan dan melakukan pengelolaan sesuai prosedur', 'Menutupinya dengan kain', 'Memindahkan pasien tanpa membersihkan'], 'B'],
            ['keterampilan', 'Petugas bertanggung jawab menjaga kebersihan lingkungan ruang perawatan. Tindakan yang tepat adalah ...', ['Melakukan pembersihan sesuai prosedur', 'Membersihkan hanya saat ada pemeriksaan', 'Menunggu pasien membersihkan', 'Tidak perlu melakukan pembersihan'], 'A'],
            ['keterampilan', 'Saat melakukan pembersihan lingkungan, petugas harus memperhatikan ...', ['Prosedur pengendalian infeksi yang berlaku', 'Kecepatan saja', 'Jumlah orang di ruangan saja', 'Warna alat pembersih'], 'A'],
        ],
    ],
    [
        'code' => 'PPI-05',
        'title' => 'Pengelolaan Limbah',
        'description' => 'Pemilahan limbah pelayanan kesehatan dan penanganan benda tajam.',
        'questions' => [
            ['pengetahuan', 'Limbah benda tajam harus dikelola secara khusus karena dapat menyebabkan ...', ['Cedera dan pajanan infeksi', 'Kelelahan', 'Gangguan administrasi', 'Keterlambatan pelayanan'], 'A'],
            ['pengetahuan', 'Limbah dalam pelayanan kesehatan harus dipisahkan berdasarkan ...', ['Jenis limbah', 'Usia pasien', 'Lama rawat pasien', 'Nama petugas'], 'A'],
            ['keterampilan', 'Setelah menggunakan jarum suntik, tindakan yang tepat adalah ...', ['Membuangnya ke tempat sampah biasa', 'Memasukkannya ke wadah khusus benda tajam', 'Meletakkannya di meja', 'Memberikannya kepada pasien'], 'B'],
            ['keterampilan', 'Petugas menemukan limbah medis yang tercampur dengan limbah lainnya. Tindakan yang tepat adalah ...', ['Mengikuti prosedur pemilahan limbah', 'Membiarkannya', 'Membakar sendiri', 'Membuangnya ke saluran air'], 'A'],
            ['keterampilan', 'Setelah menggunakan benda tajam, petugas harus segera ...', ['Meletakkannya di saku', 'Membuangnya pada wadah benda tajam yang sesuai', 'Membawanya ke ruangan lain', 'Menutupinya dengan kain'], 'B'],
        ],
    ],
    [
        'code' => 'PPI-08',
        'title' => 'Pengelolaan Linen',
        'description' => 'Penanganan dan pemindahan linen kotor untuk mencegah penyebaran kontaminasi.',
        'questions' => [
            ['pengetahuan', 'Pengelolaan linen dalam PPI bertujuan untuk mencegah ...', ['Penyebaran kontaminasi/infeksi', 'Kekurangan tempat tidur', 'Keterlambatan administrasi', 'Kesalahan identitas'], 'A'],
            ['pengetahuan', 'Linen yang telah digunakan pasien harus ...', ['Dikelola sesuai prosedur', 'Dicampur dengan linen bersih', 'Diletakkan di lantai', 'Dibawa pulang'], 'A'],
            ['keterampilan', 'Petugas menemukan linen kotor setelah pasien selesai dirawat. Tindakan yang tepat adalah ...', ['Menangani linen sesuai prosedur pengelolaan linen', 'Mengibaskannya di ruangan', 'Meletakkannya bersama linen bersih', 'Menaruhnya di lantai'], 'A'],
            ['keterampilan', 'Saat menangani linen yang berpotensi terkontaminasi, petugas harus ...', ['Mengikuti prosedur PPI yang berlaku', 'Mengibaskan linen', 'Membawanya tanpa memperhatikan kontaminasi', 'Mencampurkannya dengan linen bersih'], 'A'],
            ['keterampilan', 'Linen kotor akan dipindahkan dari ruang pasien. Tindakan yang tepat adalah ...', ['Mengelola dan memindahkan sesuai prosedur untuk mencegah penyebaran kontaminasi', 'Mengguncangkan linen terlebih dahulu', 'Menaruhnya di sembarang tempat', 'Mencampurkannya dengan linen bersih'], 'A'],
        ],
    ],
    [
        'code' => 'PPI-09',
        'title' => 'Perlindungan Kesehatan Petugas',
        'description' => 'Pencegahan dan penanganan pajanan infeksi pada petugas kesehatan.',
        'questions' => [
            ['pengetahuan', 'Perlindungan kesehatan petugas dalam PPI bertujuan untuk ...', ['Mengurangi risiko pajanan terhadap infeksi', 'Mengurangi jumlah pasien', 'Mengurangi jam kerja', 'Mengurangi penggunaan APD'], 'A'],
            ['pengetahuan', 'Salah satu hal yang perlu diperhatikan dalam perlindungan petugas adalah ...', ['Risiko pajanan saat bekerja', 'Warna seragam', 'Tempat tinggal pasien', 'Jenis makanan pasien'], 'A'],
            ['keterampilan', 'Petugas mengalami pajanan terhadap bahan yang berpotensi infeksius saat bekerja. Tindakan yang tepat adalah ...', ['Mengikuti prosedur penanganan pajanan', 'Menyembunyikannya', 'Melanjutkan pekerjaan tanpa tindakan', 'Menunggu sampai muncul gejala'], 'A'],
            ['keterampilan', 'Saat mengalami kecelakaan kerja yang berpotensi menyebabkan pajanan infeksi, petugas harus ...', ['Segera melakukan penanganan sesuai prosedur', 'Mengabaikannya', 'Pulang tanpa melapor', 'Melanjutkan pekerjaan'], 'A'],
            ['keterampilan', 'Petugas mengalami pajanan bahan infeksius. Setelah pertolongan awal, tindakan selanjutnya adalah ...', ['Mengikuti mekanisme pelaporan dan penanganan pajanan', 'Mengabaikan kejadian', 'Membuang alat bukti', 'Tidak memberi tahu siapa pun'], 'A'],
        ],
    ],
    [
        'code' => 'PPI-10',
        'title' => 'Penempatan Pasien',
        'description' => 'Penempatan pasien berdasarkan risiko penularan infeksi.',
        'questions' => [
            ['pengetahuan', 'Tujuan penempatan pasien dalam PPI adalah ...', ['Membantu mencegah penyebaran infeksi', 'Mempercepat administrasi', 'Mengurangi jumlah ruangan', 'Mengurangi jumlah petugas'], 'A'],
            ['pengetahuan', 'Penempatan pasien perlu mempertimbangkan ...', ['Risiko penularan infeksi', 'Warna pakaian pasien', 'Jenis makanan pasien', 'Lama pasien berada di rumah sakit'], 'A'],
            ['keterampilan', 'Pasien memiliki kondisi yang memerlukan perhatian terhadap risiko penularan. Petugas sebaiknya ...', ['Menempatkan pasien sesuai pertimbangan risiko penularan', 'Menempatkan pasien sembarang', 'Menyatukan dengan semua pasien', 'Tidak memperhatikan kondisi pasien'], 'A'],
            ['keterampilan', 'Saat menentukan lokasi perawatan pasien, petugas perlu mempertimbangkan ...', ['Risiko penularan dan kebutuhan pasien', 'Hanya jarak dari nurse station', 'Warna ruangan', 'Jumlah keluarga pasien'], 'A'],
            ['keterampilan', 'Jika kondisi pasien berpotensi meningkatkan risiko penularan, tindakan petugas adalah ...', ['Mengikuti ketentuan penempatan pasien sesuai risiko', 'Membiarkan pasien tanpa pertimbangan', 'Memindahkan pasien tanpa prosedur', 'Menyatukan dengan pasien lain tanpa pertimbangan'], 'A'],
        ],
    ],
    [
        'code' => 'PPI-04',
        'title' => 'Etika Batuk',
        'description' => 'Etika batuk dan kebersihan pernapasan untuk mencegah penyebaran droplet.',
        'questions' => [
            ['pengetahuan', 'Tujuan etika batuk dan kebersihan pernapasan adalah ...', ['Mencegah penyebaran droplet/sekret pernapasan', 'Mengurangi penggunaan masker', 'Mengurangi waktu pelayanan', 'Mengurangi jumlah pasien'], 'A'],
            ['pengetahuan', 'Saat batuk atau bersin, seseorang perlu menutup ...', ['Mulut dan hidung', 'Mata', 'Telinga', 'Rambut'], 'A'],
            ['keterampilan', 'Pasien tiba-tiba batuk saat berada di ruang pelayanan. Petugas sebaiknya mengarahkan pasien untuk ...', ['Menerapkan etika batuk dan kebersihan pernapasan', 'Membuka masker', 'Batuk ke arah orang lain', 'Tidak melakukan apa-apa'], 'A'],
            ['keterampilan', 'Pasien batuk dan tidak memiliki tisu. Tindakan yang tepat adalah ...', ['Menggunakan etika batuk yang sesuai untuk menutup mulut dan hidung', 'Batuk terbuka', 'Mengarahkan batuk ke pasien lain', 'Membiarkan sekret terbuka'], 'A'],
            ['keterampilan', 'Setelah kontak dengan sekret pernapasan pasien, petugas harus ...', ['Melakukan kebersihan tangan sesuai indikasi', 'Langsung menyentuh pasien lain', 'Mengabaikan sekret', 'Menyimpan tisu bekas'], 'A'],
        ],
    ],
    [
        'code' => 'PPI-11',
        'title' => 'Praktik Penyuntikan yang Aman',
        'description' => 'Prinsip penyuntikan aman serta penanganan alat suntik setelah digunakan.',
        'questions' => [
            ['pengetahuan', 'Tujuan utama praktik penyuntikan aman adalah ...', ['Mencegah penularan infeksi', 'Mempercepat penyuntikan', 'Mengurangi penggunaan alat', 'Mengurangi waktu pelayanan'], 'A'],
            ['pengetahuan', 'Praktik penyuntikan yang aman merupakan bagian dari ...', ['Pencegahan dan pengendalian infeksi', 'Administrasi', 'Manajemen ruangan', 'Pengelolaan pasien pulang'], 'A'],
            ['keterampilan', 'Sebelum melakukan penyuntikan, petugas harus ...', ['Menerapkan prinsip praktik penyuntikan aman', 'Menggunakan alat tanpa memperhatikan prosedur', 'Menggunakan alat yang telah dipakai', 'Mengabaikan kebersihan'], 'A'],
            ['keterampilan', 'Setelah menggunakan alat suntik, petugas harus ...', ['Menangani dan membuangnya sesuai prosedur keselamatan', 'Meletakkannya di meja', 'Menggunakannya kembali', 'Memberikannya kepada pasien lain'], 'A'],
            ['keterampilan', 'Petugas akan melakukan tindakan penyuntikan kepada pasien. Tindakan yang tepat adalah ...', ['Mengikuti prosedur penyuntikan aman untuk mencegah infeksi', 'Menggunakan peralatan secara bergantian', 'Mengabaikan kebersihan', 'Menggunakan alat bekas'], 'A'],
        ],
    ],
    [
        'code' => 'PPI-12',
        'title' => 'Pungsi Lumbal yang Aman',
        'description' => 'Penerapan prinsip PPI dan teknik aseptik pada tindakan pungsi lumbal.',
        'questions' => [
            ['pengetahuan', 'Pungsi lumbal yang aman perlu menerapkan prinsip ...', ['Pencegahan dan pengendalian infeksi', 'Penghematan alat', 'Pengurangan waktu tindakan', 'Pengurangan jumlah petugas'], 'A'],
            ['pengetahuan', 'Tujuan penerapan prinsip PPI pada pungsi lumbal adalah ...', ['Mengurangi risiko infeksi', 'Mempercepat tindakan', 'Mengurangi jumlah alat', 'Mengurangi waktu observasi'], 'A'],
            ['keterampilan', 'Sebelum melakukan pungsi lumbal, petugas harus ...', ['Mempersiapkan tindakan sesuai prosedur PPI', 'Langsung melakukan tindakan', 'Mengabaikan kebersihan tangan', 'Menggunakan alat yang tidak sesuai'], 'A'],
            ['keterampilan', 'Dalam melakukan pungsi lumbal, petugas harus memperhatikan ...', ['Teknik aseptik dan prinsip pencegahan infeksi', 'Kecepatan saja', 'Jumlah petugas saja', 'Warna alat'], 'A'],
            ['keterampilan', 'Setelah selesai melakukan pungsi lumbal, petugas harus ...', ['Menangani alat dan limbah sesuai prosedur PPI', 'Meninggalkan alat', 'Meletakkan alat di sembarang tempat', 'Menggunakan kembali alat sekali pakai'], 'A'],
        ],
    ],
];
