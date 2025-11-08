<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Customer\TicketController;
use App\Http\Controllers\Admin\ScheduleController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\SuratJalanController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('home');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth','role:customer'])->group(function() {
    Route::get('/jadwal', [CustomerController::class, 'index']);
    Route::post('/pesan', [CustomerController::class, 'pesan']);
    Route::post('/upload-bukti/{id}', [CustomerController::class, 'uploadBukti']);
});

Route::middleware(['auth','role:admin'])->group(function() {
    Route::resource('/jadwal', AdminController::class);
    Route::get('/konfirmasi', [AdminController::class, 'konfirmasiList']);
    Route::post('/konfirmasi/{id}', [AdminController::class, 'konfirmasiPesanan']);
});

Route::middleware(['auth','role:checker'])->group(function() {
    Route::get('/pengecekan', [CheckerController::class, 'index']);
});

//customer
Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/customer/tiket', [TicketController::class, 'index'])->name('customer.tiket.index');
    Route::get('/customer/tiket/pesan/{id}', [TicketController::class, 'create'])->name('customer.tiket.create');
    Route::post('/customer/tiket/pesan', [TicketController::class, 'store'])->name('customer.tiket.store');
});

//admin
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    Route::resource('/admin/jadwal', ScheduleController::class, ['as' => 'admin']);
    Route::resource('/admin/tickets', TicketController::class, ['as' => 'admin']);
    Route::resource('/admin/suratjalan', SuratJalanController::class, ['as' => 'admin']);
});

//checker
Route::middleware(['auth', 'role:checker'])->group(function () {
    Route::get('/checker/dashboard', function () {
        return view('checker.dashboard');
    })->name('checker.dashboard');

    Route::get('/checker/passenger', [App\Http\Controllers\CheckerController::class, 'index'])->name('checker.passenger.index');
    Route::get('/checker/suratjalan', [App\Http\Controllers\CheckerController::class, 'suratjalan'])->name('checker.suratjalan.index');
});

Route::middleware(['auth', 'role:checker'])->group(function () {
    Route::get('/checker/dashboard', function () {
        return view('checker.dashboard');
    })->name('checker.dashboard');

    Route::get('/checker/passenger', [CheckerController::class, 'index'])->name('checker.passenger.index');
    Route::get('/checker/suratjalan', [CheckerController::class, 'suratjalan'])->name('checker.suratjalan.index');
    Route::post('/checker/passenger/{id}/confirm', [CheckerController::class, 'confirmPassenger'])->name('checker.passenger.confirm');
});

//redirect
Route::get('/redirect', function () {
    if (!Auth::check()) {
        return redirect('/login');
    }

    $user = Auth::user();

    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    } elseif ($user->role === 'customer') {
        return redirect()->route('customer.tiket.index');
    } elseif ($user->role === 'checker') {
        return redirect()->route('checker.dashboard');
    } else {
        return redirect('/login');
    }
});


require __DIR__.'/auth.php';