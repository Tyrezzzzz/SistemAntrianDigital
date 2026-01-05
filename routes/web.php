<?php

// routes/web.php

// routes/web.php

use App\Http\Controllers\AntrianController;
use Illuminate\Support\Facades\Route;

// Halaman utama diarahkan ke halaman ambil nomor
Route::get('/', function () {
    return redirect('/antrian/take');
});

// Route untuk Pengguna (Ambil Nomor)
Route::get('/antrian/take', function () {
    return view('antrian.take_number');
})->name('antrian.take.view');
Route::post('/antrian/take', [AntrianController::class, 'takeNumber'])->name('antrian.take');

// Route untuk Petugas (Attendant)
Route::get('/attendant', [AntrianController::class, 'attendantPanel'])->name('attendant.panel');
Route::post('/attendant/call', [AntrianController::class, 'callNext'])->name('attendant.call');
Route::post('/attendant/reset', [AntrianController::class, 'resetDay'])->name('attendant.reset');

// Route untuk Monitor Publik (Layar TV)
Route::get('/monitor', [AntrianController::class, 'publicMonitor'])->name('monitor.public');
// Route API untuk AJAX Polling (real-time)
Route::get('/api/queue-data', [AntrianController::class, 'getQueueData'])->name('api.queue.data');
