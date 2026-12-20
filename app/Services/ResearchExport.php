<?php

namespace App\Services;

use App\Models\AttemptAnswer;
use App\Models\MaterialPracticeAttempt;
use App\Models\MaterialProgress;
use App\Models\Question;
use App\Models\Test;
use App\Models\TestAttempt;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Support\Collection;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Ekspor data penelitian ke Excel:
 * - complete(): data lengkap yang mudah dibaca (beberapa sheet, label dalam bahasa Indonesia).
 * - spss(): satu baris per mahasiswa, nama variabel sesuai aturan SPSS, nilai berkode angka, plus sheet Codebook.
 *
 * Pre-test dan post-test memakai instrumen yang sama, sehingga nomor butir (P01–P25, S01–S34) sama di keduanya.
 * Bila mahasiswa mengerjakan tes lebih dari sekali, yang dipakai adalah percobaan terakhir yang selesai.
 */
class ResearchExport
{
    /** @var Collection<int, User> */
    private Collection $students;

    /** @var Collection<int, Question> soal pengetahuan berurutan (P01, P02, ...) */
    private Collection $knowledge;

    /** @var Collection<int, Question> butir sikap ASPS berurutan (S01, S02, ...) */
    private Collection $attitude;

    /** @var list<string> nama dimensi ASPS berurutan */
    private array $dimensions;

    /** @var Collection<int, Topic> */
    private Collection $topics;

    /** @var array<int, array{pre: ?array<string, mixed>, post: ?array<string, mixed>}> metrik tes per mahasiswa */
    private array $results = [];

    private ?Test $preTest;

    private ?Test $postTest;

    public function __construct()
    {
        $this->preTest = Test::query()->where('kind', Test::KIND_PRE_TEST)->first();
        $this->postTest = Test::query()->where('kind', Test::KIND_POST_TEST)->first();
        $this->topics = Topic::query()->where('is_published', true)->orderBy('order')->get();
        $this->students = User::query()->where('role', 'mahasiswa')->orderBy('name')->get();

        $with = ['options', 'topics:id,code', 'topic:id,code,title'];
        $questions = $this->preTest?->questions()->with($with)->get() ?? collect();
        if ($this->postTest) {
            $questions = $questions->concat(
                $this->postTest->questions()->with($with)->get()->whereNotIn('id', $questions->pluck('id'))
            );
        }
        [$attitude, $knowledge] = $questions->partition(fn (Question $q) => $q->isAttitude());
        $this->knowledge = $knowledge->values();
        $this->attitude = $attitude->values();
        $this->dimensions = $this->attitude->pluck('subscale')->filter()->unique()->values()->all();

        $attempts = TestAttempt::query()
            ->where('status', 'completed')
            ->whereIn('test_id', array_filter([$this->preTest?->id, $this->postTest?->id]))
            ->with('answers.option')
            ->orderBy('id')
            ->get()
            ->groupBy('user_id');

        foreach ($this->students as $student) {
            $own = $attempts[$student->id] ?? collect();
            $this->results[$student->id] = [
                'pre' => $this->metrics($own->where('test_id', $this->preTest?->id)->last()),
                'post' => $this->metrics($own->where('test_id', $this->postTest?->id)->last()),
            ];
        }
    }

    public function studentCount(): int
    {
        return $this->students->count();
    }

    /**
     * @return array{pre: int, post: int}
     */
    public function completedCounts(): array
    {
        return [
            'pre' => collect($this->results)->whereNotNull('pre')->count(),
            'post' => collect($this->results)->whereNotNull('post')->count(),
        ];
    }

    // ------------------------------------------------------------------
    // Excel lengkap
    // ------------------------------------------------------------------

