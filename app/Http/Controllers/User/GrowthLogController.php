<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\GrowthLog;
use App\Models\UserPlant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GrowthLogController extends Controller
{
    // Menyimpan catatan pengukuran pertumbuhan fisik tanaman milik siswa
    public function store(Request $request, UserPlant $userPlant): RedirectResponse
    {
        if ($userPlant->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki hak akses pada tanaman ini.');
        }

        $plantingDate = $userPlant->planting_date->toDateString();

        $validated = $request->validate([
            'log_date' => ['required', 'date', 'after_or_equal:' . $plantingDate, 'before_or_equal:today'],
            'height_cm' => ['nullable', 'numeric', 'min:0', 'max:1000'],
            'leaf_count' => ['nullable', 'integer', 'min:0', 'max:10000'],
            'health_condition' => ['required', 'in:Sangat Subur,Normal,Kerdil,Layu,Sakit'],
            'growth_stage' => ['required', 'in:Semai,Vegetatif,Bunga,Pembuahan'],
            'notes' => ['nullable', 'string', 'max:500'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ], [
            'log_date.after_or_equal' => 'Tanggal pencatatan tidak boleh sebelum tanggal tanam.',
            'log_date.before_or_equal' => 'Tanggal pencatatan tidak boleh di masa depan.',
            'health_condition.in' => 'Kondisi kesehatan tidak valid.',
            'growth_stage.in' => 'Fase pertumbuhan tidak valid.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        // Simpan foto perkembangan mingguan ke folder storage/app/public/growth_logs jika diunggah
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('growth_logs', 'public');
        }

        GrowthLog::create([
            'user_plant_id' => $userPlant->id,
            'log_date' => $validated['log_date'],
            'height_cm' => $validated['height_cm'] ?? null,
            'leaf_count' => $validated['leaf_count'] ?? null,
            'health_condition' => $validated['health_condition'],
            'growth_stage' => $validated['growth_stage'],
            'notes' => $validated['notes'] ?? null,
            'photo' => $photoPath,
        ]);

        // Sinkronkan status fase tanaman jika belum selesai panen atau gagal
        if (! in_array($userPlant->status, ['Selesai', 'Gagal'], true)) {
            $statusMap = [
                'Semai' => 'Semai',
                'Vegetatif' => 'Vegetatif',
                'Bunga' => 'Berbunga',
                'Pembuahan' => 'Berbunga',
            ];
            $userPlant->update([
                'status' => $statusMap[$validated['growth_stage']] ?? $userPlant->status,
            ]);
        }

        return back()->with('success', 'Jurnal pertumbuhan fisik berhasil disimpan.');
    }
}
