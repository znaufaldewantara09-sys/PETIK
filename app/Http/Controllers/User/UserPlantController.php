<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Plant;
use App\Models\PlantSupply;
use App\Models\Reminder;
use App\Models\UserPlant;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class UserPlantController extends Controller
{
    // Menampilkan daftar seluruh tanaman budidaya milik siswa yang sedang login
    public function index(Request $request): View
    {
        $status = $request->query('status');

        $userPlants = UserPlant::with(['plant.category', 'reminders'])
            ->where('user_id', Auth::id())
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('user.plants.index', compact('userPlants', 'status'));
    }

    // Mendaftarkan tanaman baru milik siswa + hitung jadwal otomatis dalam transaksi
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'plant_id' => ['required', 'exists:plants,id'],
            'custom_name' => ['nullable', 'string', 'max:255'],
            'planting_date' => ['required', 'date', 'before_or_equal:today'],
            'planting_medium' => ['required', 'in:Tanah / Pot,Polybag,Hidroponik,Bedengan Kebun'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'plant_id.required' => 'Varietas tanaman wajib dipilih.',
            'planting_date.required' => 'Tanggal tanam wajib diisi.',
            'planting_date.before_or_equal' => 'Tanggal tanam tidak boleh melebihi hari ini.',
            'planting_medium.in' => 'Media tanam tidak valid.',
        ]);

        // DB::transaction memastikan pendaftaran tanaman dan pembuatan reminder berjalan bersamaan
        $userPlant = DB::transaction(function () use ($validated) {
            $plant = Plant::findOrFail($validated['plant_id']);
            $plantingDate = Carbon::parse($validated['planting_date']);

            // Hitung jadwal siram perdana dan perkiraan tanggal panen dari master tanaman
            $nextWatering = $plantingDate->copy()->addDays($plant->water_interval);
            $estimatedHarvest = $plantingDate->copy()->addDays($plant->harvest_days);

            $created = UserPlant::create([
                'user_id' => Auth::id(),
                'plant_id' => $plant->id,
                'custom_name' => $validated['custom_name'] ?: $plant->name,
                'planting_date' => $plantingDate->toDateString(),
                'next_watering' => $nextWatering->toDateString(),
                'estimated_harvest' => $estimatedHarvest->toDateString(),
                'planting_medium' => $validated['planting_medium'],
                'status' => 'Semai',
                'notes' => $validated['notes'] ?? null,
            ]);

            // Pada MySQL, trigger trg_after_user_plants_insert otomatis membuat reminder penyiraman.
            // Untuk driver non-MySQL (seperti SQLite saat unit test), buat reminder secara eksplisit.
            if (DB::getDriverName() !== 'mysql') {
                Reminder::create([
                    'user_plant_id' => $created->id,
                    'reminder_date' => $nextWatering->toDateString(),
                    'type' => 'Penyiraman',
                    'message' => 'Jadwal menyiram tanaman ' . $created->custom_name,
                    'status' => 'Pending',
                ]);
            }

            return $created;
        });

        return redirect()
            ->route('user-plants.show', $userPlant)
            ->with('success', 'Tanaman berhasil didaftarkan dan jadwal pengingat pertama telah dibuat.');
    }

    // Menampilkan halaman detail monitoring tanaman milik siswa
    public function show(UserPlant $userPlant): View
    {
        if ($userPlant->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke tanaman ini.');
        }

        // Muat seluruh relasi sekaligus (Eager Loading) agar query efisien
        $userPlant->load([
            'plant.category',
            'reminders' => fn ($q) => $q->orderBy('reminder_date'),
            'careLogs.supplyUsages.supply',
            'growthLogs' => fn ($q) => $q->orderBy('log_date'),
            'harvestLogs',
        ]);

        $daysPlanted = max(0, (int) $userPlant->planting_date->diffInDays(today()));
        $supplies = PlantSupply::where('stock_qty', '>', 0)->orderBy('name')->get();

        // Siapkan data label dan angka untuk kurva grafik Chart.js
        $growthLabels = $userPlant->growthLogs->map(fn ($g) => $g->log_date->format('d M'))->values();
        $growthHeights = $userPlant->growthLogs->map(fn ($g) => (float) ($g->height_cm ?? 0))->values();
        $growthLeaves = $userPlant->growthLogs->map(fn ($g) => (int) ($g->leaf_count ?? 0))->values();

        return view('user.plants.show', compact(
            'userPlant',
            'daysPlanted',
            'supplies',
            'growthLabels',
            'growthHeights',
            'growthLeaves'
        ));
    }

    // Menghapus catatan tanaman milik siswa
    public function destroy(UserPlant $userPlant): RedirectResponse
    {
        if ($userPlant->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke tanaman ini.');
        }

        $userPlant->delete();

        return redirect()
            ->route('user-plants.index')
            ->with('success', 'Data tanaman berhasil dihapus.');
    }
}
