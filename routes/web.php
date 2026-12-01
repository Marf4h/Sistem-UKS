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

    Route::resource('siswa', SiswaController::class);
    Route::resource('obat', ObatController::class);
    Route::resource('kunjungan', KunjunganController::class);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';