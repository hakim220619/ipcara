<?php

/**
 * Instrumen pre-test & post-test SERUNI-IPC (dokumen "Soal Pretest Posttest SERUNI-IPC"):
 *  - Bagian I  : 25 soal pengetahuan PPI, tiap benar 4 poin (skor 0–100).
 *  - Bagian II : 34 butir sikap ASPS (Xiong et al., 2017), skala 1–5; Dimensi 3 (butir 14–21) diskor terbalik.
 *
 * Pengetahuan: [teks, pilihan A–D, kunci, modul] — modul pertama = topik utama, sisanya modul tambahan
 * (dokumen "Alur Pembelajaran Adaptif": soal No. 16 dipetakan ke M9 dan M13).
 * Sikap: [teks, dimensi, terbalik?].
 */
return [
    'pengetahuan' => [
        // A. Rantai Infeksi & Prinsip Dasar Pengendalian Infeksi (No. 1–5)
        ['Urutan manakah yang tepat untuk menggambarkan enam mata rantai dalam rantai infeksi?', [
            'Agen infeksius → Reservoir → Pintu keluar → Cara penularan → Pintu masuk → Pejamu rentan',
            'Pejamu rentan → Pintu masuk → Reservoir → Cara penularan → Pintu keluar → Agen infeksius',
            'Reservoir → Agen infeksius → Pintu masuk → Cara penularan → Pintu keluar → Pejamu rentan',
            'Agen infeksius → Pintu keluar → Reservoir → Pintu masuk → Cara penularan → Pejamu rentan',
        ], 'A', ['M1']],
        ['Apa intervensi tunggal yang paling efektif untuk memutus rantai infeksi pada mata rantai/cara penularan di lingkungan klinik?', [
            'Memberikan antibiotik profilaksis kepada semua pasien rawat inap',
            'Melakukan kebersihan tangan yang tepat pada momen yang direkomendasikan',
            'Melakukan fumigasi bangsal rumah sakit setiap minggu',
            'Membatasi semua kunjungan keluarga ke rumah sakit',
        ], 'B', ['M2']],
        ['Infeksi saluran kemih yang muncul 72 jam setelah pemasangan kateter urine pada pasien rawat inap diklasifikasikan sebagai:', [
            'Infeksi didapat dari komunitas (community-acquired)',
            'Infeksi terkait layanan kesehatan (Healthcare-Associated Infection / HAIs)',
            'Kolonisasi endogen tanpa infeksi',
            'Infeksi kongenital',
        ], 'B', ['M1']],
        ['Karakteristik mikroorganisme manakah yang merujuk pada kemampuannya menyebabkan penyakit berat pada pejamu yang rentan?', [
            'Kolonisasi',
            'Virulensi',
            'Keseimbangan flora normal',
            'Asepsis',
        ], 'B', ['M1']],
        ['Apa perbedaan mendasar antara teknik bersih dan teknik steril?', [
            'Teknik bersih memusnahkan seluruh mikroorganisme termasuk spora, sedangkan teknik steril hanya menguranginya.',
            'Teknik bersih mengurangi jumlah dan penularan patogen, sedangkan teknik steril memusnahkan seluruh mikroorganisme dan spora dari suatu objek atau area.',
            'Teknik bersih hanya digunakan di kamar operasi, sedangkan teknik steril digunakan di poliklinik rawat jalan.',
            'Tidak ada perbedaan antara teknik bersih dan teknik steril.',
        ], 'B', ['M1']],

        // B. Hand Hygiene / Kebersihan Tangan (No. 6–10)
        ['Manakah di antara berikut ini yang BUKAN termasuk dalam “5 Momen Kebersihan Tangan” menurut WHO?', [
            'Sebelum menyentuh pasien',
            'Sebelum melakukan prosedur bersih/aseptik',
            'Setelah menyentuh lingkungan sekitar pasien',
            'Sebelum memasuki area parkir rumah sakit',
        ], 'D', ['M2']],
        ['Saat merawat pasien dengan infeksi Clostridioides difficile yang terkonfirmasi, tahap kebersihan tangan manakah yang wajib dilakukan setelah melepas sarung tangan?', [
            'Handrub berbasis alkohol selama 15 detik',
            'Mencuci tangan dengan sabun dan air mengalir',
            'Menyeka tangan dengan handuk steril kering',
            'Mengoleskan lotion tangan saja',
        ], 'B', ['M2']],
        ['Berapa lama waktu mencuci tangan dengan menggunakan cairan antiseptik berbasis alkohol (handrub)?', [
            '5–10 detik',
            '20–30 detik hingga tangan benar-benar kering',
            '60–90 detik',
            '2 menit',
        ], 'B', ['M2']],
        ['Mengapa mahasiswa keperawatan harus menghindari penggunaan kuku palsu atau cat kuku selama praktik klinik?', [
            'Mengganggu pembacaan oksimeter nadi pada jari mahasiswa',
            'Menjadi tempat berkumpulnya konsentrasi patogen yang lebih tinggi dan menghambat efektivitas kebersihan tangan',
            'Menyebabkan reaksi alergi terhadap cairan handrub berbasis alkohol',
            'Meningkatkan listrik statis di dekat monitor pasien',
        ], 'B', ['M2']],
        ['Setelah mencuci tangan dengan sabun dan air mengalir pada keran manual, bagaimana cara yang benar untuk mematikan keran?', [
            'Menggunakan tangan bersih secara langsung',
            'Menggunakan tisu sekali pakai yang bersih untuk menutup keran',
            'Menggunakan lengan baju seragam',
            'Membiarkan air tetap mengalir untuk pengguna berikutnya',
        ], 'B', ['M2']],

        // C. Alat Pelindung Diri (APD) (No. 11–15)
        ['Prosedur manakah yang secara ketat memerlukan penggunaan sarung tangan steril dibandingkan sarung tangan pemeriksaan bersih/non-steril?', [
            'Mengukur suhu tubuh aksila',
            'Melakukan pemasangan kateter urine atau perawatan luka steril',
            'Menyuapi pasien yang membutuhkan bantuan',
            'Mengganti seprai tempat tidur yang kotor',
        ], 'B', ['M3']],
        ['Saat memakai sarung tangan steril, tangan kanan Anda yang sudah bersarung tangan tidak sengaja menyentuh kulit pergelangan tangan kiri yang belum menggunakan sarung tangan. Apa yang harus Anda lakukan?', [
            'Melanjutkan prosedur karena hanya sentuhan singkat',
            'Mencuci sarung tangan dengan alkohol dan melanjutkan tindakan',
            'Melepas sarung tangan yang terkontaminasi, melakukan kebersihan tangan, dan memakai sepasang sarung tangan steril yang baru',
            'Menarik lengan baju untuk menutupi pergelangan tangan',
        ], 'C', ['M3']],
        ['Bagian manakah dari gaun steril yang dianggap terkontaminasi setelah digunakan?', [
            'Area dada bagian depan mulai dari bahu hingga batas pinggang',
            'Lengan gaun mulai dari dua inci di atas siku hingga lengan pergelangan tangan',
            'Bagian belakang gaun serta seluruh area di bawah batas pinggang',
            'Panel depan gaun yang steril',
        ], 'C', ['M3']],
        ['Manakah urutan pelepasan APD saat keluar dari ruang isolasi pasien untuk mencegah kontaminasi diri yang benar?', [
            'Masker → Gaun → Pelindung mata → Sarung tangan',
            'Sarung tangan → Face shield → Gaun → Masker/Respirator',
            'Gaun → Sarung tangan → Masker → Pelindung mata',
            'Pelindung mata → Masker → Sarung tangan → Gaun',
        ], 'B', ['M3']],
        ['Kapan masker N95 diperlukan sebagai pengganti masker bedah?', [
            'Saat merawat pasien dengan influenza musiman',
            'Saat memasuki ruangan pasien yang dicurigai atau terkonfirmasi tuberkulosis paru',
            'Selama tindakan pengukuran tekanan darah rutin',
            'Saat mengganti linen rumah sakit yang bersih',
        ], 'B', ['M3']],

        // D. Kewaspadaan Standar & Kewaspadaan Transmisi (No. 16–20)
        ['Seorang pasien dirawat dengan tuberkulosis paru aktif. Merupakan jenis kewaspadaan transmisi apa dan ruangan manakah yang diindikasikan untuk pasien tersebut?', [
            'Kewaspadaan kontak di bangsal standar multi-tempat tidur',
            'Kewaspadaan udara (Airborne) di Ruang Isolasi Infeksi Airborne (AIIR) bertekanan negatif',
            'Kewaspadaan droplet dengan pintu dibiarkan terbuka lebar',
            'Lingkungan protektif dengan tekanan positif',
        ], 'B', ['M13', 'M9']],
        ['Kewaspadaan apakah yang diperlukan saat merawat pasien yang terkolonisasi atau terinfeksi Methicillin-Resistant Staphylococcus aureus (MRSA) atau infeksi bakteri yang disebabkan oleh Staphylococcus aureus pada luka yang mengeluarkan cairan?', [
            'Kewaspadaan kontak ditambah prinsip kewaspadaan standar (menggunakan APD gaun dan sarung tangan saat memasuki ruangan)',
            'Kewaspadaan udara saja',
            'Tidak diperlukan kewaspadaan khusus',
            'Respirator N95 tanpa sarung tangan',
        ], 'A', ['M13']],
        ['Kewaspadaan droplet dirancang untuk mencegah penularan patogen yang menyebar melalui percikan pernapasan besar (> 5 mikron) saat batuk atau bersin. Dalam jarak berapakah droplet ini biasanya menyebar?', [
            'Hingga 1–2 meter (3–6 kaki)',
            'Hingga 15 meter melintasi koridor',
            'Melalui saluran AC sentral antar lantai',
            'Hanya melalui kontak langsung kulit ke kulit',
        ], 'A', ['M13']],
        ['Pasien onkologi yang menjalani transplantasi sel memerlukan “Lingkungan Protektif” (isolasi). Karakteristik tekanan udara apa yang harus dimiliki ruangan ini?', [
            'Tekanan udara negatif relatif terhadap koridor',
            'Tekanan udara positif dengan filtrasi HEPA',
            'Tekanan udara netral dengan jendela terbuka',
            'Udara bangsal yang disirkulasi ulang tanpa filter',
        ], 'B', ['M9']],
        ['Pernyataan manakah yang paling tepat mencerminkan prinsip dari kewaspadaan standar?', [
            'Terapkan kewaspadaan hanya setelah hasil kultur laboratorium mengonfirmasi adanya infeksi',
            'Perlakukan darah dan seluruh zat tubuh yang lembap (kecuali keringat) dari setiap pasien sebagai bahan yang berpotensi menular',
            'Gunakan sarung tangan ganda untuk setiap interaksi dengan pasien',
            'Isolasi setiap pasien rawat inap di kamar tunggal',
        ], 'B', ['M1']],

        // E. Penanganan Benda Tajam, Sterilisasi & Limbah Medis (No. 21–25)
        ['Apa tindakan langsung yang paling aman setelah memberikan suntikan subkutan menggunakan spuit sekali pakai?', [
            'Menutup kembali jarum dengan dua tangan sebelum berjalan ke tempat pembuangan',
            'Membuang jarum tanpa ditutup dan spuitnya secara langsung ke dalam wadah benda tajam tahan tusukan (safety box)',
            'Melepaskan jarum dari spuit menggunakan jari tangan',
            'Membengkokkan jarum hingga sudut 90 derajat',
        ], 'B', ['M11']],
        ['Seorang mahasiswa keperawatan tidak sengaja tertusuk jarum saat mengambil darah pasien. Apa tindakan PERTAMA yang harus segera dilakukan?', [
            'Memasang torniket di atas lokasi tusukan',
            'Mencuci area tusukan secara menyeluruh dengan sabun dan air mengalir',
            'Mengisap luka untuk mengeluarkan darah',
            'Merendam jari dalam larutan pemutih pekat',
        ], 'B', ['M8']],
        ['Proses manakah yang memusnahkan SEMUA bentuk kehidupan mikroba, termasuk endospora bakteri, pada instrumen bedah?', [
            'Disinfeksi tingkat rendah',
            'Disinfeksi tingkat tinggi',
            'Sterilisasi (misalnya uap bertekanan / autoklaf)',
            'Penyikatan manual dengan detergen enzimatik',
        ], 'C', ['M4']],
        ['Mengapa instrumen bedah yang dapat digunakan kembali harus dibersihkan secara menyeluruh dengan air dan detergen SEBELUM menjalani sterilisasi?', [
            'Agar instrumen tampak mengilap bagi dokter bedah',
            'Sisa darah dan bahan organik dapat menghalangi agen sterilisasi untuk menjangkau mikroorganisme',
            'Detergen saja sudah mensterilkan instrumen',
            'Hanya untuk mencegah karat selama penyimpanan',
        ], 'B', ['M4']],
        ['Manakah yang harus dibuang ke dalam kantong LIMBAH INFEKSIUS daripada kantong sampah rumah tangga biasa?', [
            'Kemasan kardus kosong bekas spuit steril',
            'Kasa yang penuh oleh eksudat luka bernanah dan penuh darah',
            'Tisu kertas bersih yang digunakan untuk mengeringkan tangan setelah cuci tangan',
            'Pembungkus plastik dari selang infus yang belum dibuka dan belum digunakan',
        ], 'B', ['M6']],
    ],

    'sikap' => [
        // Dimensi 1: Persepsi tentang Risiko (positif)
        ['Setiap pasien di rumah sakit berpotensi menularkan mikroorganisme patogen melalui darah atau cairan tubuh.', 'Persepsi tentang Risiko', false],
        ['Mahasiswa keperawatan memiliki risiko tinggi tertular infeksi nosokomial selama menjalani praktik klinik.', 'Persepsi tentang Risiko', false],
        ['Luka tusuk jarum suntik (needlestick injury) dapat menyebabkan penularan penyakit serius seperti Hepatitis B, Hepatitis C, atau HIV.', 'Persepsi tentang Risiko', false],
        ['Percikan darah atau cairan tubuh pasien ke mukosa mata, hidung, atau mulut merupakan risiko nyata dalam tindakan keperawatan.', 'Persepsi tentang Risiko', false],
        ['Mengabaikan kewaspadaan standar pada pasien yang tampak sehat tetap membahayakan keselamatan petugas kesehatan dan pasien lain.', 'Persepsi tentang Risiko', false],
        // Dimensi 2: Manfaat Menerapkan Kewaspadaan Standar (positif)
        ['Penerapan kewaspadaan standar secara konsisten dapat mencegah penularan infeksi silang di rumah sakit.', 'Manfaat Menerapkan Kewaspadaan Standar', false],
        ['Kebersihan tangan (hand hygiene) sebelum dan sesudah kontak dengan pasien mampu menurunkan angka infeksi di pelayanan kesehatan.', 'Manfaat Menerapkan Kewaspadaan Standar', false],
        ['Penggunaan sarung tangan saat berisiko terpapar cairan tubuh memberikan perlindungan yang efektif bagi perawat.', 'Manfaat Menerapkan Kewaspadaan Standar', false],
        ['Pemakaian masker, pelindung mata, atau gaun pelindung sangat bermanfaat mencegah paparan percikan cairan infeksius.', 'Manfaat Menerapkan Kewaspadaan Standar', false],
        ['Membuang benda tajam langsung ke dalam safety box tahan tusuk efektif mencegah cedera tertusuk jarum.', 'Manfaat Menerapkan Kewaspadaan Standar', false],
        ['Tidak menutup kembali jarum suntik bekas pakai (no recapping) merupakan langkah efektif untuk mencegah kecelakaan kerja saat praktik klinik.', 'Manfaat Menerapkan Kewaspadaan Standar', false],
        ['Dekontaminasi peralatan medis dan permukaan lingkungan kerja secara tepat dapat memutus rantai penularan infeksi.', 'Manfaat Menerapkan Kewaspadaan Standar', false],
        ['Kepatuhan terhadap kewaspadaan standar dapat melindungi keselamatan pasien dan keselamatan diri saya sendiri.', 'Manfaat Menerapkan Kewaspadaan Standar', false],
        // Dimensi 3: Hambatan Penerapan Kewaspadaan Standar (negatif → skor terbalik)
        ['Saat praktik klinik beban kerja yang tinggi dan keterbatasan waktu sering kali menyulitkan penerapan kewaspadaan standar secara lengkap.', 'Hambatan Penerapan Kewaspadaan Standar', true],
        ['Penggunaan alat pelindung diri (APD) secara lengkap terasa tidak nyaman dan mengganggu kelincahan saat melakukan tindakan.', 'Hambatan Penerapan Kewaspadaan Standar', true],
        ['Pemakaian sarung tangan mengurangi kepekaan perabaan saat melakukan tindakan invasif seperti pemasangan infus.', 'Hambatan Penerapan Kewaspadaan Standar', true],
        ['Pada kondisi gawat darurat, penyelamatan pasien jauh lebih penting sehingga penerapan prinsip PPI dapat diabaikan sementara.', 'Hambatan Penerapan Kewaspadaan Standar', true],
        ['Ketersediaan fasilitas cuci tangan atau APD yang terbatas di ruangan menjadi penghambat utama kepatuhan.', 'Hambatan Penerapan Kewaspadaan Standar', true],
        ['Menerapkan prinsip PPI pada seluruh pasien tanpa terkecuali terasa merepotkan dan membuang waktu.', 'Hambatan Penerapan Kewaspadaan Standar', true],
        ['Penggunaan APD lengkap dapat menimbulkan rasa takut atau jarak psikologis pada pasien.', 'Hambatan Penerapan Kewaspadaan Standar', true],
        ['Kebiasaan rekan sejawat atau pembimbing klinik yang tidak patuh membuat penerapan prinsip PPI sulit dipertahankan.', 'Hambatan Penerapan Kewaspadaan Standar', true],
        // Dimensi 4: Kondisi Pendukung Tindakan (positif)
        ['Tersedianya cairan antiseptik berbasis alkohol (handrub) di dekat tempat tidur pasien mendorong saya rutin membersihkan tangan.', 'Kondisi Pendukung Tindakan', false],
        ['Ketersediaan APD (sarung tangan, masker, gaun) dalam jumlah cukup memudahkan penerapan kewaspadaan standar.', 'Kondisi Pendukung Tindakan', false],
        ['Penempatan safety box yang mudah dijangkau di area tindakan mendukung pembuangan benda tajam yang aman.', 'Kondisi Pendukung Tindakan', false],
        ['Keteladanan dari perawat senior dan pembimbing klinik sangat memotivasi mahasiswa untuk mematuhi penerapan prinsip PPI.', 'Kondisi Pendukung Tindakan', false],
        ['Pelatihan dan simulasi praktik mengenai pengendalian infeksi meningkatkan kesiapan saya di ruang perawatan.', 'Kondisi Pendukung Tindakan', false],
        ['Adanya poster atau pengingat visual tentang langkah cuci tangan dan pemakaian APD membantu meningkatkan kepatuhan.', 'Kondisi Pendukung Tindakan', false],
        ['Sistem pelaporan dan penanganan pasca-pajanan (tertusuk jarum/percikan cairan) yang jelas memberikan rasa aman saat praktik.', 'Kondisi Pendukung Tindakan', false],
        ['Kebijakan dan pengawasan rutin dari komite pencegahan dan pengendalian infeksi (PPI) rumah sakit mendukung praktik yang aman.', 'Kondisi Pendukung Tindakan', false],
        // Dimensi 5: Penilaian Efikasi Diri (positif)
        ['Saya yakin mampu melakukan kebersihan tangan dengan langkah dan 5 momen yang tepat meskipun sedang sibuk.', 'Penilaian Efikasi Diri', false],
        ['Saya yakin mampu memilih dan menggunakan jenis APD yang sesuai dengan tingkat risiko paparan tindakan keperawatan.', 'Penilaian Efikasi Diri', false],
        ['Saya yakin mampu mengelola dan membuang benda tajam secara aman tanpa melakukan recapping.', 'Penilaian Efikasi Diri', false],
        ['Saya yakin tetap dapat mematuhi prinsip PPI meskipun berada di bawah tekanan situasi klinik.', 'Penilaian Efikasi Diri', false],
        ['Saya percaya diri dapat mengingatkan rekan mahasiswa lain untuk menerapkan prinsip Pencegahan dan Pengendalian Infeksi (PPI) dengan benar.', 'Penilaian Efikasi Diri', false],
    ],

    'skala' => ['Sangat Tidak Setuju', 'Tidak Setuju', 'Ragu-Ragu/Netral', 'Setuju', 'Sangat Setuju'],
];
