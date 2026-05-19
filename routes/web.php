<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BloodDonationController;
use App\Http\Controllers\BloodReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', function () {
    $totalRecords   = \App\Models\BloodDonation::count();
    $totalAvailable = \App\Models\BloodDonation::where('status', 'available')->sum('bags_count');
    $totalUsed      = \App\Models\BloodDonation::where('status', 'used')->sum('bags_count');
    $totalExpired   = \App\Models\BloodDonation::where('status', 'expired')->sum('bags_count');
    return view('dashboard', compact('totalRecords', 'totalAvailable', 'totalUsed', 'totalExpired'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Blood Donations CRUD
    Route::resource('blood-donations', BloodDonationController::class);

    // Blood Reports
    Route::get('/blood-reports', [BloodReportController::class, 'index'])->name('blood-reports.index');
    Route::get('/blood-reports/pdf', [BloodReportController::class, 'exportPdf'])->name('blood-reports.pdf');
    Route::get('/blood-reports/excel', [BloodReportController::class, 'exportExcel'])->name('blood-reports.excel');
});

require __DIR__.'/auth.php';
