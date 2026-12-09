<?php

use App\Http\Controllers\Admin\PlantCategoryController;
use App\Http\Controllers\Admin\PlantController;
use App\Http\Controllers\Admin\PlantSupplyController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\User\CareLogController;
use App\Http\Controllers\User\CatalogController;
use App\Http\Controllers\User\DashboardController;
use App\Http\Controllers\User\GrowthLogController;
use App\Http\Controllers\User\HarvestLogController;
use App\Http\Controllers\User\ReportController as UserReportController;
use App\Http\Controllers\User\UserPlantController;
use App\Models\Plant;
use App\Models\PlantCategory;
use App\Models\PlantSupply;
use App\Models\User;
use Illuminate\Support\Facades\Route;

// Halaman utama dan pengiriman komentar publik
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/comments', [CommentController::class, 'store'])->name('comments.store');

// Halaman publik hasil scan QR Code pot tanaman (bisa dibuka langsung dari kamera HP tanpa login)
Route::get('/pot/{userPlant}', [HarvestLogController::class, 'publicShow'])->name('pot.public');

// Halaman tamu (hanya bisa diakses jika belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.perform');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.perform');
});

// Logout hanya untuk pengguna yang sudah login
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Area khusus Siswa (role = user)
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('user.dashboard');

    Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog.index');
    Route::get('/catalog/{plant}', [CatalogController::class, 'show'])->name('catalog.show');

    Route::resource('my-plants', UserPlantController::class)
        ->only(['index', 'store', 'show', 'destroy'])
        ->names('user-plants')
        ->parameters(['my-plants' => 'userPlant']);

    // Catat tindakan perawatan harian + pemakaian bahan (DB Transaction 5 tabel)
    Route::post('/my-plants/{userPlant}/care-logs', [CareLogController::class, 'store'])
        ->name('care-logs.store');

    // Catat jurnal pertumbuhan fisik untuk grafik Chart.js
    Route::post('/my-plants/{userPlant}/growth-logs', [GrowthLogController::class, 'store'])
        ->name('growth-logs.store');

    // Catat realisasi panen & cetak label QR Code pot
    Route::post('/my-plants/{userPlant}/harvest-logs', [HarvestLogController::class, 'store'])
        ->name('harvest-logs.store');
    Route::get('/my-plants/{userPlant}/qr-code', [HarvestLogController::class, 'showQr'])
        ->name('user-plants.qr');

    // Export jurnal budidaya pribadi siswa ke PDF (DomPDF)
    Route::get('/my-plants/{userPlant}/export-pdf', [UserReportController::class, 'exportPdf'])
        ->name('user-plants.export-pdf');
});

// Area khusus Admin / Guru (role = admin)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        $categoryCount = PlantCategory::count();
        $plantCount = Plant::count();
        $studentCount = User::where('role', 'user')->count();
        $lowStockCount = PlantSupply::whereColumn('stock_qty', '<', 'min_stock')->count();

        return view('admin.dashboard', compact('categoryCount', 'plantCount', 'studentCount', 'lowStockCount'));
    })->name('dashboard');

    // CRUD Master Kategori Tanaman (data master mandiri tanpa relasi)
    Route::resource('categories', PlantCategoryController::class)->except(['show']);

    // CRUD Master Data Varietas Tanaman (berelasi dengan plant_categories)
    Route::resource('plants', PlantController::class)->except(['show']);

    // CRUD Inventaris Bahan Budidaya + Restock
    Route::resource('supplies', PlantSupplyController::class)->except(['show']);
    Route::post('supplies/{supply}/restock', [PlantSupplyController::class, 'restock'])->name('supplies.restock');

    // Pelaporan Rekapitulasi & Export Excel (DataTables)
    Route::get('reports', [AdminReportController::class, 'index'])->name('reports.index');
    Route::get('reports/export-excel', [AdminReportController::class, 'exportExcel'])->name('reports.excel');
});