<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Inertia\Testing\AssertableInertia as Assert;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class UnduhDataTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
        $this->admin = User::query()->where('role', 'admin')->firstOrFail();
    }

    private function workbook(TestResponse $response): Spreadsheet
    {
        $path = tempnam(sys_get_temp_dir(), 'xlsx');
        file_put_contents($path, $response->streamedContent());

        try {
            return IOFactory::load($path);
        } finally {
            unlink($path);
        }
    }

    #[Test]
    public function halaman_unduh_data_hanya_untuk_admin(): void
    {
        $mahasiswa = User::query()->where('role', 'mahasiswa')->firstOrFail();

        $this->actingAs($mahasiswa)->get(route('admin.export.index'))->assertForbidden();
        $this->actingAs($mahasiswa)->get(route('admin.export.spss'))->assertForbidden();

        $this->actingAs($this->admin)
            ->get(route('admin.export.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('admin/unduh/Index')
                ->where('students', User::query()->where('role', 'mahasiswa')->count()));
    }

    #[Test]
    public function excel_lengkap_berisi_semua_sheet_data(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.export.complete'));
        $response->assertOk()->assertDownload('SERUNI-IPC_Data_Lengkap_'.now()->format('Y-m-d').'.xlsx');

        $book = $this->workbook($response);
        $students = User::query()->where('role', 'mahasiswa')->count();

        $this->assertSame([
            'Responden', 'Ringkasan Nilai', 'Nilai per Modul', 'Sikap ASPS per Dimensi',
            'Jawaban Pengetahuan', 'Jawaban Sikap ASPS', 'Progres Materi', 'Latihan Materi',
        ], $book->getSheetNames());
        $this->assertSame($students + 1, $book->getSheetByName('Responden')->getHighestDataRow());
        $this->assertSame('NIM', $book->getSheetByName('Responden')->getCell('C1')->getValue());
    }

    #[Test]
    public function excel_spss_memakai_nama_variabel_valid_dan_kode_angka(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.export.spss'));
        $response->assertOk();

        $book = $this->workbook($response);
        $this->assertSame(['Data', 'Codebook', 'Petunjuk'], $book->getSheetNames());

        $rows = $book->getSheetByName('Data')->toArray(null, false, false, false);
        $header = array_shift($rows);

        // Nama variabel SPSS: diawali huruf, tanpa spasi, unik.
        foreach ($header as $name) {
            $this->assertMatchesRegularExpression('/^[A-Za-z][A-Za-z0-9_]{0,63}$/', $name);
        }
        $this->assertSame(count($header), count(array_unique($header)));
        foreach (['ID', 'NIM', 'JK', 'PRE_P01', 'PRE_P25', 'PRE_S01', 'PRE_S34', 'PRE_ASPS', 'PRE_M13', 'POST_PENG', 'SEL_PENG'] as $name) {
            $this->assertContains($name, $header);
        }
        $this->assertCount(User::query()->where('role', 'mahasiswa')->count(), $rows);

        // Konsistensi: jumlah butir benar = PRE_BENAR, skor = benar × 4, total ASPS = jumlah dimensi.
        foreach ($rows as $row) {
            $row = array_combine($header, $row);
            if ($row['PRE_PENG'] === null) {
                continue;
            }
            $items = array_sum(array_map(fn ($i) => $row[sprintf('PRE_P%02d', $i)], range(1, 25)));
            $this->assertSame($row['PRE_BENAR'], $items);
            $this->assertEquals($row['PRE_BENAR'] * 4, $row['PRE_PENG']);
            $this->assertEquals($row['PRE_ASPS'], array_sum(array_map(fn ($i) => $row["PRE_ASPS_D{$i}"], range(1, 5))));
            $this->assertContains($row['JK'], [1, 2, null]);
        }

        // Codebook: satu baris per variabel.
        $this->assertSame(count($header) + 1, $book->getSheetByName('Codebook')->getHighestDataRow());
    }
}
