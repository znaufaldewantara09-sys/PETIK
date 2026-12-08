<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\UserPlant;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    // Mengunduh laporan jurnal budidaya pribadi siswa dalam format PDF
    public function exportPdf(UserPlant $userPlant): Response
    {
        if ($userPlant->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki hak akses pada tanaman ini.');
        }

        $userPlant->load([
            'user',
            'plant.category',
            'careLogs.supplyUsages.supply',
            'growthLogs' => fn ($q) => $q->orderBy('log_date'),
            'harvestLogs',
        ]);

        // Render tampilan Blade pdf.student-journal menjadi file PDF ukuran A4 portrait
        $pdf = Pdf::loadView('pdf.student-journal', compact('userPlant'))
            ->setPaper('a4', 'portrait');

        $filename = 'jurnal-budidaya-' . str($userPlant->custom_name)->slug() . '.pdf';

        return $pdf->download($filename);
    }
}
