<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ResearchExport;
use Inertia\Inertia;
use Inertia\Response;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Unduh data penelitian dalam format Excel: data lengkap dan data siap impor ke SPSS.
 */
class ExportController extends Controller
{
    public function index(ResearchExport $export): Response
    {
        return Inertia::render('admin/unduh/Index', [
            'students' => $export->studentCount(),
            'completed' => $export->completedCounts(),
        ]);
    }

    public function complete(ResearchExport $export): StreamedResponse
    {
        return $this->download($export->complete(), 'SERUNI-IPC_Data_Lengkap_'.now()->format('Y-m-d').'.xlsx');
    }

    public function spss(ResearchExport $export): StreamedResponse
    {
        return $this->download($export->spss(), 'SERUNI-IPC_Data_SPSS_'.now()->format('Y-m-d').'.xlsx');
    }

    private function download(Spreadsheet $book, string $filename): StreamedResponse
    {
        return response()->streamDownload(
            fn () => (new Xlsx($book))->save('php://output'),
            $filename,
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'],
        );
    }
}
