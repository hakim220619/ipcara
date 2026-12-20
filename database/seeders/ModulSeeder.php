<?php

namespace Database\Seeders;

use App\Models\Material;
use App\Models\Question;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * 13 komponen PPI (M1–M13) beserta materi ringkas dan 2 latihan soal per modul (database/seeders/data/modul-ppi.php).
 *
 * Topik lama (kode PPI-xx) diubah menjadi kode modul M1–M13; materi lama tetap disimpan tetapi tidak diterbitkan,
 * sehingga mahasiswa hanya melihat materi ringkas sesuai dokumen. Aman dijalankan berulang.
 */
class ModulSeeder extends Seeder
{
    /** Kode topik sebelum alur 13 komponen → kode modul. */
    public const LEGACY_CODES = [
        'M1' => 'PPI-01', 'M2' => 'PPI-02', 'M3' => 'PPI-03', 'M4' => 'PPI-06', 'M5' => 'PPI-07', 'M6' => 'PPI-05',
        'M7' => 'PPI-08', 'M8' => 'PPI-09', 'M9' => 'PPI-10', 'M10' => 'PPI-04', 'M11' => 'PPI-11', 'M12' => 'PPI-12',
    ];

    public function run(): void
    {
        $authorId = User::query()->where('role', 'admin')->value('id');
        $pustaka = require __DIR__.'/data/pustaka-modul.php';

        foreach (require __DIR__.'/data/modul-ppi.php' as $i => $data) {
            [$content, $references] = self::resolveCitations($data['materi']['content'], $pustaka);
            $content = self::versionImages($content);

            $topic = Topic::query()->whereIn('code', array_filter([$data['code'], self::LEGACY_CODES[$data['code']] ?? null]))->first()
                ?? new Topic;

            $topic->fill([
                'code' => $data['code'],
                'title' => $data['title'],
                'slug' => Str::slug($data['code'].' '.$data['title']),
                'description' => $data['description'],
                'learning_objectives' => $data['objectives'],
                'order' => $i + 1,
                'is_published' => true,
                'is_supplementary' => $data['pelengkap'],
            ])->save();

            $material = Material::query()->updateOrCreate(
                ['slug' => Str::slug($data['code'].' '.$data['title'])],
                [
                    'topic_id' => $topic->id,
                    'title' => $data['title'],
                    'type' => 'teks',
                    'level' => 'dasar',
                    'summary' => $data['materi']['summary'],
                    'content' => $content,
                    'references' => $references,
                    'estimated_minutes' => $data['materi']['minutes'],
                    'order' => 1,
                    'is_published' => true,
                    'created_by' => $authorId,
                ],
            );

            // Materi lama topik ini disimpan tetapi tidak lagi ditampilkan.
            Material::query()->where('topic_id', $topic->id)->whereKeyNot($material->id)->update(['is_published' => false]);

            if (! $material->indicators()->exists()) {
                $this->seedPractice($topic, $material, $data, $authorId);
            } else {
                // Perbarui bagian materi yang dirujuk tiap indikator (judul bagian bisa berubah).
                foreach (array_values($data['latihan']) as $i => $latihan) {
                    $material->indicators()->where('order', $i + 1)->update(['section' => $latihan[5]]);
                }
            }
        }
    }

    /**
     * Tambahkan ?v=<waktu ubah file> pada gambar materi agar browser memuat versi terbaru setelah gambar diganti.
     */
    public static function versionImages(string $html): string
    {
        return preg_replace_callback('#src="(/images/materi/[^"?]+)"#', function (array $m): string {
            $path = public_path(ltrim($m[1], '/'));

            return 'src="'.$m[1].(is_file($path) ? '?v='.filemtime($path) : '').'"';
        }, $html);
    }

    /**
     * Ganti {{cite:a,b}} dengan angka superscript sesuai urutan kemunculan sumber, dan kembalikan daftar pustakanya.
     *
     * @param  array<string, string>  $pustaka
     * @return array{0: string, 1: list<string>}
     */
    public static function resolveCitations(string $html, array $pustaka): array
    {
        $order = [];

        $html = preg_replace_callback('/\{\{cite:([^}]+)\}\}/', function (array $m) use (&$order, $pustaka): string {
            $numbers = [];
            foreach (array_map('trim', explode(',', $m[1])) as $key) {
                if (! isset($pustaka[$key])) {
                    throw new \InvalidArgumentException("Pustaka tidak dikenal: {$key}");
                }
                $order[$key] ??= count($order) + 1;
                $numbers[] = $order[$key];
            }
            sort($numbers);

            return '<sup>'.implode(',', $numbers).'</sup>';
        }, $html);

        return [$html, array_values(array_map(fn (string $key) => $pustaka[$key], array_keys($order)))];
    }

    /**
     * 1 soal pengertian + 1 soal kasus, masing-masing satu indikator.
     *
     * @param  array<string, mixed>  $data
     */
    private function seedPractice(Topic $topic, Material $material, array $data, ?int $authorId): void
    {
        $roles = ['pengertian' => ['Soal pengertian', 'mudah'], 'kasus' => ['Soal kasus', 'sedang']];
        $order = 0;

        foreach ($data['latihan'] as $kind => [$text, $options, $answer, $explanation, $source, $section]) {
            [$label, $difficulty] = $roles[$kind];

            $indicator = $material->indicators()->create([
                'description' => $label.': '.$data['title'],
                'section' => $section,
                'order' => ++$order,
            ]);

            $question = Question::query()->create([
                'topic_id' => $topic->id,
                'material_id' => $material->id,
                'indicator_id' => $indicator->id,
                'practice_role' => 'utama',
                'type' => 'pilihan_ganda',
                'difficulty' => $difficulty,
                'question_text' => $text,
                'explanation' => $explanation,
                'source' => $source,
                'points' => 1,
                'created_by' => $authorId,
            ]);

            foreach ($options as $idx => $optionText) {
                $question->options()->create([
                    'label' => chr(65 + $idx),
                    'option_text' => $optionText,
                    'is_correct' => $idx === $answer,
                    'order' => $idx + 1,
                ]);
            }
        }
    }
}
