<?php

/**
 * 13 komponen PPI SERUNI-IPC (M1–M13) sesuai dokumen "Alur Pembelajaran Adaptif", "Materi Ringkas",
 * dan "Latihan Soal" SERUNI-IPC.
 *
 * - pelengkap : true = "Materi Wajib Pelengkap" (tidak ada soal langsung di pre-test; wajib setelah modul prioritas).
 * - materi.content : data/materi/Mx.html (dari dokumen "Materi di dalam Aplikasi SERUNI-IPC"); sitasi ditulis {{cite:kunci}}
 *   (kunci data/pustaka-modul.php) dan dinomori otomatis oleh ModulSeeder sesuai urutan kemunculan.
 * - latihan : 1 soal pengertian + 1 soal kasus → [teks, pilihan A–D, indeks kunci 0–3, pembahasan, sumber, bagian materi].
 * - sumber_soal : sumber singkat untuk soal pre-test/post-test yang dipetakan ke modul ini.
 */
return [
    [
        'code' => 'M1',
        'title' => 'Konsep PPI dan HAIs',
        'description' => 'Pengertian PPI, Healthcare-Associated Infections (HAIs), prinsip kewaspadaan standar, dan rantai infeksi.',
        'objectives' => 'Mahasiswa mampu menjelaskan konsep PPI, HAIs, prinsip kewaspadaan standar, dan enam mata rantai infeksi.',
        'pelengkap' => false,
        'sumber_soal' => 'Sandu et al. (2025); CDC (2024); Kemenkes RI (2017).',
        'materi' => [
            'summary' => 'Definisi PPI dan HAIs, prinsip kewaspadaan standar, serta enam mata rantai infeksi.',
            'minutes' => 12,
            'content' => file_get_contents(__DIR__.'/materi/M1.html'),
        ],
        'latihan' => [
            'pengertian' => ['Apa yang dimaksud dengan Healthcare-Associated Infections (HAIs) dalam prinsip Pencegahan dan Pengendalian Infeksi?', [
                'Infeksi yang dibawa pasien dari rumah sebelum masuk rumah sakit',
                'Infeksi yang diperoleh pasien selama atau setelah menerima pelayanan kesehatan, yang saat awal masuk tidak sedang terjadi atau masa inkubasi',
                'Infeksi bawaan lahir yang diturunkan dari ibu ke bayi sejak dalam kandungan',
                'Kolonisasi flora normal di permukaan kulit tanpa menimbulkan gejala klinis',
            ], 1, 'HAIs adalah infeksi terkait pelayanan kesehatan yang muncul selama atau setelah perawatan dan belum ada/belum masa inkubasi saat pasien pertama kali masuk fasilitas kesehatan.', 'de Almeida Lima, A. B., et al. (2025). BMC Nursing, 24(1); Sandu, A. M., et al. (2025). Infectious Diseases and Therapy, 14(5), 933–971.', 'Healthcare-Associated Infections (HAIs)'],
            'kasus' => ['Seorang pasien rawat inap dirawat karena patah tulang tanpa keluhan saluran kemih saat masuk. Pada hari ke-3 (72 jam) setelah pemasangan kateter urine, pasien mengalami demam dan hasil kultur urine positif. Bagaimana klasifikasi kondisi tersebut dan prinsip kewaspadaan apa yang wajib diterapkan pada semua pasien?', [
                'Infeksi komunitas; kewaspadaan standar hanya diterapkan bila pasien positif kultur',
                'HAIs; kewaspadaan standar diterapkan pada semua pasien karena darah dan cairan tubuh (kecuali keringat) berpotensi menular',
                'Infeksi endogen; kewaspadaan standar cukup diterapkan pada ruang ICU saja',
                'Penyakit kronik; tidak diperlukan kewaspadaan isolasi',
            ], 1, 'Infeksi saluran kemih yang muncul 72 jam pasca pemasangan kateter termasuk HAIs. Kewaspadaan standar berlaku untuk seluruh pasien tanpa memandang status infeksi.', 'CDC. (2024). Guideline for isolation precautions; Yilma, M., Taye, G., & Abebe, W. (2024). PLoS ONE, 19(4), 1–22.', 'Penerapan Prinsip PPI'],
        ],
    ],
    [
        'code' => 'M2',
        'title' => 'Kebersihan Tangan (Hand Hygiene)',
        'description' => 'Lima momen kebersihan tangan WHO, enam langkah, serta durasi handrub dan handwash.',
        'objectives' => 'Mahasiswa mampu melakukan kebersihan tangan dengan metode, durasi, dan momen yang tepat.',
        'pelengkap' => false,
        'sumber_soal' => 'Kemenkes RI (2017); WHO (2023); Kramer et al. (2024); Price et al. (2022).',
        'materi' => [
            'summary' => 'Lima momen WHO, metode dan durasi handrub/handwash, serta penguatan dari kasus klinik.',
            'minutes' => 12,
            'content' => file_get_contents(__DIR__.'/materi/M2.html'),
        ],
        'latihan' => [
            'pengertian' => ['Menurut World Health Organization (WHO), manakah perbedaan durasi yang tepat antara handrub (antiseptik berbasis alkohol) dan handwash (sabun dan air mengalir)?', [
                'Handrub 40–60 detik; Handwash 20–30 detik',
                'Handrub 20–30 detik hingga kering; Handwash 40–60 detik',
                'Handrub 10 detik; Handwash 15 detik',
                'Keduanya dilakukan sama-sama selama 15 detik',
            ], 1, 'WHO merekomendasikan 6 langkah handrub berbasis alkohol selama 20–30 detik dan handwash dengan sabun serta air mengalir selama 40–60 detik.', 'Kemenkes RI. (2017). Permenkes No. 27 Tahun 2017; Kramer, A., et al. (2024). GMS Hygiene and Infection Control, 19, Doc42; WHO. (2023). IPC Guidelines (3rd Ed.).', 'Handwash dan Handrub'],
            'kasus' => ['Seorang mahasiswa keperawatan baru saja selesai merawat pasien dengan diare akibat infeksi Clostridioides difficile dan telah melepas sarung tangannya. Ia berencana membersihkan tangan di keran manual. Tindakan manakah yang paling tepat?', [
                'Menggunakan handrub alkohol selama 20 detik lalu langsung menyentuh pasien lain',
                'Mencuci tangan dengan sabun dan air mengalir selama 40–60 detik, lalu mematikan keran menggunakan tisu sekali pakai yang bersih',
                'Mengelap tangan dengan handuk kering tanpa air atau sabun',
                'Mencuci tangan dengan air mengalir saja dan mematikan keran dengan tangan telanjang',
            ], 1, 'Infeksi C. difficile menghasilkan spora yang tidak efektif dibunuh alkohol, sehingga wajib handwash dengan sabun dan air mengalir. Keran manual dimatikan memakai tisu bersih untuk mencegah rekontaminasi.', 'Gammon, J., et al. (2024). Journal of Infection Prevention, 25(1–2), 3–10; Price, L., et al. (2022). American Journal of Infection Control, 50(10), 1079–1090.', 'Handwash dan Handrub'],
        ],
    ],
    [
        'code' => 'M3',
        'title' => 'Alat Pelindung Diri (APD)',
        'description' => 'Level APD sesuai risiko paparan, urutan pemasangan (donning) dan pelepasan (doffing).',
        'objectives' => 'Mahasiswa mampu memilih, memakai, dan melepas APD sesuai tingkat risiko paparan.',
        'pelengkap' => false,
        'sumber_soal' => 'CDC (2024); WHO (2023); Tu et al. (2024).',
        'materi' => [
            'summary' => 'Fungsi APD, tiga level APD berdasarkan risiko, urutan donning dan doffing.',
            'minutes' => 15,
            'content' => file_get_contents(__DIR__.'/materi/M3.html'),
        ],
        'latihan' => [
            'pengertian' => ['Pada penggunaan Alat Pelindung Diri (APD) Level 3 untuk tindakan berisiko tinggi atau prosedur yang menghasilkan aerosol (AGP), perlengkapan manakah yang sesuai?', [
                'Masker bedah dan sarung tangan saja',
                'Masker bedah, penutup kepala, dan apron plastik tipis',
                'Masker N95/FFP2, coverall/hazmat, pelindung mata/face shield, penutup kepala, pelindung kaki/boots, dan sarung tangan ganda',
                'Sarung tangan bersih tanpa pelindung wajah atau tubuh',
            ], 2, 'APD Level 3 ditujukan untuk risiko paparan tinggi/AGP (mis. intubasi, suction terbuka, bronkoskopi) sehingga memerlukan perlindungan maksimal termasuk respirator N95/FFP2 dan hazmat.', 'CDC. (2024). Guideline for isolation precautions; Bizuayehu Atinafu Ataro, et al. (2024). International Journal of Africa Nursing Sciences, 20, 100658.', 'Level Penggunaan APD'],
            'kasus' => ['Saat akan memasang kateter urine steril, sarung tangan kanan yang sudah dipakai mahasiswa tidak sengaja menyentuh kulit pergelangan tangan kiri yang tidak terlindungi. Apa tindakan yang benar?', [
                'Tetap melanjutkan prosedur karena sentuhannya hanya sebentar',
                'Menyemprotkan alkohol ke permukaan sarung tangan lalu melanjutkan tindakan',
                'Melepas sarung tangan yang terkontaminasi, melakukan kebersihan tangan, dan memakai sepasang sarung tangan steril yang baru',
                'Menarik lengan baju seragam untuk menutupi pergelangan tangan',
            ], 2, 'Sarung tangan steril yang menyentuh permukaan tidak steril dianggap terkontaminasi dan harus segera dilepas, diikuti kebersihan tangan, lalu diganti dengan sarung tangan steril baru.', 'Tu, J., et al. (2024). Journal of Occupational and Environmental Hygiene, 21(2), 108–118; Kraus, S., et al. (2024). Antimicrobial Resistance and Infection Control, 13(1), 55.', 'Level Penggunaan APD'],
        ],
    ],
    [
        'code' => 'M4',
        'title' => 'Dekontaminasi Peralatan Perawatan Pasien',
        'description' => 'Pembersihan, disinfeksi, dan sterilisasi peralatan perawatan pasien.',
        'objectives' => 'Mahasiswa mampu membedakan pembersihan, disinfeksi, dan sterilisasi serta urutan pelaksanaannya.',
        'pelengkap' => false,
        'sumber_soal' => 'Rutala et al. (2026); CDC (2017); Kremer et al. (2024).',
        'materi' => [
            'summary' => 'Tahap pembersihan, tingkat disinfeksi, dan sterilisasi untuk peralatan kritis.',
            'minutes' => 8,
            'content' => file_get_contents(__DIR__.'/materi/M4.html'),
        ],
        'latihan' => [
            'pengertian' => ['Apa perbedaan utama antara proses disinfeksi tingkat tinggi dan sterilisasi dalam dekontaminasi peralatan perawatan pasien?', [
                'Disinfeksi tingkat tinggi membunuh semua spora, sterilisasi tidak',
                'Sterilisasi memusnahkan seluruh mikroorganisme termasuk endospora bakteri, sedangkan disinfeksi tidak selalu membunuh semua spora',
                'Sterilisasi hanya digunakan untuk alat nonkritis seperti stetoskop',
                'Disinfeksi dilakukan sebelum pembersihan awal',
            ], 1, 'Sterilisasi (mis. autoklaf uap bertekanan) memusnahkan seluruh bentuk kehidupan mikroba termasuk endospora bakteri untuk peralatan kritis.', 'Rutala, W. A., Boyce, J. M., & Weber, D. J. (2026). American Journal of Infection Control, 54(9S), S4–S12; Garvey, M. (2024). IJMS, 25(1), 201.', 'Sterilisasi'],
            'kasus' => ['Seorang perawat menemukan instrumen bedah bekas pakai masih terdapat sisa darah kering. Ia hendak memasukkannya ke mesin autoklaf untuk sterilisasi. Apa yang harus dilakukan terlebih dahulu dan mengapa?', [
                'Langsung sterilisasi karena suhu tinggi autoklaf otomatis menghilangkan darah',
                'Merendam dengan alkohol saja agar cepat kering',
                'Melakukan pembersihan (cleaning) dengan air dan detergen secara menyeluruh karena sisa bahan organik dapat menghalangi agen sterilisasi menjangkau mikroorganisme',
                'Menyeka darah dengan kasa kering lalu langsung disimpan',
            ], 2, 'Pembersihan awal wajib dilakukan sebelum disinfeksi atau sterilisasi agar kotoran dan bahan organik tidak menghambat efektivitas proses dekontaminasi.', 'Kremer, T., Rowan, N. J., & McDonnell, G. (2024). Journal of Hospital Infection, 145, 88–98; Walsh, L. J. (2024). International Dental Journal, 74, S455–S462.', 'Pembersihan (Cleaning)'],
        ],
    ],
    [
        'code' => 'M5',
        'title' => 'Pengendalian Lingkungan',
        'description' => 'Pembersihan dan disinfeksi permukaan, kualitas udara, dan kualitas air di fasilitas kesehatan.',
        'objectives' => 'Mahasiswa mampu menjelaskan komponen pengendalian lingkungan dan menentukan prioritas pembersihan.',
        'pelengkap' => true,
        'sumber_soal' => 'Apisarnthanarak et al. (2026); Gastaldi et al. (2025).',
        'materi' => [
            'summary' => 'Tujuan dan tiga komponen utama pengendalian lingkungan fasilitas kesehatan.',
            'minutes' => 6,
            'content' => file_get_contents(__DIR__.'/materi/M5.html'),
        ],
        'latihan' => [
            'pengertian' => ['Manakah tiga komponen utama pengendalian lingkungan di fasilitas pelayanan kesehatan untuk mengurangi risiko penularan patogen?', [
                'Pencahayaan ruangan, tata warna dinding, dan pengharum ruangan',
                'Pembersihan dan disinfeksi permukaan lingkungan, pengendalian kualitas udara, dan pengendalian kualitas air',
                'Pengaturan jam besuk, parkir pengunjung, dan keamanan gedung',
                'Pengadaan tempat tidur baru, AC sentral, dan karpet ruang rawat',
            ], 1, 'Tiga komponen utama pengendalian lingkungan meliputi kebersihan/disinfeksi permukaan, pengendalian kualitas udara, serta pengendalian kualitas air.', 'Apisarnthanarak, A., et al. (2026). ASHE, 6(1), e34; Gastaldi, S., Accorgi, D., & D’Ancona, F. (2025). Journal of Hospital Infection, 159, 52–61.', 'Tiga Komponen Utama'],
            'kasus' => ['Saat jadwal pembersihan harian di ruang rawat inap, waktu petugas terbatas. Area manakah yang harus menjadi prioritas utama untuk dibersihkan dan didisinfeksi terlebih dahulu?', [
                'Langit-langit ruangan dan bagian atas lemari',
                'Permukaan yang sering disentuh (high-touch surfaces) seperti pagar tempat tidur, meja pasien, dan pegangan pintu',
                'Bagian belakang lemari pakaian pasien yang jarang dijangkau',
                'Kaca jendela bagian luar gedung',
            ], 1, 'Permukaan yang sering disentuh pasien dan tenaga kesehatan memiliki risiko kontaminasi mikroorganisme lebih tinggi dibanding permukaan yang jarang disentuh.', 'Apisarnthanarak, A., et al. (2026). ASHE, 6(1), e34; Lin, H.-A., et al. (2024). Heliyon, 10(3), e24928.', 'Tiga Komponen Utama'],
        ],
    ],
    [
        'code' => 'M6',
        'title' => 'Pengelolaan Limbah',
        'description' => 'Prinsip pengelolaan limbah fasyankes dan pemilahan berdasarkan kode warna.',
        'objectives' => 'Mahasiswa mampu memilah limbah sesuai jenis dan kode warnanya.',
        'pelengkap' => false,
        'sumber_soal' => 'Kemenkes RI (2023); Ibanez-Cruz et al. (2025).',
        'materi' => [
            'summary' => 'Alur pengelolaan limbah dan kode warna wadah limbah menurut Permenkes 2/2023.',
            'minutes' => 8,
            'content' => file_get_contents(__DIR__.'/materi/M6.html'),
        ],
        'latihan' => [
            'pengertian' => ['Berdasarkan Permenkes RI No. 2 Tahun 2023, wadah limbah berwarna cokelat digunakan untuk menampung jenis limbah apa?', [
                'Limbah infeksius, patologis, dan benda tajam',
                'Limbah domestik atau non-infeksius',
                'Limbah kimia dan farmasi',
                'Limbah radioaktif',
            ], 2, 'Kode warna limbah: Kuning (infeksius/patologis/benda tajam), Hitam (domestik), Cokelat (kimia & farmasi), Ungu (sitotoksik), dan Merah (radioaktif).', 'Kementerian Kesehatan RI. (2023). Permenkes No. 2 Tahun 2023 tentang Kesehatan Lingkungan; Cirstea, I., et al. (2025). Journal of Xenobiotics, 15(5).', 'Kode Warna Wadah Limbah'],
            'kasus' => ['Setelah merawat luka operasi pasien, di meja tindakan terdapat: (1) kasa penuh darah dan eksudat nanah, (2) pembungkus plastik spuit yang belum terkontaminasi, dan (3) tisu bersih pengering tangan. Pemilahan tempat sampah yang benar adalah:', [
                'Semua dimasukkan ke kantong kuning',
                'Kasa penuh darah/nanah ke kantong kuning; pembungkus plastik bersih dan tisu pengering tangan bersih ke kantong hitam',
                'Kasa penuh darah/nanah ke kantong hitam; plastik bersih ke kantong kuning',
                'Semua dimasukkan ke kantong cokelat',
            ], 1, 'Kasa yang terkontaminasi darah/cairan tubuh termasuk limbah infeksius (kuning), sedangkan kemasan bersih dan tisu pengering tangan bersih termasuk limbah domestik/non-infeksius (hitam).', 'Ibanez-Cruz, A. J. A., Vergara-Florián, A. M. E., & Algoner, W. C. (2025). Frontiers in Public Health, 13, 1499463; Permenkes RI No. 2 Tahun 2023.', 'Kode Warna Wadah Limbah'],
        ],
    ],
    [
        'code' => 'M7',
        'title' => 'Penatalaksanaan Linen',
        'description' => 'Alur pengelolaan linen dan pemisahan linen infeksius dari non-infeksius.',
        'objectives' => 'Mahasiswa mampu mengelola dan memisahkan linen infeksius untuk mencegah kontaminasi silang.',
        'pelengkap' => true,
        'sumber_soal' => 'WHO (2023); Caliaro et al. (2026); Gassmann et al. (2025).',
        'materi' => [
            'summary' => 'Alur pengelolaan linen dan pemisahan berdasarkan tingkat kontaminasi.',
            'minutes' => 6,
            'content' => file_get_contents(__DIR__.'/materi/M7.html'),
        ],
        'latihan' => [
            'pengertian' => ['Linen manakah yang diklasifikasikan sebagai linen infeksius di fasilitas pelayanan kesehatan?', [
                'Seprai cadangan yang masih terlipat rapi di lemari penyimpanan',
                'Linen yang terkontaminasi darah, cairan tubuh, muntahan, urine, ekskreta, atau berasal dari pasien penyakit infeksi tertentu',
                'Selimut yang digunakan pasien kontrol rawat jalan tanpa cairan tubuh',
                'Handuk bersih yang baru dikirim dari instalasi laundry',
            ], 1, 'Pemisahan linen dilakukan berdasarkan tingkat kontaminasi menjadi linen infeksius dan non-infeksius untuk mencegah kontaminasi silang.', 'WHO. (2023). Infection Prevention and Control Guidelines (3rd Ed.); Gassmann, N., et al. (2025). Infection Control and Hospital Epidemiology, 46(12), 1243–1252.', 'Linen Infeksius dan Non-Infeksius'],
            'kasus' => ['Seorang perawat mengganti seprai pasien pasca operasi yang terkena banyak percikan darah dan muntahan. Bagaimana penatalaksanaan linen yang tepat untuk mencegah kontaminasi silang?', [
                'Mencampur seprai tersebut ke keranjang linen biasa pasien lain',
                'Mengibaskan seprai terlebih dahulu agar kotoran jatuh ke lantai',
                'Memisahkan seprai tersebut ke dalam wadah/kantong linen infeksius sejak dari ruang perawatan',
                'Merendam seprai di wastafel ruang pasien',
            ], 2, 'Linen yang terkontaminasi darah atau cairan tubuh harus segera dipisahkan sebagai linen infeksius sejak tahap pengumpulan di ruangan untuk mencegah penyebaran mikroorganisme.', 'Caliaro, A., et al. (2026). American Journal of Infection Control, 54(2), 210–221; Sanders, L., et al. (2023). American Journal of Infection Control, 51(3), 343–345.', 'Linen Infeksius dan Non-Infeksius'],
        ],
    ],
    [
        'code' => 'M8',
        'title' => 'Perlindungan Kesehatan Petugas',
        'description' => 'Upaya pencegahan infeksi akibat kerja dan tatalaksana pascapajanan.',
        'objectives' => 'Mahasiswa mampu melakukan pertolongan pertama dan pelaporan pascapajanan dengan benar.',
        'pelengkap' => false,
        'sumber_soal' => 'Pierce (2024); Weber et al. (2026); Gubran et al. (2026).',
        'materi' => [
            'summary' => 'Upaya pencegahan infeksi pada petugas, pertolongan pertama luka tusuk jarum, dan PEP.',
            'minutes' => 7,
            'content' => file_get_contents(__DIR__.'/materi/M8.html'),
        ],
        'latihan' => [
            'pengertian' => ['Dalam komponen perlindungan kesehatan petugas, apa yang dimaksud dengan alur pajanan di fasilitas kesehatan?', [
                'Jadwal jaga malam dan rotasi ruangan perawat',
                'Proses terjadinya kontak antara petugas kesehatan dengan bahan berpotensi infeksius (darah/cairan tubuh melalui kulit tidak utuh, mukosa, atau luka tusuk benda tajam)',
                'Prosedur pendaftaran pasien baru di instalasi gawat darurat',
                'Alur pemulangan pasien pasca rawat inap',
            ], 1, 'Pemahaman alur pajanan penting untuk menilai risiko infeksi akibat kerja serta menentukan kebutuhan pertolongan pertama dan profilaksis pascapajanan (PEP).', 'Gubran, A. N. M., et al. (2026). Discover Public Health, 23(1), 1626; Mutsonziwa, G. A., et al. (2024). Nursing Open, 11(3), e2132.', 'Alur Pajanan'],
            'kasus' => ['Seorang mahasiswa keperawatan tidak sengaja tertusuk jarum bekas pakai saat mengambil sampel darah pasien. Apa tindakan PERTAMA yang harus segera dilakukan?', [
                'Memasang torniket di atas lokasi tusukan',
                'Mengisap luka tusukan agar darah keluar',
                'Mencuci area tusukan secara menyeluruh dengan sabun dan air mengalir, kemudian melaporkan kejadian ke penanggung jawab',
                'Merendam jari yang tertusuk ke dalam larutan pemutih pekat',
            ], 2, 'Pertolongan pertama luka tusuk jarum adalah segera mencuci area dengan sabun dan air mengalir, lalu lapor untuk penilaian risiko dan pemberian PEP bila terdapat indikasi medis.', 'Pierce, A. (2024). Australian Prescriber, 47(4), 113–118; Weber, D. J., Gottlieb, A., & Shenoy, E. S. (2026). Infectious Disease Clinics of North America, 40(2), 389–408.', 'Alur Pajanan'],
        ],
    ],
    [
        'code' => 'M9',
        'title' => 'Penempatan Pasien',
        'description' => 'Ruang isolasi, cohorting, ruang AIIR bertekanan negatif, dan lingkungan protektif.',
        'objectives' => 'Mahasiswa mampu menentukan penempatan pasien sesuai risiko penularan dan kerentanan.',
        'pelengkap' => false,
        'sumber_soal' => 'WHO (2023); Alp Meşe et al. (2025); Mbapah et al. (2025).',
        'materi' => [
            'summary' => 'Pengaturan ruang isolasi dan cohorting, AIIR, serta lingkungan protektif.',
            'minutes' => 7,
            'content' => file_get_contents(__DIR__.'/materi/M9.html'),
        ],
        'latihan' => [
            'pengertian' => ['Apa yang dimaksud dengan praktik cohorting dalam penempatan pasien di fasilitas pelayanan kesehatan?', [
                'Menempatkan seluruh pasien baru di ruang IGD selama 24 jam',
                'Pengelompokan pasien yang terinfeksi atau terkolonisasi dengan jenis mikroorganisme yang sama dalam satu ruangan/area sesuai penilaian risiko',
                'Memindahkan pasien infeksius ke bangsal rawat jalan',
                'Menggabungkan pasien TB paru dengan pasien imunitas rendah',
            ], 1, 'Penempatan pasien dapat dilakukan di ruang isolasi tunggal atau melalui cohorting (pengelompokan pasien dengan mikroorganisme sama) bila ruang tunggal terbatas.', 'Altavilla, S., et al. (2026). Antibiotics, 15(3), 290; Alp Meşe, E., et al. (2025). Antimicrobial Stewardship & Healthcare Epidemiology, 5(1), e123.', 'Penempatan Pasien'],
            'kasus' => ['Di sebuah rumah sakit terdapat pasien A (tuberkulosis paru aktif) dan pasien B (onkologi pasca transplantasi sel yang membutuhkan lingkungan protektif). Bagaimana karakteristik tekanan udara ruangan yang tepat untuk keduanya?', [
                'Pasien A tekanan positif; Pasien B tekanan negatif',
                'Pasien A di AIIR bertekanan negatif; Pasien B di lingkungan protektif bertekanan positif dengan filtrasi HEPA',
                'Keduanya ditempatkan di ruangan netral dengan jendela terbuka lebar',
                'Keduanya digabung dalam satu bangsal standar',
            ], 1, 'Ruang Isolasi Infeksi Airborne (AIIR) bertekanan negatif menahan partikel infeksius agar tidak keluar ke koridor, sedangkan lingkungan protektif bertekanan positif dengan HEPA melindungi pasien rentan dari patogen luar.', 'Mbapah, L. T., et al. (2025). Antimicrobial Resistance and Infection Control, 14(1); WHO. (2023). Infection Prevention and Control Guidelines (3rd Ed.).', 'Penempatan Pasien'],
        ],
    ],
    [
        'code' => 'M10',
        'title' => 'Etika Batuk dan Bersin',
        'description' => 'Langkah pencegahan penyebaran droplet saat batuk dan bersin.',
        'objectives' => 'Mahasiswa mampu menerapkan dan mengedukasi etika batuk dan bersin.',
        'pelengkap' => true,
        'sumber_soal' => 'CDC (2025); Steimle et al. (2025).',
        'materi' => [
            'summary' => 'Langkah etika batuk dan bersin untuk mencegah penyebaran droplet.',
            'minutes' => 5,
            'content' => file_get_contents(__DIR__.'/materi/M10.html'),
        ],
        'latihan' => [
            'pengertian' => ['Tujuan utama penerapan etika batuk dan bersin dalam Pencegahan dan Pengendalian Infeksi adalah untuk...', [
                'Mencegah penyebaran mikroorganisme melalui percikan saluran pernapasan (respiratory droplets)',
                'Mengurangi konsumsi tisu di ruang perawatan',
                'Menggantikan kewajiban memakai sarung tangan saat injeksi',
                'Mencegah penularan penyakit melalui makanan',
            ], 0, 'Etika batuk dan bersin memutus penyebaran droplet infeksius yang dihasilkan saat seseorang batuk, bersin, atau berbicara.', 'Centers for Disease Control and Prevention. (2025). Hygiene and Respiratory Viruses Prevention; Steimle, M. D., et al. (2025). International Journal of Emergency Medicine, 18(1).', 'Langkah-langkah'],
            'kasus' => ['Seorang pengunjung ruang rawat inap mengalami batuk dan pilek namun tidak membawa tisu saat tiba-tiba bersin. Tindakan edukasi etika batuk yang paling tepat disampaikan perawat adalah:', [
                'Menutup mulut dengan kedua telapak tangan lalu langsung bersalaman',
                'Menutup mulut dan hidung dengan lipatan siku bagian dalam, segera melakukan kebersihan tangan, dan memakai masker',
                'Membiarkan bersin ke udara terbuka agar cepat kering',
                'Menyeka hidung dengan ujung baju pasien',
            ], 1, 'Jika tisu sekali pakai tidak tersedia, gunakan lipatan siku bagian dalam, diikuti kebersihan tangan dan penggunaan masker bagi individu bergejala pernapasan.', 'Centers for Disease Control and Prevention. (2025). Hygiene and Respiratory Viruses Prevention.', 'Langkah-langkah'],
        ],
    ],
    [
        'code' => 'M11',
        'title' => 'Praktik Menyuntik yang Aman',
        'description' => 'Prinsip injeksi aman dan penanganan benda tajam.',
        'objectives' => 'Mahasiswa mampu menerapkan prinsip injeksi aman dan membuang benda tajam dengan benar.',
        'pelengkap' => false,
        'sumber_soal' => 'Ormsby et al. (2025); Speth (2025).',
        'materi' => [
            'summary' => 'Satu spuit-satu jarum-satu pasien, teknik aseptik, dan penanganan benda tajam.',
            'minutes' => 8,
            'content' => file_get_contents(__DIR__.'/materi/M11.html'),
        ],
        'latihan' => [
            'pengertian' => ['Apa prinsip utama keselamatan dalam praktik menyuntik yang aman (safe injection practices)?', [
                'Satu spuit dapat dipakai ulang untuk pasien yang sama selama 24 jam',
                'Menggunakan satu spuit dan satu jarum steril untuk satu pasien dan satu kali penggunaan',
                'Menutup kembali jarum bekas dengan dua tangan sebelum dibuang',
                'Menyimpan jarum bekas di saku jas terlebih dahulu',
            ], 1, 'Prinsip dasar injeksi aman adalah satu jarum, satu spuit steril, satu pasien, dan satu kali pakai untuk mencegah transmisi patogen darah.', 'Ormsby, J., et al. (2025). American Journal of Infection Control, 53(9), 985–996; Jarina, N. V., et al. (2025). Safe practices for preventing infections related to the administration of injections, (4), 1–9.', 'Praktik Menyuntik yang Aman'],
            'kasus' => ['Seorang perawat selesai memberikan suntikan subkutan menggunakan spuit sekali pakai. Tindakan langsung yang paling aman untuk menangani jarum dan spuit bekas tersebut adalah:', [
                'Menutup kembali jarum (recapping) dengan dua tangan sebelum ke tempat sampah',
                'Membengkokkan jarum hingga 90 derajat agar tidak dipakai ulang',
                'Membuang jarum tanpa ditutup beserta spuitnya langsung ke dalam safety box tahan tusukan',
                'Melepaskan jarum dari spuit memakai jari tangan',
            ], 2, 'Tindakan recapping, menekuk, atau melepas jarum dengan jari meningkatkan risiko luka tusuk. Benda tajam harus langsung dibuang ke safety box.', 'Speth, J. (2025). Guidelines in Practice: Sharps Safety. AORN Journal, 122(2), 93–101; Pradeep, J., et al. (2025). BMJ Open Quality, 13(Suppl 1).', 'Langkah Menyuntik yang Aman'],
        ],
    ],
    [
        'code' => 'M12',
        'title' => 'Praktik Lumbal Pungsi yang Aman',
        'description' => 'Persiapan dan prosedur aseptik lumbal pungsi.',
        'objectives' => 'Mahasiswa mampu menjelaskan persiapan dan langkah aseptik lumbal pungsi yang aman.',
        'pelengkap' => true,
        'sumber_soal' => 'Carman (2024); Kim (2022); Morgan et al. (2023).',
        'materi' => [
            'summary' => 'Tujuan, persiapan pasien, dan prosedur aseptik lumbal pungsi.',
            'minutes' => 8,
            'content' => file_get_contents(__DIR__.'/materi/M12.html'),
        ],
        'latihan' => [
            'pengertian' => ['Di manakah lokasi anatomi penusukan jarum spinal yang tepat pada prosedur praktik lumbal pungsi yang aman?', [
                'Ruang antartulang belakang torakal T1–T2',
                'Ruang antartulang belakang lumbal ketiga dan keempat (L3–L4) atau keempat dan kelima (L4–L5)',
                'Ruang antartulang belakang servikal C4–C5',
                'Bagian tengah tulang sakrum',
            ], 1, 'Lumbal pungsi dilakukan dengan memasukkan jarum spinal ke ruang subaraknoid melalui celah L3–L4 atau L4–L5 untuk memperoleh cairan serebrospinal secara aman.', 'Carman, M. J. (2024). Lumbar Puncture. Advanced Emergency Nursing Journal, 46(2), 141–148; Morgan, C., Pearson, J., & Fuller, G. (2023). Medicine, 51(8), 569–572.', 'Prosedur'],
            'kasus' => ['Saat dokter hendak mengakhiri prosedur lumbal pungsi setelah cairan serebrospinal terkumpul cukup, langkah penting apakah yang harus dilakukan sebelum menarik jarum spinal keluar?', [
                'Langsung menarik jarum secepatnya tanpa stylet',
                'Memasukkan kembali stylet ke dalam jarum spinal sebelum menarik jarum, lalu menutup area dengan kasa steril dan tekanan ringan',
                'Memutar jarum 360 derajat di ruang subaraknoid',
                'Mengoleskan alkohol kembali tanpa menutup kasa steril',
            ], 1, 'Stylet wajib dimasukkan kembali sebelum menarik jarum spinal untuk mencegah masuknya/tertariknya jaringan araknoid ke lumen jarum, kemudian area ditutup kasa steril dengan tekanan ringan.', 'Kim, K. T. (2022). Encephalitis (Seoul, Korea), 2(4), 93–97; Carman, M. J. (2024). Advanced Emergency Nursing Journal, 46(2), 141–148.', 'Prosedur'],
        ],
    ],
    [
        'code' => 'M13',
        'title' => 'Kewaspadaan Transmisi',
        'description' => 'Kewaspadaan kontak, droplet, dan udara (airborne) sebagai tambahan kewaspadaan standar.',
        'objectives' => 'Mahasiswa mampu memilih jenis kewaspadaan transmisi sesuai cara penularan penyakit.',
        'pelengkap' => false,
        'sumber_soal' => 'CDC (2024); Drossinos et al. (2021); Fennelly (2020).',
        'materi' => [
            'summary' => 'Kewaspadaan kontak, droplet, dan udara beserta penerapannya.',
            'minutes' => 8,
            'content' => file_get_contents(__DIR__.'/materi/M13.html'),
        ],
        'latihan' => [
            'pengertian' => ['Berapa jarak penyebaran umum percikan pernapasan besar (> 5 mikron) yang menjadi sasaran pencegahan pada kewaspadaan droplet?', [
                'Hingga 1–2 meter (3–6 kaki)',
                'Hingga 15 meter melintasi koridor',
                'Melalui saluran AC sentral antar lantai',
                'Hanya melalui kontak kulit langsung',
            ], 0, 'Droplet berukuran > 5 mikron biasanya tidak bertahan lama di udara dan menyebar dalam jarak dekat sekitar 1–2 meter (3–6 kaki) dari sumber infeksi.', 'CDC. (2024). Guideline for isolation precautions; Drossinos, Y., Weber, T. P., & Stilianakis, N. I. (2021). Health Science Reports, 4(2), e275.', 'Kewaspadaan Droplet'],
            'kasus' => ['Seorang pasien dirawat dengan luka terbuka yang mengeluarkan nanah dan terkonfirmasi infeksi Methicillin-Resistant Staphylococcus aureus (MRSA). Kewaspadaan transmisi apa yang wajib diterapkan saat merawat pasien tersebut?', [
                'Kewaspadaan udara (airborne) saja tanpa sarung tangan',
                'Kewaspadaan kontak ditambah kewaspadaan standar (menggunakan gaun dan sarung tangan saat memasuki ruangan serta membatasi pemindahan pasien)',
                'Tidak diperlukan kewaspadaan khusus karena bukan infeksi paru',
                'Cukup memakai masker N95 tanpa gaun dan sarung tangan',
            ], 1, 'MRSA pada luka yang mengeluarkan cairan menular melalui kontak langsung maupun tidak langsung sehingga wajib menerapkan kewaspadaan kontak (gaun dan sarung tangan) serta kewaspadaan standar.', 'Plachouras, D., et al. (2023). Euro Surveillance, 28(32); CDC. (2024). Guideline for isolation precautions.', 'Kewaspadaan Kontak'],
        ],
    ],
];