    public function complete(): Spreadsheet
    {
        $book = $this->newBook('Data Lengkap SERUNI-IPC');

        $this->sheet($book, 'Responden', [
            'No', 'Nama', 'NIM', 'Username', 'Email', 'Jenis Kelamin', 'Usia', 'Semester', 'Program Studi', 'No. HP',
            'Pernah Pembelajaran PPI', 'Pernah Praktik di RS', 'Tanggal Daftar',
        ], $this->students->values()->map(fn (User $u, int $i) => [
            $i + 1, $u->name, $u->nim, $u->username, $u->email, $this->genderLabel($u->jenis_kelamin), $u->usia, $u->semester,
            $u->program_studi, $u->no_hp, $this->yesNo($u->pernah_pembelajaran_ppi), $this->yesNo($u->pernah_praktik_rs),
            $u->created_at?->format('Y-m-d H:i'),
        ])->all(), first: true, text: [3, 10]);

        $this->sheet($book, 'Ringkasan Nilai', [
            'No', 'Nama', 'NIM',
            'Pre-test: Tanggal', 'Pre-test: Durasi (menit)', 'Pre-test: Benar (dari '.$this->knowledge->count().')', 'Pre-test: Skor Pengetahuan (0–100)', 'Pre-test: Status KKM', 'Pre-test: Skor Sikap ASPS',
            'Post-test: Tanggal', 'Post-test: Durasi (menit)', 'Post-test: Benar (dari '.$this->knowledge->count().')', 'Post-test: Skor Pengetahuan (0–100)', 'Post-test: Status KKM', 'Post-test: Skor Sikap ASPS',
            'Selisih Skor Pengetahuan (Post − Pre)', 'Selisih Skor Sikap (Post − Pre)', 'Materi Wajib Tuntas', 'Jumlah Materi Wajib', 'Jumlah Latihan Materi',
        ], $this->students->values()->map(function (User $u, int $i) {
            [$pre, $post] = [$this->results[$u->id]['pre'], $this->results[$u->id]['post']];
            $completion = $u->materialCompletion();

            return [
                $i + 1, $u->name, $u->nim,
                ...$this->summaryCells($pre), ...$this->summaryCells($post),
                $this->diff($post['score'] ?? null, $pre['score'] ?? null),
                $this->diff($post['attitude'] ?? null, $pre['attitude'] ?? null),
                $completion['completed'], $completion['total'],
                MaterialPracticeAttempt::query()->where('user_id', $u->id)->where('status', 'completed')->count(),
            ];
        })->all(), text: [3]);

        $moduleHeader = ['No', 'Nama', 'NIM'];
        foreach ($this->topics as $topic) {
            $moduleHeader[] = "{$topic->code} {$topic->title} — Pre";
            $moduleHeader[] = "{$topic->code} {$topic->title} — Post";
        }
        $this->sheet($book, 'Nilai per Modul', $moduleHeader, $this->students->values()->map(function (User $u, int $i) {
            $row = [$i + 1, $u->name, $u->nim];
            foreach ($this->topics as $topic) {
                $row[] = $this->results[$u->id]['pre']['modules'][$topic->id] ?? null;
                $row[] = $this->results[$u->id]['post']['modules'][$topic->id] ?? null;
            }

            return $row;
        })->all(), text: [3]);

        $attitudeRows = [];
        foreach ($this->students as $u) {
            foreach (['pre' => 'Pre-test', 'post' => 'Post-test'] as $kind => $label) {
                $m = $this->results[$u->id][$kind];
                if ($m) {
                    $attitudeRows[] = [$u->name, $u->nim, $label, ...array_map(fn ($d) => $m['dimensions'][$d], $this->dimensions), $m['attitude']];
                }
            }
        }
        $this->sheet($book, 'Sikap ASPS per Dimensi', ['Nama', 'NIM', 'Tes', ...$this->dimensions, 'Total ASPS (34–170)'], $attitudeRows, text: [2]);

        $knowledgeRows = [];
        $attitudeItemRows = [];
        foreach ($this->students as $u) {
            foreach (['pre' => 'Pre-test', 'post' => 'Post-test'] as $kind => $label) {
                $m = $this->results[$u->id][$kind];
                if (! $m) {
                    continue;
                }
                foreach ($this->knowledge as $i => $q) {
                    $answer = $m['answers'][$q->id] ?? null;
                    $correct = $q->options->firstWhere('is_correct', true);
                    $knowledgeRows[] = [
                        $u->name, $u->nim, $label, $i + 1, $this->moduleCodes($q), $q->question_text,
                        $answer?->option ? "{$answer->option->label}. {$answer->option->option_text}" : '(tidak dijawab)',
                        $correct ? "{$correct->label}. {$correct->option_text}" : null,
                        $answer?->is_correct ? 'Benar' : 'Salah',
                    ];
                }
                foreach ($this->attitude as $i => $q) {
                    $answer = $m['answers'][$q->id] ?? null;
                    $attitudeItemRows[] = [
                        $u->name, $u->nim, $label, $i + 1, $q->subscale, $q->question_text,
                        $answer?->option ? (int) $answer->option->label : null, $answer?->option?->option_text,
                        $q->is_reverse ? 'Ya' : 'Tidak', $q->attitudeValue($answer?->option),
                    ];
                }
            }
        }
        $this->sheet($book, 'Jawaban Pengetahuan', ['Nama', 'NIM', 'Tes', 'No. Soal', 'Modul', 'Pertanyaan', 'Jawaban Dipilih', 'Kunci Jawaban', 'Hasil'],
            $knowledgeRows, text: [2], wide: [6 => 60, 7 => 40, 8 => 40]);
        $this->sheet($book, 'Jawaban Sikap ASPS', ['Nama', 'NIM', 'Tes', 'No. Butir', 'Dimensi', 'Pernyataan', 'Jawaban (1–5)', 'Keterangan Jawaban', 'Butir Negatif', 'Skor Butir'],
            $attitudeItemRows, text: [2], wide: [6 => 60]);

        $required = [];
        $this->sheet($book, 'Progres Materi', [
            'Nama', 'NIM', 'Modul', 'Materi', 'Materi Wajib', 'Status Baca', 'Status Penguasaan', 'Jumlah Latihan', 'Skor Latihan Terakhir',
            'Waktu Belajar (menit)', 'Mulai', 'Selesai Dibaca', 'Tercapai Mastery',
        ], MaterialProgress::query()
            ->with('material.topic', 'user')
            ->whereIn('user_id', $this->students->pluck('id'))
            ->get()
            ->sortBy(fn (MaterialProgress $p) => [$p->user?->name, $p->material?->topic?->order])
            ->map(function (MaterialProgress $p) use (&$required) {
                $required[$p->user_id] ??= $p->user->requiredMaterialIds();

                return [
                    $p->user?->name, $p->user?->nim, $p->material?->topic?->code, $p->material?->title,
                    $required[$p->user_id]->contains($p->material_id) ? 'Ya' : 'Tidak',
                    $p->status, $p->mastery_status, $p->practice_attempts, $p->last_practice_score !== null ? (float) $p->last_practice_score : null,
                    $p->time_spent_seconds !== null ? round($p->time_spent_seconds / 60, 1) : null,
                    $p->started_at?->format('Y-m-d H:i'), $p->completed_at?->format('Y-m-d H:i'), $p->mastered_at?->format('Y-m-d H:i'),
                ];
            })->values()->all(), text: [2], wide: [4 => 40]);

        $this->sheet($book, 'Latihan Materi', [
            'Nama', 'NIM', 'Modul', 'Materi', 'Putaran', 'Percobaan ke-', 'Benar', 'Jumlah Soal', 'Skor', 'Hasil', 'Durasi (menit)', 'Selesai',
        ], MaterialPracticeAttempt::query()
            ->with('material.topic', 'user')
            ->whereIn('user_id', $this->students->pluck('id'))
            ->where('status', 'completed')
            ->orderBy('id')
            ->get()
            ->sortBy(fn (MaterialPracticeAttempt $a) => [$a->user?->name, $a->material?->topic?->order, $a->id])
            ->map(fn (MaterialPracticeAttempt $a) => [
                $a->user?->name, $a->user?->nim, $a->material?->topic?->code, $a->material?->title, $a->round, $a->attempt_number,
                $a->correct_count, $a->total_questions, $a->score !== null ? (float) $a->score : null, $a->outcome,
                $a->duration_seconds !== null ? round($a->duration_seconds / 60, 1) : null, $a->finished_at?->format('Y-m-d H:i'),
            ])->values()->all(), text: [2], wide: [4 => 40]);

        $book->setActiveSheetIndex(0);

        return $book;
    }

