<?php

namespace Database\Seeders;

use App\Models\Material;
use App\Models\Test;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PpiSeeder extends Seeder
{
    public function run(): void
    {
        $authorId = User::query()->where('role', 'admin')->value('id');

        Test::create([
            'topic_id' => null,
            'kind' => Test::KIND_PRE_TEST,
            'title' => 'Pre-Test SERUNI-IPC',
            'description' => 'Tes awal untuk memetakan kemampuan Anda pada 11 kewaspadaan standar Pencegahan dan Pengendalian Infeksi (PPI).',
            'duration_minutes' => 60,
            'passing_score' => 70,
            'max_attempts' => 1,
            'created_by' => $authorId,
        ]);

        foreach ($this->topics() as $i => $data) {
            $topic = Topic::create([
                'code' => $data['code'],
                'title' => $data['title'],
                'slug' => Str::slug($data['title']),
                'description' => $data['description'],
                'learning_objectives' => $data['objectives'],
                'order' => $i + 1,
                'is_published' => true,
            ]);

            foreach ($data['materials'] as $m => $material) {
                Material::create([
                    'topic_id' => $topic->id,
                    'title' => $material['title'],
                    'slug' => self::materialSlug($data['code'], $material['title']),
                    'type' => $material['type'],
                    'level' => ['dasar', 'menengah', 'lanjut'][$m],
                    'summary' => $material['summary'],
                    'content' => $material['content'],
                    'references' => self::resolveReferences($material['refs']),
                    'video_url' => $material['video'] ?? null,
                    'estimated_minutes' => $material['minutes'],
                    'order' => $m + 1,
                    'is_published' => true,
                    'created_by' => $authorId,
                ]);
            }
        }
    }

    public static function materialSlug(string $topicCode, string $title): string
    {
        return Str::slug($topicCode.' '.$title);
    }

    /**
     * Ubah kunci catalog menjadi entri daftar pustaka lengkap, sesuai urutan nomor sitasi.
     *
     * @param  list<string>  $keys
     * @return list<string>
     */
    public static function resolveReferences(array $keys): array
    {
        $catalog = (require __DIR__.'/data/references.php')['catalog'];

        return array_map(fn (string $key) => $catalog[$key], $keys);
    }

    /**
     * Data topik dan materi PPI. Angka <sup> di konten merujuk urutan `refs` (lihat data/references.php).
     *
     * @return list<array<string, mixed>>
     */
    public function topics(): array
    {
        return [
            [
                'code' => 'PPI-01',
                'title' => 'Pengertian PPI',
                'description' => 'Konsep dasar PPI, HAIs, rantai penularan infeksi, dan kewaspadaan standar.',
                'objectives' => 'Mahasiswa mampu menjelaskan pengertian dan tujuan PPI, jenis HAIs, rantai penularan infeksi, serta komponen kewaspadaan standar.',
                'materials' => [
                    [
                        'title' => 'Konsep Dasar PPI dan HAIs',
                        'type' => 'teks',
                        'minutes' => 10,
                        'summary' => 'Definisi PPI, tujuan, dan jenis Healthcare Associated Infections (HAIs).',
                        'refs' => ['permenkes-27-2017', 'potter-2021'],
                        'content' => <<<'HTML'
<h2>Pengertian PPI</h2>
<p>Pencegahan dan Pengendalian Infeksi (PPI) adalah upaya untuk mencegah dan meminimalkan terjadinya infeksi pada pasien, petugas, pengunjung, dan masyarakat sekitar fasilitas pelayanan kesehatan.<sup>1</sup></p>
<h2>Tujuan PPI</h2>
<ul>
<li>Melindungi pasien, petugas, dan pengunjung dari risiko infeksi.</li>
<li>Menurunkan angka kejadian infeksi terkait pelayanan kesehatan.</li>
<li>Meningkatkan mutu pelayanan dan keselamatan pasien.<sup>1,2</sup></li>
</ul>
<h2>Healthcare Associated Infections (HAIs)</h2>
<p>HAIs adalah infeksi yang terjadi pada pasien selama perawatan di rumah sakit atau fasilitas kesehatan lain, yang tidak ditemukan dan tidak dalam masa inkubasi saat pasien masuk. Infeksi umumnya dikategorikan HAIs bila muncul <strong>48 jam atau lebih</strong> setelah pasien dirawat.<sup>1</sup></p>
<h3>Jenis HAIs yang sering dipantau</h3>
<ul>
<li><strong>VAP</strong> – pneumonia terkait penggunaan ventilator.</li>
<li><strong>IADP</strong> – infeksi aliran darah primer terkait kateter intravaskular.</li>
<li><strong>ISK</strong> – infeksi saluran kemih terkait kateter urin (CAUTI).</li>
<li><strong>IDO</strong> – infeksi daerah operasi.<sup>1</sup></li>
</ul>
HTML,
                    ],
                    [
                        'title' => 'Rantai Penularan Infeksi',
                        'type' => 'teks',
                        'minutes' => 15,
                        'summary' => 'Enam komponen rantai penularan dan cara memutusnya.',
                        'refs' => ['permenkes-27-2017', 'potter-2021'],
                        'content' => <<<'HTML'
<h2>Enam Komponen Rantai Penularan</h2>
<ol>
<li><strong>Agen infeksi</strong> – mikroorganisme penyebab infeksi (bakteri, virus, jamur, parasit).</li>
<li><strong>Reservoir</strong> – tempat agen hidup dan berkembang biak (manusia, alat, air, lingkungan).</li>
<li><strong>Pintu keluar</strong> – jalan keluar agen dari reservoir (saluran napas, darah, luka, feses).</li>
<li><strong>Cara penularan</strong> – kontak, droplet, udara (airborne), vehikulum, dan vektor.</li>
<li><strong>Pintu masuk</strong> – jalan masuk agen ke pejamu (luka, selaput lendir, alat invasif).</li>
<li><strong>Pejamu rentan</strong> – orang dengan daya tahan tubuh rendah, lansia, bayi, pasien dengan alat invasif.<sup>1,2</sup></li>
</ol>
<h2>Memutus Rantai Penularan</h2>
<p>Infeksi dapat dicegah dengan memutus minimal satu mata rantai. Contohnya, kebersihan tangan dan APD memutus <em>cara penularan</em>, sterilisasi alat menghilangkan <em>agen infeksi</em>, dan imunisasi melindungi <em>pejamu rentan</em>.<sup>2</sup></p>
HTML,
                    ],
                    [
                        'title' => 'Kewaspadaan Standar dan Berbasis Transmisi',
                        'type' => 'kasus',
                        'minutes' => 20,
                        'summary' => 'Sebelas komponen kewaspadaan standar dan penerapannya dalam studi kasus.',
                        'refs' => ['permenkes-27-2017', 'siegel-2007'],
                        'content' => <<<'HTML'
<h2>Kewaspadaan Standar</h2>
<p>Kewaspadaan standar diterapkan pada <strong>semua pasien</strong> tanpa memandang diagnosis atau status infeksinya.<sup>1,2</sup> Komponennya:<sup>1</sup></p>
<ol>
<li>Kebersihan tangan</li>
<li>Alat pelindung diri (APD)</li>
<li>Dekontaminasi peralatan perawatan pasien</li>
<li>Pengendalian lingkungan</li>
<li>Pengelolaan limbah</li>
<li>Penatalaksanaan linen</li>
<li>Perlindungan kesehatan petugas</li>
<li>Penempatan pasien</li>
<li>Kebersihan pernapasan / etika batuk dan bersin</li>
<li>Praktik menyuntik yang aman</li>
<li>Praktik lumbal pungsi yang aman</li>
</ol>
<h2>Kewaspadaan Berbasis Transmisi</h2>
<p>Diterapkan sebagai tambahan kewaspadaan standar pada pasien yang diketahui atau dicurigai terinfeksi, yaitu kewaspadaan <strong>kontak</strong>, <strong>droplet</strong>, dan <strong>udara (airborne)</strong>.<sup>1,2</sup></p>
<h2>Studi Kasus</h2>
<p>Tn. A (65 tahun) dirawat dengan stroke dan terpasang kateter urin. Pada hari ke-4 perawatan, pasien demam, urin keruh, dan kultur urin positif. Karena saat masuk tidak ada tanda infeksi, kondisi ini termasuk HAIs jenis ISK terkait kateter.<sup>1</sup> <em>Refleksi:</em> komponen kewaspadaan standar mana yang perlu diperkuat oleh tim perawat?</p>
HTML,
                    ],
                ],
            ],
            [
                'code' => 'PPI-02',
                'title' => 'Hand Hygiene',
                'description' => 'Lima momen kebersihan tangan WHO, teknik handrub dan handwash.',
                'objectives' => 'Mahasiswa mampu melakukan kebersihan tangan dengan teknik yang benar pada lima momen WHO.',
                'materials' => [
                    [
                        'title' => 'Handrub dan Handwash',
                        'type' => 'teks',
                        'minutes' => 10,
                        'summary' => 'Perbedaan handrub berbasis alkohol dan cuci tangan dengan sabun serta kapan menggunakannya.',
                        'refs' => ['who-hand-hygiene-2009', 'permenkes-27-2017'],
                        'content' => <<<'HTML'
<h2>Pengertian</h2>
<p>Kebersihan tangan (<em>hand hygiene</em>) adalah upaya membersihkan tangan untuk menghilangkan kotoran dan mengurangi mikroorganisme. Ini adalah cara paling sederhana dan efektif untuk mencegah HAIs.<sup>1,2</sup></p>
<h2>Dua Metode</h2>
<ul>
<li><strong>Handrub</strong> – menggosok tangan dengan cairan berbasis alkohol selama <strong>20–30 detik</strong>. Digunakan bila tangan tidak tampak kotor.<sup>1</sup></li>
<li><strong>Handwash</strong> – mencuci tangan dengan sabun dan air mengalir selama <strong>40–60 detik</strong>.<sup>1</sup></li>
</ul>
<h2>Wajib Handwash bila</h2>
<ul>
<li>Tangan tampak kotor atau terkena darah/cairan tubuh.</li>
<li>Setelah dari toilet.</li>
<li>Setelah merawat pasien dengan infeksi pembentuk spora (mis. <em>Clostridioides difficile</em>).<sup>1</sup></li>
</ul>
<h2>Persiapan</h2>
<p>Kuku pendek dan bersih, tidak memakai cat kuku, cincin, gelang, atau jam tangan saat merawat pasien.<sup>1,2</sup></p>
HTML,
                    ],
                    [
                        'title' => 'Lima Momen Kebersihan Tangan WHO',
                        'type' => 'teks',
                        'minutes' => 15,
                        'summary' => 'Kapan tepatnya perawat wajib melakukan kebersihan tangan.',
                        'refs' => ['who-hand-hygiene-2009', 'permenkes-27-2017'],
                        'content' => <<<'HTML'
<h2>Lima Momen</h2>
<ol>
<li><strong>Sebelum kontak dengan pasien</strong> – melindungi pasien dari kuman di tangan petugas.</li>
<li><strong>Sebelum tindakan aseptik</strong> – mis. memasang infus, kateter urin, merawat luka.</li>
<li><strong>Setelah terpapar cairan tubuh pasien</strong> – mis. setelah mengambil darah atau membuang urin.</li>
<li><strong>Setelah kontak dengan pasien</strong> – mis. setelah mengukur tanda vital.</li>
<li><strong>Setelah kontak dengan lingkungan sekitar pasien</strong> – mis. setelah merapikan tempat tidur, walau tidak menyentuh pasien.<sup>1,2</sup></li>
</ol>
<h2>Sarung Tangan Tidak Menggantikan Kebersihan Tangan</h2>
<p>Lakukan kebersihan tangan sebelum memakai dan segera setelah melepas sarung tangan.<sup>1</sup></p>
HTML,
                    ],
                    [
                        'title' => 'Enam Langkah dan Studi Kasus Kepatuhan',
                        'type' => 'kasus',
                        'minutes' => 20,
                        // Video demonstrasi 6 langkah cuci tangan WHO (Adi Husada Cancer Center).
                        'video' => 'https://www.youtube.com/watch?v=5BqEhu1Tuow',
                        'summary' => 'Teknik enam langkah WHO dan analisis kasus kepatuhan kebersihan tangan.',
                        'refs' => ['who-hand-hygiene-2009', 'permenkes-27-2017'],
                        'content' => <<<'HTML'
<h2>Enam Langkah WHO</h2>
<ol>
<li>Tuang cairan/sabun, gosok kedua telapak tangan.</li>
<li>Gosok punggung tangan dan sela-sela jari bergantian.</li>
<li>Gosok telapak tangan dan sela-sela jari dengan jari saling mengait.</li>
<li>Gosok punggung jari dengan posisi jari saling mengunci.</li>
<li>Gosok ibu jari secara berputar dalam genggaman tangan lainnya.</li>
<li>Gosok ujung jari pada telapak tangan dengan gerakan memutar.<sup>1,2</sup></li>
</ol>
<h2>Studi Kasus</h2>
<p>Saat audit, perawat B terlihat langsung memasang kateter urin setelah menulis catatan di nurse station, lalu merapikan linen pasien dan keluar ruangan tanpa kebersihan tangan. <em>Analisis:</em> perawat melewatkan <strong>momen 2</strong> (sebelum tindakan aseptik) dan <strong>momen 5</strong> (setelah kontak dengan lingkungan pasien). Rencanakan edukasi dan umpan balik audit untuk meningkatkan kepatuhan.<sup>1</sup></p>
HTML,
                    ],
                ],
            ],
            [
                'code' => 'PPI-03',
                'title' => 'Penggunaan APD',
                'description' => 'Jenis, pemilihan, urutan pemakaian, dan pelepasan alat pelindung diri.',
                'objectives' => 'Mahasiswa mampu memilih, memakai, dan melepas APD dengan benar sesuai risiko paparan.',
                'materials' => [
                    [
                        'title' => 'Jenis dan Pemilihan APD',
                        'type' => 'teks',
                        'minutes' => 10,
                        'summary' => 'Macam-macam APD dan prinsip pemilihannya berdasarkan penilaian risiko.',
                        'refs' => ['permenkes-27-2017', 'siegel-2007'],
                        'content' => <<<'HTML'
<h2>Pengertian</h2>
<p>Alat Pelindung Diri (APD) adalah perlengkapan yang melindungi kulit dan selaput lendir petugas dari paparan darah, cairan tubuh, dan agen infeksius.<sup>1</sup></p>
<h2>Jenis APD</h2>
<ul>
<li><strong>Sarung tangan</strong> – steril (tindakan aseptik) dan non-steril (pemeriksaan).</li>
<li><strong>Masker</strong> – masker bedah untuk droplet; respirator N95 untuk penularan udara.</li>
<li><strong>Pelindung mata/wajah</strong> – goggle atau face shield untuk risiko percikan.</li>
<li><strong>Gaun/apron</strong> – melindungi kulit dan pakaian.</li>
<li><strong>Penutup kepala dan pelindung kaki</strong>.<sup>1,2</sup></li>
</ul>
<h2>Prinsip Pemilihan</h2>
<p>APD dipilih berdasarkan <strong>penilaian risiko</strong>: jenis tindakan, kemungkinan paparan darah/cairan tubuh, dan cara penularan penyakit pasien.<sup>1,2</sup></p>
HTML,
                    ],
                    [
                        'title' => 'Urutan Memakai dan Melepas APD',
                        'type' => 'teks',
                        'minutes' => 15,
                        'summary' => 'Langkah donning dan doffing yang aman untuk mencegah kontaminasi diri.',
                        'refs' => ['siegel-2007', 'permenkes-27-2017'],
                        'content' => <<<'HTML'
<h2>Memakai APD (Donning)</h2>
<ol>
<li>Kebersihan tangan</li>
<li>Gaun</li>
<li>Masker atau respirator</li>
<li>Goggle atau face shield</li>
<li>Sarung tangan (menutupi ujung lengan gaun)<sup>1,2</sup></li>
</ol>
<h2>Melepas APD (Doffing)</h2>
<ol>
<li>Sarung tangan</li>
<li>Goggle atau face shield</li>
<li>Gaun</li>
<li>Masker atau respirator (dilepas terakhir, di luar ruang pasien)</li>
<li>Kebersihan tangan<sup>1,2</sup></li>
</ol>
<p>Prinsip: bagian luar APD dianggap terkontaminasi, jadi jangan menyentuhnya dengan tangan tanpa pelindung.<sup>1</sup></p>
HTML,
                    ],
                    [
                        'title' => 'APD Sesuai Transmisi dan Studi Kasus',
                        'type' => 'kasus',
                        'minutes' => 20,
                        'summary' => 'Memilih APD untuk kewaspadaan kontak, droplet, dan airborne.',
                        'refs' => ['siegel-2007', 'who-ari-2014', 'permenkes-27-2017'],
                        'content' => <<<'HTML'
<h2>APD Berdasarkan Transmisi</h2>
<ul>
<li><strong>Kontak</strong> (mis. MRSA): sarung tangan dan gaun.</li>
<li><strong>Droplet</strong> (mis. influenza): masker bedah saat berada dalam jarak dekat.</li>
<li><strong>Airborne</strong> (mis. TB paru, campak): respirator N95, pasien di ruang bertekanan negatif.<sup>1,3</sup></li>
</ul>
<h2>Seal Check Respirator</h2>
<p>Setiap kali memakai respirator N95, lakukan <em>seal check</em>: tutup permukaan respirator dengan kedua tangan, lalu tarik dan embuskan napas untuk memastikan tidak ada udara bocor di tepinya.<sup>2</sup></p>
<h2>Studi Kasus</h2>
<p>Perawat C akan melakukan pengisapan lendir (suction) terbuka pada pasien pneumonia. Tindakan ini berisiko percikan, sehingga perawat perlu sarung tangan, gaun, masker, dan pelindung mata/face shield.<sup>1,2</sup></p>
HTML,
                    ],
                ],
            ],
            [
                'code' => 'PPI-04',
                'title' => 'Etika Batuk',
                'description' => 'Kebersihan pernapasan serta etika batuk dan bersin di fasilitas kesehatan.',
                'objectives' => 'Mahasiswa mampu menerapkan dan mengedukasi etika batuk dan bersin kepada pasien, pengunjung, dan petugas.',
                'materials' => [
                    [
                        'title' => 'Pengertian dan Cara Etika Batuk',
                        'type' => 'teks',
                        'minutes' => 10,
                        'summary' => 'Tata cara batuk dan bersin yang benar untuk mencegah penularan.',
                        'refs' => ['permenkes-27-2017', 'who-ari-2014'],
                        'content' => <<<'HTML'
<h2>Pengertian</h2>
<p>Etika batuk dan bersin adalah tata cara batuk atau bersin yang benar untuk mencegah penyebaran mikroorganisme melalui droplet dan udara. Etika batuk termasuk komponen kewaspadaan standar, yaitu <strong>kebersihan pernapasan</strong> (<em>respiratory hygiene</em>).<sup>1</sup></p>
<h2>Cara yang Benar</h2>
<ol>
<li>Tutup hidung dan mulut dengan tisu saat batuk atau bersin.</li>
<li>Bila tidak ada tisu, tutup dengan <strong>lengan atas bagian dalam</strong>, bukan telapak tangan.</li>
<li>Buang tisu ke tempat sampah (di fasyankes: tempat sampah infeksius).</li>
<li>Lakukan kebersihan tangan setelahnya.</li>
<li>Gunakan masker bila sedang batuk atau pilek.<sup>1,2</sup></li>
</ol>
HTML,
                    ],
                    [
                        'title' => 'Fasilitas dan Edukasi Etika Batuk',
                        'type' => 'teks',
                        'minutes' => 15,
                        'summary' => 'Sarana pendukung dan edukasi bagi pasien serta pengunjung.',
                        'refs' => ['who-ari-2014', 'permenkes-27-2017'],
                        'content' => <<<'HTML'
<h2>Fasilitas Pendukung</h2>
<p>Fasilitas pelayanan kesehatan perlu menyediakan tisu, masker, handrub atau wastafel, tempat sampah, serta poster etika batuk di area tunggu dan pintu masuk.<sup>1,2</sup></p>
<h2>Jaga Jarak</h2>
<p>Droplet umumnya jatuh dalam jarak sekitar 1 meter, sehingga pasien dengan gejala batuk ditempatkan berjarak <strong>minimal 1 meter</strong> dari pasien lain.<sup>1</sup></p>
<h2>Edukasi</h2>
<p>Perawat berperan mengedukasi pasien dan pengunjung dengan bahasa sederhana dan contoh langsung. Petugas yang batuk atau pilek tetap memakai masker bedah, menerapkan etika batuk, dan menjaga kebersihan tangan.<sup>2</sup></p>
HTML,
                    ],
                    [
                        'title' => 'Penerapan di Fasyankes dan Studi Kasus',
                        'type' => 'kasus',
                        'minutes' => 20,
                        'summary' => 'Skrining pasien batuk, pemisahan area, dan kasus edukasi pengunjung.',
                        'refs' => ['who-ari-2014', 'permenkes-27-2017'],
                        'content' => <<<'HTML'
<h2>Penerapan di Fasyankes</h2>
<ul>
<li>Skrining gejala batuk di pintu masuk atau triase.</li>
<li>Pasien batuk diberi masker dan diarahkan ke area tunggu terpisah.</li>
<li>Pasien suspek TB diprioritaskan pemeriksaannya untuk mengurangi waktu tunggu.<sup>1,2</sup></li>
</ul>
<h2>Studi Kasus</h2>
<p>Seorang pengunjung batuk-batuk di bangsal, menutup mulut dengan telapak tangan, lalu memegang gagang pintu. Perawat mendekat dengan sopan, memberikan masker, mengajarkan cara menutup batuk dengan tisu atau lengan atas bagian dalam, menunjukkan tempat sampah, dan mengajak pengunjung membersihkan tangan dengan handrub.<sup>2</sup></p>
HTML,
                    ],
                ],
            ],
            [
                'code' => 'PPI-05',
                'title' => 'Pengelolaan Limbah',
                'description' => 'Pemilahan limbah fasyankes, benda tajam, dan penanganan pajanan.',
                'objectives' => 'Mahasiswa mampu memilah limbah sesuai jenisnya, mengelola benda tajam, dan menangani pajanan dengan benar.',
                'materials' => [
                    [
                        'title' => 'Jenis Limbah dan Kode Warna',
                        'type' => 'teks',
                        'minutes' => 10,
                        'summary' => 'Penggolongan limbah fasyankes dan warna kantong/wadahnya.',
                        'refs' => ['permenlhk-56-2015', 'permenkes-27-2017', 'permenkes-7-2019'],
                        'content' => <<<'HTML'
<h2>Jenis Limbah Fasyankes</h2>
<ul>
<li><strong>Infeksius</strong> – terkontaminasi darah/cairan tubuh: kasa bekas, sarung tangan bekas → kantong <strong>kuning</strong>.</li>
<li><strong>Non-infeksius (domestik)</strong> – kertas, plastik bersih, sisa makanan → kantong <strong>hitam</strong>.<sup>2,3</sup></li>
<li><strong>Benda tajam</strong> – jarum, pisau bedah, ampul → <strong>wadah tahan tusuk (safety box)</strong>.</li>
<li><strong>Sitotoksik</strong> – sisa obat kemoterapi → kantong <strong>ungu</strong>.</li>
<li><strong>Radioaktif</strong> → kantong <strong>merah</strong>.</li>
<li><strong>Farmasi dan kimia</strong> – obat kedaluwarsa → kantong <strong>coklat</strong>.<sup>1</sup></li>
</ul>
HTML,
                    ],
                    [
                        'title' => 'Pemilahan dan Pengelolaan Benda Tajam',
                        'type' => 'teks',
                        'minutes' => 15,
                        'summary' => 'Pemilahan di sumber, penggunaan safety box, dan alur pengelolaan limbah.',
                        'refs' => ['who-waste-2014', 'permenkes-27-2017', 'permenlhk-56-2015'],
                        'content' => <<<'HTML'
<h2>Pemilahan di Sumber</h2>
<p>Limbah dipilah <strong>di tempat limbah dihasilkan</strong> (mis. di troli tindakan atau ruang pasien), bukan di tempat penampungan.<sup>1,2</sup></p>
<h2>Benda Tajam</h2>
<ul>
<li>Letakkan safety box dekat area tindakan.</li>
<li><strong>Jangan menutup kembali jarum (no recapping)</strong> dengan dua tangan.<sup>2</sup></li>
<li>Tutup dan ganti safety box bila sudah terisi <strong>3/4 bagian</strong>.<sup>1,2</sup></li>
</ul>
<h2>Alur Pengelolaan</h2>
<p>Pemilahan → pewadahan → pengangkutan internal dengan troli tertutup → penyimpanan sementara (TPS) → pengolahan/pemusnahan (insinerator atau autoclave) oleh pihak berizin.<sup>1,3</sup></p>
HTML,
                    ],
                    [
                        'title' => 'Penanganan Pajanan dan Tumpahan',
                        'type' => 'kasus',
                        'minutes' => 20,
                        'summary' => 'Langkah setelah tertusuk jarum dan penanganan tumpahan darah.',
                        'refs' => ['permenkes-27-2017', 'who-pep-2014'],
                        'content' => <<<'HTML'
<h2>Tertusuk Jarum Bekas Pasien</h2>
<ol>
<li>Segera cuci luka dengan sabun dan air mengalir. Jangan dipencet atau dihisap.</li>
<li>Bila terpercik ke mata atau mulut, bilas dengan air mengalir.</li>
<li>Laporkan ke atasan dan Tim PPI.</li>
<li>Evaluasi status sumber pajanan (HIV, hepatitis B, hepatitis C).<sup>1</sup></li>
<li>Profilaksis pasca pajanan (PPP) HIV diberikan sesegera mungkin, idealnya <strong>&lt; 4 jam</strong> dan tidak lebih dari <strong>72 jam</strong>.<sup>1,2</sup></li>
</ol>
<h2>Tumpahan Darah</h2>
<p>Gunakan <em>spill kit</em>: pakai APD, serap tumpahan dengan bahan penyerap, bersihkan, lalu disinfeksi dengan larutan klorin 0,5%. Buang bahan bekas ke kantong kuning.<sup>1</sup></p>
<h2>Studi Kasus</h2>
<p>Perawat D tertusuk jarum setelah menyuntik pasien dengan status hepatitis B yang tidak diketahui. Susun langkah penanganan yang tepat sesuai prosedur di atas.</p>
HTML,
                    ],
                ],
            ],
        ];
    }
}
