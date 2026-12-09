<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\HarvestLog;
use App\Models\Reminder;
use App\Models\UserPlant;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class HarvestLogController extends Controller
{
    // Mencatat realisasi panen, menghitung akurasi waktu panen, dan menutup siklus tanaman
    public function store(Request $request, UserPlant $userPlant): RedirectResponse
    {
        if ($userPlant->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki hak akses pada tanaman ini.');
        }

        // Cek agar tanaman yang sudah selesai panen tidak bisa diinput panen dua kali
        if ($userPlant->status === 'Selesai') {
            return back()->with('error', 'Tanaman ini sudah dipanen sebelumnya.');
        }

        $plantingDate = $userPlant->planting_date->toDateString();

        $validated = $request->validate([
            'harvest_date' => ['required', 'date', 'after_or_equal:' . $plantingDate, 'before_or_equal:today'],
            'yield_quantity' => ['required', 'numeric', 'min:0.01'],
            'unit' => ['required', 'in:kg,gram,ikat,buah,batang'],
            'quality_rating' => ['required', 'in:Grade A,Grade B,Grade C'],
            'notes' => ['nullable', 'string', 'max:500'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ], [
            'harvest_date.after_or_equal' => 'Tanggal panen tidak boleh sebelum tanggal tanam.',
            'harvest_date.before_or_equal' => 'Tanggal panen tidak boleh di masa depan.',
            'yield_quantity.min' => 'Jumlah hasil panen minimal 0.01.',
            'unit.in' => 'Satuan hasil panen tidak valid.',
            'quality_rating.in' => 'Grade kualitas tidak valid.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        // DB::transaction membungkus 3 operasi panen sekaligus: simpan harvest_logs, tutup status tanaman, dan selesaikan reminder
        DB::transaction(function () use ($request, $validated, $userPlant) {
            $photoPath = null;
            if ($request->hasFile('photo')) {
                $photoPath = $request->file('photo')->store('harvest_logs', 'public');
            }

            // Hitung jumlah hari riil dari tanam hingga panen
            $harvestDate = Carbon::parse($validated['harvest_date']);
            $daysFromPlanting = (int) $userPlant->planting_date->diffInDays($harvestDate);

            // Bandingkan dengan target harvest_days (toleransi +/- 3 hari dianggap Tepat Waktu)
            $targetDays = (int) $userPlant->plant->harvest_days;
            $diff = $daysFromPlanting - $targetDays;

            if (abs($diff) <= 3) {
                $accuracy = 'Tepat Waktu';
            } elseif ($diff < -3) {
                $accuracy = 'Lebih Cepat';
            } else {
                $accuracy = 'Terlambat';
            }

            // 1. Simpan catatan realisasi panen
            HarvestLog::create([
                'user_plant_id' => $userPlant->id,
                'harvest_date' => $harvestDate->toDateString(),
                'yield_quantity' => $validated['yield_quantity'],
                'unit' => $validated['unit'],
                'quality_rating' => $validated['quality_rating'],
                'days_from_planting' => $daysFromPlanting,
                'harvest_accuracy' => $accuracy,
                'notes' => $validated['notes'] ?? null,
                'photo' => $photoPath,
            ]);

            // 2. Ubah status tanaman menjadi Selesai
            $userPlant->update(['status' => 'Selesai']);

            // 3. Tutup semua sisa reminder yang masih Pending
            Reminder::where('user_plant_id', $userPlant->id)
                ->where('status', 'Pending')
                ->update(['status' => 'Selesai']);
        });

        return back()->with('success', 'Realisasi panen berhasil dicatat dan siklus tanaman telah diselesaikan.');
    }

    // Menghasilkan halaman cetak label QR Code identitas pot tanaman
    public function showQr(UserPlant $userPlant): View
    {
        if ($userPlant->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki hak akses pada tanaman ini.');
        }

        $userPlant->load(['plant.category', 'user']);

        // QR Code menyimpan URL publik /pot/{id} menggunakan host/IP saat ini agar bisa langsung di-scan lewat kamera HP tanpa harus login
        $qrUrl = route('pot.public', $userPlant);
        $qrSvg = QrCode::size(180)->generate($qrUrl);

        return view('user.plants.qr-label', compact('userPlant', 'qrSvg', 'qrUrl'));
    }

    // Halaman publik (read-only) yang terbuka saat label QR Code pot di-scan lewat kamera HP
    public function publicShow(UserPlant $userPlant): View
    {
        // Muat relasi tanaman, pemilik, serta riwayat rawat, tumbuh, dan panen terbaru (Eager Loading)
        $userPlant->load([
            'plant.category',
            'user',
            'careLogs' => fn ($q) => $q->latest('action_date')->take(5),
            'growthLogs' => fn ($q) => $q->latest('log_date')->take(5),
            'harvestLogs',
        ]);

        $daysPlanted = max(0, (int) $userPlant->planting_date->diffInDays(today()));

        return view('public.pot-detail', compact('userPlant', 'daysPlanted'));
    }
}