    // ------------------------------------------------------------------
    // Excel untuk SPSS
    // ------------------------------------------------------------------

    public function spss(): Spreadsheet
    {
        $book = $this->newBook('Data SPSS SERUNI-IPC');
        $variables = $this->spssVariables();

        $rows = $this->students->values()->map(fn (User $u, int $i) => array_map(
            fn (array $v) => $v['value']($u, $i),
            $variables,
        ))->all();

        $data = $this->sheet($book, 'Data', array_column($variables, 'name'), $rows, first: true, text: [2], style: false);
        $data->getStyle('1:1')->getFont()->setBold(true);

        $this->sheet($book, 'Codebook', ['Variabel', 'Label', 'Kode Nilai / Satuan', 'Catatan'], array_map(
            fn (array $v) => [$v['name'], $v['label'], $v['values'] ?? null, $v['note'] ?? null],
            $variables,
        ), wide: [2 => 60, 3 => 45, 4 => 50]);

        $this->sheet($book, 'Petunjuk', ['Petunjuk impor ke SPSS'], array_map(fn ($line) => [$line], [
            '1. Di SPSS pilih File → Import Data → Excel, lalu pilih file ini.',
            '2. Pilih worksheet "Data" dan centang "Read variable names from the first row of data".',
            '3. Sel kosong = data hilang (system-missing), misalnya mahasiswa yang belum mengerjakan post-test.',
            '4. Label variabel dan kode nilai ada di sheet "Codebook"; masukkan ke Variable View (kolom Label dan Values) bila diperlukan.',
            '5. Butir ASPS (S01–S34) berisi jawaban asli 1–5. Butir negatif ditandai di Codebook dan sudah diskor terbalik (6 − nilai) pada variabel skor dimensi dan total ASPS.',
            '6. Pre-test dan post-test memakai instrumen yang sama sehingga nomor butirnya sama; cocok untuk uji berpasangan (paired t-test / Wilcoxon).',
        ]), wide: [1 => 110]);

        $book->setActiveSheetIndex(0);

        return $book;
    }

