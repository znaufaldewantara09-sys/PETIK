<?php

namespace App\Http\Controllers\Admin;

use App\Exports\UserPlantsExport;
use App\Http\Controllers\Controller;
use App\Models\UserPlant;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ReportController extends Controller
{
    // Menampilkan halaman monitoring rekapitulasi budidaya seluruh siswa (DataTables)
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'status' => ['nullable', 'string'],
        ]);

        $startDate = $validated['start_date'] ?? null;
        $endDate = $validated['end_date'] ?? null;
        $status = $validated['status'] ?? null;

        // Muat semua relasi (user, tanaman, kategori, log rawat, tumbuh, panen) dalam sekali query (Eager Loading)
        $userPlants = UserPlant::with(['user', 'plant.category', 'careLogs', 'growthLogs', 'harvestLogs'])
            ->when($startDate, fn ($q) => $q->whereDate('planting_date', '>=', $startDate))
            ->when($endDate, fn ($q) => $q->whereDate('planting_date', '<=', $endDate))
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest()
            ->get();

        return view('admin.reports.index', compact('userPlants', 'startDate', 'endDate', 'status'));
    }

    // Mengekspor rekapitulasi data seluruh siswa ke format Excel (.xlsx)
    public function exportExcel(Request $request): BinaryFileResponse
    {
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');
        $status = $request->query('status');

        return Excel::download(
            new UserPlantsExport($startDate, $endDate, $status),
            'rekap-budidaya-petik.xlsx'
        );
    }

    // Mengekspor rekapitulasi data seluruh siswa ke format PDF
    public function exportPdf(Request $request): Response
    {
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');
        $status = $request->query('status');

        $userPlants = UserPlant::with(['user', 'plant.category', 'careLogs', 'harvestLogs'])
            ->when($startDate, fn ($q) => $q->whereDate('planting_date', '>=', $startDate))
            ->when($endDate, fn ($q) => $q->whereDate('planting_date', '<=', $endDate))
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest()
            ->get();

        $pdf = Pdf::loadView('pdf.admin-recap', compact('userPlants', 'startDate', 'endDate', 'status'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('rekap-budidaya-petik.pdf');
    }
}
