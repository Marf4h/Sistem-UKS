<?php

use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SiswaController;
use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        $totalSiswa       = Siswa::count();
        $totalObat        = Obat::count();
        $totalKunjungan   = Kunjungan::count();
        $kunjunganHariIni = Kunjungan::whereDate('tanggal_kunjungan', today())->count();
        $obatMenipis      = Obat::where('jumlah_stok', '<=', 5)->orderBy('jumlah_stok')->get();
        $kunjunganTerbaru = Kunjungan::with(['siswa', 'obat'])
                                ->latest('tanggal_kunjungan')
                                ->take(5)
                                ->get();

        return view('dashboard', compact(
            'totalSiswa',
            'totalObat',
            'totalKunjungan',
            'kunjunganHariIni',
            'obatMenipis',
            'kunjunganTerbaru'
        ));
    })->name('dashboard');

    Route::get('siswa/export/excel', [SiswaController::class, 'exportExcel'])->name('siswa.export.excel');
    Route::get('siswa/export/pdf', [SiswaController::class, 'exportPdf'])->name('siswa.export.pdf');
    Route::get('obat/export/excel', [ObatController::class, 'exportExcel'])->name('obat.export.excel');
    Route::get('obat/export/pdf', [ObatController::class, 'exportPdf'])->name('obat.export.pdf');
    Route::get('kunjungan/export/excel', [KunjunganController::class, 'exportExcel'])->name('kunjungan.export.excel');
    Route::get('kunjungan/export/pdf', [KunjunganController::class, 'exportPdf'])->name('kunjungan.export.pdf');

    Route::resource('siswa', SiswaController::class);
    Route::resource('obat', ObatController::class);
    Route::resource('kunjungan', KunjunganController::class);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