    /**
     * Definisi variabel SPSS: nama, label, kode nilai, catatan, dan cara mengambil nilainya.
     *
     * @return list<array{name: string, label: string, values?: string, note?: string, value: callable(User, int): mixed}>
     */
    private function spssVariables(): array
    {
        $vars = [
            ['name' => 'ID', 'label' => 'Nomor responden', 'value' => fn (User $u, int $i) => $i + 1],
            ['name' => 'NIM', 'label' => 'Nomor induk mahasiswa', 'note' => 'Teks (string)', 'value' => fn (User $u) => $u->nim],
            ['name' => 'JK', 'label' => 'Jenis kelamin', 'values' => '1 = Laki-laki; 2 = Perempuan',
                'value' => fn (User $u) => match ($u->jenis_kelamin) {
                    'L' => 1, 'P' => 2, default => null,
                }],
            ['name' => 'USIA', 'label' => 'Usia', 'values' => 'Tahun', 'value' => fn (User $u) => $u->usia],
            ['name' => 'SEMESTER', 'label' => 'Semester', 'values' => '1–8', 'value' => fn (User $u) => $u->semester],
            ['name' => 'RIW_PPI', 'label' => 'Pernah mendapat pembelajaran PPI', 'values' => '1 = Pernah; 0 = Tidak pernah',
                'value' => fn (User $u) => $u->pernah_pembelajaran_ppi === null ? null : (int) $u->pernah_pembelajaran_ppi],
            ['name' => 'RIW_RS', 'label' => 'Pernah praktik di rumah sakit', 'values' => '1 = Pernah; 0 = Tidak pernah',
                'value' => fn (User $u) => $u->pernah_praktik_rs === null ? null : (int) $u->pernah_praktik_rs],
        ];

        foreach (['pre' => ['PRE', 'Pre-test'], 'post' => ['POST', 'Post-test']] as $kind => [$prefix, $label]) {
            $get = fn (User $u, string $key) => $this->results[$u->id][$kind][$key] ?? null;

            foreach ($this->knowledge as $i => $q) {
                $no = $i + 1;
                $vars[] = [
                    'name' => sprintf('%s_P%02d', $prefix, $no),
                    'label' => "{$label} soal pengetahuan no. {$no} ({$this->moduleCodes($q)})",
                    'values' => '1 = Benar; 0 = Salah',
                    'note' => $i === 0 && $kind === 'pre' ? 'Soal tidak dijawab dihitung salah (0)' : null,
                    'value' => fn (User $u) => $this->results[$u->id][$kind]['items'][$q->id] ?? null,
                ];
            }
            $vars[] = ['name' => "{$prefix}_BENAR", 'label' => "{$label} jumlah jawaban benar", 'values' => '0–'.$this->knowledge->count(), 'value' => fn (User $u) => $get($u, 'correct')];
            $vars[] = ['name' => "{$prefix}_PENG", 'label' => "{$label} skor pengetahuan", 'values' => '0–100 (benar × 4)', 'value' => fn (User $u) => $get($u, 'score')];
            $vars[] = ['name' => "{$prefix}_LULUS", 'label' => "{$label} status KKM", 'values' => '1 = Mencapai KKM; 0 = Belum', 'value' => fn (User $u) => $get($u, 'passed')];

            foreach ($this->attitude as $i => $q) {
                $no = $i + 1;
                $vars[] = [
                    'name' => sprintf('%s_S%02d', $prefix, $no),
                    'label' => "{$label} ASPS butir {$no} ({$q->subscale})",
                    'values' => '1 = Sangat Tidak Setuju; 2 = Tidak Setuju; 3 = Ragu-ragu/Netral; 4 = Setuju; 5 = Sangat Setuju',
                    'note' => $q->is_reverse ? 'Butir negatif: diskor terbalik (6 − nilai) dalam skor dimensi & total' : 'Butir positif',
                    'value' => fn (User $u) => $this->results[$u->id][$kind]['attitude_raw'][$q->id] ?? null,
                ];
            }
            foreach ($this->dimensions as $d => $dimension) {
                $count = $this->attitude->where('subscale', $dimension)->count();
                $vars[] = [
                    'name' => "{$prefix}_ASPS_D".($d + 1),
                    'label' => "{$label} ASPS dimensi: {$dimension}",
                    'values' => "{$count}–".($count * 5),
                    'value' => fn (User $u) => $this->results[$u->id][$kind]['dimensions'][$dimension] ?? null,
                ];
            }
            $vars[] = ['name' => "{$prefix}_ASPS", 'label' => "{$label} skor total sikap ASPS", 'values' => $this->attitude->count().'–'.($this->attitude->count() * 5), 'value' => fn (User $u) => $get($u, 'attitude')];

            foreach ($this->topics as $topic) {
                $vars[] = [
                    'name' => sprintf('%s_M%02d', $prefix, (int) substr($topic->code, 1)),
                    'label' => "{$label} nilai modul {$topic->code} {$topic->title}",
                    'values' => '0–100',
                    'note' => 'Kosong bila modul tidak diukur langsung oleh soal pengetahuan',
                    'value' => fn (User $u) => $this->results[$u->id][$kind]['modules'][$topic->id] ?? null,
                ];
            }
            $vars[] = ['name' => "{$prefix}_DURASI", 'label' => "{$label} durasi pengerjaan", 'values' => 'Menit', 'value' => fn (User $u) => $get($u, 'minutes')];
        }

        return [
            ...$vars,
            ['name' => 'SEL_PENG', 'label' => 'Selisih skor pengetahuan (post − pre)', 'values' => 'Poin',
                'value' => fn (User $u) => $this->diff($this->results[$u->id]['post']['score'] ?? null, $this->results[$u->id]['pre']['score'] ?? null)],
            ['name' => 'SEL_ASPS', 'label' => 'Selisih skor sikap ASPS (post − pre)', 'values' => 'Poin',
                'value' => fn (User $u) => $this->diff($this->results[$u->id]['post']['attitude'] ?? null, $this->results[$u->id]['pre']['attitude'] ?? null)],
            ['name' => 'MAT_TUNTAS', 'label' => 'Jumlah materi wajib yang tuntas (mastery)', 'value' => fn (User $u) => $u->materialCompletion()['completed']],
            ['name' => 'MAT_WAJIB', 'label' => 'Jumlah materi wajib (hasil rekomendasi pre-test)', 'value' => fn (User $u) => $u->materialCompletion()['total']],
            ['name' => 'LAT_JML', 'label' => 'Jumlah latihan materi yang dikerjakan', 'value' => fn (User $u) => MaterialPracticeAttempt::query()->where('user_id', $u->id)->where('status', 'completed')->count()],
        ];
    }

