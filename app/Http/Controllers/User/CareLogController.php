<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\CareLog;
use App\Models\PlantSupply;
use App\Models\Reminder;
use App\Models\SupplyUsage;
use App\Models\UserPlant;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CareLogController extends Controller
{
    // Menyimpan log perawatan + memotong stok bahan + memperbarui jadwal & reminder dalam 1 transaksi atomik
    public function store(Request $request, UserPlant $userPlant): RedirectResponse
    {
        // Pastikan hanya pemilik tanaman yang bisa mencatat perawatan
        if ($userPlant->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki hak akses pada tanaman ini.');
        }

        // Bersihkan baris bahan yang belum dipilih agar input opsional tidak memicu error validasi
        $filteredSupplies = collect($request->input('supplies', []))
            ->filter(fn ($row) => ! empty($row['supply_id']))
            ->values()
            ->all();
        $request->merge(['supplies' => $filteredSupplies]);

        $validated = $request->validate([
            'action_type' => ['required', 'in:Siram,Pupuk,Semprot,Pangkas,Ganti Media'],
            'action_date' => ['required', 'date', 'before_or_equal:today'],
            'action_time' => ['nullable', 'date_format:H:i'],
            'amount_or_dose' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:500'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'supplies' => ['nullable', 'array'],
            'supplies.*.supply_id' => ['required', 'exists:plant_supplies,id'],
            'supplies.*.qty_used' => ['required', 'numeric', 'min:0.01'],
        ], [
            'action_type.in' => 'Jenis tindakan tidak valid.',
            'action_date.before_or_equal' => 'Tanggal tindakan tidak boleh di masa depan.',
            'supplies.*.qty_used.min' => 'Jumlah bahan dipakai minimal 0.01.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        // Gunakan try-catch + DB::transaction agar seluruh operasi 5 tabel bersifat atomik:
        // semua berhasil disimpan, atau semua dibatalkan (rollback) jika stok bahan tidak cukup
        try {
            DB::transaction(function () use ($request, $validated, $userPlant) {
                // 1. Upload foto bukti jika ada
                $photoPath = null;
                if ($request->hasFile('photo')) {
                    $photoPath = $request->file('photo')->store('care_logs', 'public');
                }

                // 2. Simpan catatan perawatan ke tabel care_logs
                $careLog = CareLog::create([
                    'user_plant_id' => $userPlant->id,
                    'action_type' => $validated['action_type'],
                    'action_date' => $validated['action_date'],
                    'action_time' => $validated['action_time'] ?? now()->format('H:i'),
                    'amount_or_dose' => $validated['amount_or_dose'] ?? null,
                    'notes' => $validated['notes'] ?? null,
                    'photo' => $photoPath,
                ]);

                // 3. Validasi & kurangi stok setiap bahan yang dipakai
                if (! empty($validated['supplies'])) {
                    foreach ($validated['supplies'] as $item) {
                        // lockForUpdate mencegah stok minus jika dua siswa memakai bahan bersamaan
                        $supply = PlantSupply::lockForUpdate()->findOrFail($item['supply_id']);

                        if ($supply->stock_qty < $item['qty_used']) {
                            // Lempar RuntimeException agar DB::transaction otomatis melakukan rollback penuh
                            throw new \RuntimeException(
                                "Stok {$supply->name} tersisa {$supply->stock_qty} {$supply->unit}, tidak mencukupi."
                            );
                        }

                        SupplyUsage::create([
                            'care_log_id' => $careLog->id,
                            'supply_id' => $supply->id,
                            'qty_used' => $item['qty_used'],
                        ]);

                        $supply->decrement('stock_qty', $item['qty_used']);
                    }
                }

                // 4. Jika tindakan adalah Siram, perbarui jadwal siram pada user_plants & selesaikan reminder
                if ($validated['action_type'] === 'Siram') {
                    $interval = $userPlant->plant->water_interval;
                    $nextDate = Carbon::parse($validated['action_date'])->addDays($interval);

                    $userPlant->update([
                        'last_watered' => $validated['action_date'],
                        'next_watering' => $nextDate->toDateString(),
                    ]);

                    // 5. Tandai reminder penyiraman yang jatuh tempo sebagai Selesai
                    Reminder::where('user_plant_id', $userPlant->id)
                        ->where('type', 'Penyiraman')
                        ->where('status', 'Pending')
                        ->whereDate('reminder_date', '<=', $validated['action_date'])
                        ->update(['status' => 'Selesai']);

                    // Buat antrean reminder penyiraman berikutnya jika belum ada
                    Reminder::firstOrCreate([
                        'user_plant_id' => $userPlant->id,
                        'reminder_date' => $nextDate->toDateString(),
                        'type' => 'Penyiraman',
                        'status' => 'Pending',
                    ], [
                        'message' => 'Jadwal menyiram tanaman ' . $userPlant->custom_name,
                    ]);
                }
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Tindakan perawatan berhasil dicatat dan stok bahan diperbarui.');
    }
}
