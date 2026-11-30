<?php

/**
 * Daftar pustaka materi dan sumber soal (gaya Vancouver).
 *
 * - `catalog`: entri pustaka lengkap. Materi merujuk kunci catalog lewat `refs` di PpiSeeder;
 *   nomor superscript di konten materi mengikuti urutan `refs` (¹ = entri pertama, dst.).
 * - `questions`: sumber singkat soal per topik (pre-test, post-test, dan latihan).
 */
return [
    'catalog' => [
        'permenkes-27-2017' => 'Kementerian Kesehatan RI. Peraturan Menteri Kesehatan Republik Indonesia Nomor 27 Tahun 2017 tentang Pedoman Pencegahan dan Pengendalian Infeksi di Fasilitas Pelayanan Kesehatan. Jakarta: Kementerian Kesehatan RI; 2017.',
        'permenkes-7-2019' => 'Kementerian Kesehatan RI. Peraturan Menteri Kesehatan Republik Indonesia Nomor 7 Tahun 2019 tentang Kesehatan Lingkungan Rumah Sakit. Jakarta: Kementerian Kesehatan RI; 2019.',
        'permenlhk-56-2015' => 'Kementerian Lingkungan Hidup dan Kehutanan RI. Peraturan Menteri Lingkungan Hidup dan Kehutanan Nomor P.56/Menlhk-Setjen/2015 tentang Tata Cara dan Persyaratan Teknis Pengelolaan Limbah Bahan Berbahaya dan Beracun dari Fasilitas Pelayanan Kesehatan. Jakarta: Kementerian Lingkungan Hidup dan Kehutanan RI; 2015.',
        'potter-2021' => 'Potter PA, Perry AG, Stockert PA, Hall AM. Fundamentals of Nursing. 10th ed. St. Louis: Elsevier; 2021.',
        'siegel-2007' => 'Siegel JD, Rhinehart E, Jackson M, Chiarello L, Healthcare Infection Control Practices Advisory Committee. 2007 Guideline for Isolation Precautions: Preventing Transmission of Infectious Agents in Healthcare Settings. Atlanta: Centers for Disease Control and Prevention; 2007.',
        'who-hand-hygiene-2009' => 'World Health Organization. WHO Guidelines on Hand Hygiene in Health Care: First Global Patient Safety Challenge, Clean Care is Safer Care. Geneva: World Health Organization; 2009.',
        'who-ari-2014' => 'World Health Organization. Infection Prevention and Control of Epidemic- and Pandemic-Prone Acute Respiratory Infections in Health Care. Geneva: World Health Organization; 2014.',
        'who-waste-2014' => 'Chartier Y, Emmanuel J, Pieper U, Prüss A, Rushbrook P, Stringer R, et al., editors. Safe Management of Wastes from Health-Care Activities. 2nd ed. Geneva: World Health Organization; 2014.',
        'who-pep-2014' => 'World Health Organization. Guidelines on Post-Exposure Prophylaxis for HIV and the Use of Co-Trimoxazole Prophylaxis for HIV-Related Infections among Adults, Adolescents and Children: Recommendations for a Public Health Approach. Geneva: World Health Organization; 2014.',
        'rutala-2008' => 'Rutala WA, Weber DJ, Healthcare Infection Control Practices Advisory Committee. Guideline for Disinfection and Sterilization in Healthcare Facilities, 2008. Atlanta: Centers for Disease Control and Prevention; 2008.',
        'who-injection-2010' => 'World Health Organization. WHO Best Practices for Injections and Related Procedures Toolkit. Geneva: World Health Organization; 2010.',
    ],

    'questions' => [
        'PPI-01' => 'Permenkes RI No. 27 Tahun 2017; Potter PA, et al. Fundamentals of Nursing, 10th ed. (2021).',
        'PPI-02' => 'Permenkes RI No. 27 Tahun 2017; WHO Guidelines on Hand Hygiene in Health Care (2009).',
        'PPI-03' => 'Permenkes RI No. 27 Tahun 2017; Siegel JD, et al. CDC Guideline for Isolation Precautions (2007).',
        'PPI-04' => 'Permenkes RI No. 27 Tahun 2017; WHO. IPC of Epidemic- and Pandemic-Prone Acute Respiratory Infections in Health Care (2014).',
        'PPI-05' => 'Permenkes RI No. 27 Tahun 2017; Permen LHK No. P.56/Menlhk-Setjen/2015; WHO. Safe Management of Wastes from Health-Care Activities, 2nd ed. (2014).',
        'PPI-06' => 'Permenkes RI No. 27 Tahun 2017; Rutala WA, et al. CDC Guideline for Disinfection and Sterilization in Healthcare Facilities (2008).',
        'PPI-07' => 'Permenkes RI No. 27 Tahun 2017; Permenkes RI No. 7 Tahun 2019 tentang Kesehatan Lingkungan Rumah Sakit.',
        'PPI-08' => 'Permenkes RI No. 27 Tahun 2017.',
        'PPI-09' => 'Permenkes RI No. 27 Tahun 2017; WHO. Guidelines on Post-Exposure Prophylaxis for HIV (2014).',
        'PPI-10' => 'Permenkes RI No. 27 Tahun 2017; Siegel JD, et al. CDC Guideline for Isolation Precautions (2007).',
        'PPI-11' => 'Permenkes RI No. 27 Tahun 2017; WHO Best Practices for Injections and Related Procedures Toolkit (2010).',
        'PPI-12' => 'Permenkes RI No. 27 Tahun 2017; Siegel JD, et al. CDC Guideline for Isolation Precautions (2007).',
    ],
];