    // ------------------------------------------------------------------
    // Perhitungan
    // ------------------------------------------------------------------

    /**
     * @return array<string, mixed>|null
     */
    private function metrics(?TestAttempt $attempt): ?array
    {
        if (! $attempt) {
            return null;
        }

        /** @var Collection<int, AttemptAnswer> $answers */
        $answers = $attempt->answers->keyBy('question_id');

        $items = [];
        $modules = [];
        foreach ($this->knowledge as $q) {
            $correct = (int) (bool) ($answers[$q->id]->is_correct ?? false);
            $items[$q->id] = $correct;
            foreach ($q->moduleIds() as $topicId) {
                $modules[$topicId] ??= ['correct' => 0, 'total' => 0];
                $modules[$topicId]['correct'] += $correct;
                $modules[$topicId]['total']++;
            }
        }

        $raw = [];
        $dimensions = array_fill_keys($this->dimensions, null);
        foreach ($this->attitude as $q) {
            $option = $answers[$q->id]->option ?? null;
            $raw[$q->id] = $option ? (int) $option->label : null;
            $value = $q->attitudeValue($option);
            if ($value !== null && $q->subscale) {
                $dimensions[$q->subscale] = ($dimensions[$q->subscale] ?? 0) + $value;
            }
        }

        return [
            'answers' => $answers,
            'finished_at' => $attempt->finished_at,
            'minutes' => $attempt->duration_seconds !== null ? round($attempt->duration_seconds / 60, 1) : null,
            'correct' => array_sum($items),
            'score' => $attempt->score !== null ? (float) $attempt->score : null,
            'passed' => $attempt->is_passed === null ? null : (int) $attempt->is_passed,
            'attitude' => $attempt->attitude_score,
            'items' => $items,
            'attitude_raw' => $raw,
            'dimensions' => $dimensions,
            'modules' => array_map(fn (array $m) => round($m['correct'] / $m['total'] * 100, 2), $modules),
        ];
    }

