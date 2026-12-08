<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Reminder;
use App\Models\UserPlant;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    // [DASHBOARD] Menampilkan ringkasan tanaman aktif dan daftar pengingat hari ini milik siswa
    public function index(): View
    {
        $userId = Auth::id();

        $myPlants = UserPlant::with(['plant.category'])
            ->where('user_id', $userId)
            ->latest()
            ->take(6)
            ->get();

        // Ambil pengingat pending yang jatuh tempo hari ini atau sudah lewat
        $dueReminders = Reminder::with(['userPlant.plant'])
            ->whereHas('userPlant', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->where('status', 'Pending')
            ->whereDate('reminder_date', '<=', today())
            ->orderBy('reminder_date')
            ->get();

        $totalPlants = UserPlant::where('user_id', $userId)->count();
        $harvestedCount = UserPlant::where('user_id', $userId)->where('status', 'Selesai')->count();

        return view('user.dashboard', compact('myPlants', 'dueReminders', 'totalPlants', 'harvestedCount'));
    }
}
