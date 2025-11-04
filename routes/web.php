<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PresensiController;
use Illuminate\Http\Request;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\DepartemenController;

Route::middleware('guest:karyawan')->group(function () {
    Route::get('/', function () {
        return view('auth.login');
    })->name('login');
});

Route::middleware('guest:user')->group(function () {
    Route::get('/panel', function () {
        return view('auth.loginadmin');
    })->name('loginadmin');
    Route::post('/prosesloginadmin', [AuthController::class, 'prosesloginadmin'])->name('prosesloginadmin');
});

// Hanya izinkan POST untuk proseslogin
Route::post('/proseslogin', [AuthController::class, 'proseslogin'])->name('proseslogin');

Route::get('/proseslogin', function (Request $request) {
    // Deteksi jika request dari mobile device
    $isMobile = preg_match('/iPhone|iPad|iPod|Android/i', $request->userAgent());
    
    // Jika request dari mobile, kembalikan JSON
    if ($isMobile || $request->ajax() || $request->wantsJson()) {
        return response()->json([
            'status' => 'error',
            'message' => 'Silakan gunakan form login untuk mengakses sistem'
        ], 405);
    }
    
    // Untuk web, redirect dengan flash message
    return redirect()->route('login')->with('error', 'Silakan gunakan form login untuk mengakses sistem');
});

Route::middleware('auth:karyawan')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/proseslogout', [AuthController::class, 'proseslogout'])->name('proseslogout');
    Route::get('/presensi/create', [PresensiController::class, 'create'])->name('presensi.create');
    Route::post('/presensi/store', [PresensiController::class, 'store'])->name('presensi.store');
    Route::get('/editprofile', [PresensiController::class, 'editprofile'])->name('editprofile');
   
    // Route untuk update profile (POST)
    Route::post('/presensi/{nik}/updateprofile', [PresensiController::class, 'updateprofile'])->name('updateprofile');
    
    // Redirect GET requests ke halaman edit profile
    Route::get('/presensi/{nik}/updateprofile', function ($nik) {
        return redirect()->route('editprofile')->with('error', 'Silakan gunakan form update profile');
    });
    
    Route::get('/histori', [PresensiController::class, 'histori'])->name('histori');
    Route::post('/gethistori', [PresensiController::class, 'gethistori'])->name('gethistori');
    Route::get('/izin', [PresensiController::class, 'izin'])->name('izin');
    Route::get('/izin/store', [PresensiController::class, 'buatizin'])->name('buatizin');

    // Route untuk menyimpan izin (POST)
    Route::post('/izin/simpan', [PresensiController::class, 'simpanizin'])->name('simpanizin');
    
    // Handle GET requests untuk /izin/simpan
    Route::get('/izin/simpan', function (Request $request) {
        // Deteksi jika request dari mobile device
        $isMobile = preg_match('/iPhone|iPad|iPod|Android/i', $request->userAgent());
        
        // Jika request dari mobile, kembalikan JSON
        if ($isMobile || $request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Silakan gunakan form izin untuk mengajukan izin'
            ], 405);
        }
        
        // Untuk web, redirect dengan flash message
        return redirect()->route('buatizin')->with('error', 'Silakan gunakan form izin untuk mengajukan izin');
    });
});

Route::middleware('auth:user')->group(function () {
    Route::get('/dashboardadmin', [DashboardController::class, 'dashboardadmin'])->name('dashboardadmin');
    Route::get('/proseslogoutadmin', [AuthController::class, 'proseslogoutadmin'])->name('proseslogoutadmin');
    Route::get('/karyawan', [KaryawanController::class, 'index'])->name('karyawan');
    Route::get('/departments', [KaryawanController::class, 'getDepartments'])->name('departments.get');
    Route::post('/karyawan', [KaryawanController::class, 'store'])->name('karyawan.store');
    Route::get('/jabatan-list', [KaryawanController::class, 'getJabatanList'])->name('jabatan.list');
    Route::get('/karyawan/create', [KaryawanController::class, 'create'])->name('karyawan.create');
    Route::get('/karyawan/{nik}/edit', [KaryawanController::class, 'edit'])->name('karyawan.edit');
    Route::put('/karyawan/{nik}', [KaryawanController::class, 'update'])->name('karyawan.update');
    Route::delete('/karyawan/{nik}', [KaryawanController::class, 'destroy'])->name('karyawan.destroy');
    Route::get('/karyawan/{nik}', [KaryawanController::class, 'show'])->name('karyawan.show');
    Route::resource('departemen', DepartemenController::class);
    Route::get('/presensi/monitoring', [PresensiController::class, 'monitoring'])->name('monitoring');
    Route::post('/getpresensi', [PresensiController::class, 'getpresensi'])->name('getpresensi');
    Route::get('/showmap/{id}', [PresensiController::class, 'tampilkanpeta'])->name('showmap');
    Route::get('/laporanpresensi', [PresensiController::class, 'laporanpresensi'])->name('laporanpresensi');
    route::post('/cetaklaporan', [PresensiController::class, 'cetaklaporan'])->name('cetaklaporan');
    route::get('/rekap', [PresensiController::class, 'rekap'])->name('rekap');
    route::post('/cetakrekap', [PresensiController::class, 'cetakrekap'])->name('cetakrekap');
    Route::get('/izinsakit', [PresensiController::class, 'izinsakit'])->name('izinsakit');
    Route::post('/approveizinsakit', [PresensiController::class, 'approveizinsakit'])->name('approveizinsakit');
});

// Fallback route untuk menangani 404
Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});