    /**
     * @param  array<string, mixed>|null  $m
     * @return list<mixed>
     */
    private function summaryCells(?array $m): array
    {
        if (! $m) {
            return [null, null, null, null, null, null];
        }

        return [
            $m['finished_at']?->format('Y-m-d H:i'), $m['minutes'], $m['correct'], $m['score'],
            $m['passed'] === null ? null : ($m['passed'] ? 'Mencapai KKM' : 'Belum mencapai KKM'), $m['attitude'],
        ];
    }

    private function diff(int|float|null $post, int|float|null $pre): int|float|null
    {
        return $post === null || $pre === null ? null : round($post - $pre, 2);
    }

    private function moduleCodes(Question $q): string
    {
        $codes = $q->topics->pluck('code')->filter();

        return $codes->isNotEmpty() ? $codes->implode(', ') : (string) $q->topic?->code;
    }

    private function genderLabel(?string $code): ?string
    {
        return match ($code) {
            'L' => 'Laki-laki', 'P' => 'Perempuan', default => null,
        };
    }

    private function yesNo(?bool $value): ?string
    {
        return $value === null ? null : ($value ? 'Pernah' : 'Tidak pernah');
    }

    // ------------------------------------------------------------------
    // Pembuatan sheet
    // ------------------------------------------------------------------

    private function newBook(string $title): Spreadsheet
    {
        $book = new Spreadsheet;
        $book->getProperties()->setCreator('SERUNI-IPC')->setTitle($title);

        return $book;
    }

    /**
     * @param  list<string>  $header
     * @param  list<list<mixed>>  $rows
     * @param  list<int>  $text  nomor kolom (mulai 1) yang disimpan sebagai teks, misalnya NIM
     * @param  array<int, int>  $wide  lebar tetap untuk kolom teks panjang (nomor kolom => lebar)
     */
    private function sheet(Spreadsheet $book, string $title, array $header, array $rows, bool $first = false, array $text = [], array $wide = [], bool $style = true): Worksheet
    {
        $sheet = $first ? $book->getActiveSheet() : $book->createSheet();
        $sheet->setTitle($title);
        $sheet->fromArray([$header, ...$rows], null, 'A1', true);

        foreach ($text as $column) {
            foreach ($rows as $r => $row) {
                $value = $row[$column - 1] ?? null;
                if ($value !== null && $value !== '') {
                    $sheet->setCellValueExplicit([$column, $r + 2], (string) $value, DataType::TYPE_STRING);
                }
            }
        }

        $lastColumn = Coordinate::stringFromColumnIndex(max(count($header), 1));
        $sheet->freezePane('A2');

        if ($style) {
            $headerStyle = $sheet->getStyle("A1:{$lastColumn}1");
            $headerStyle->getFont()->setBold(true)->getColor()->setRGB('FFFFFF');
            $headerStyle->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('1565C0');
            $headerStyle->getAlignment()->setWrapText(true)->setVertical('center');
            $sheet->setAutoFilter("A1:{$lastColumn}".(count($rows) + 1));
        }

        for ($c = 1; $c <= count($header); $c++) {
            $dimension = $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($c));
            if (isset($wide[$c])) {
                $dimension->setWidth($wide[$c]);
                $sheet->getStyle(Coordinate::stringFromColumnIndex($c).'2:'.Coordinate::stringFromColumnIndex($c).(count($rows) + 1))
                    ->getAlignment()->setWrapText(true)->setVertical('top');
            } elseif ($style) {
                $dimension->setWidth(min(max(mb_strlen((string) $header[$c - 1]) * 0.9, 10), 32));
            } else {
                $dimension->setWidth(max(strlen((string) $header[$c - 1]) + 2, 8));
            }
        }

        return $sheet;
    }
}
