<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Gate;

// --- Import Semua Komponen Livewire ---
use App\Livewire\Dashboard;
use App\Livewire\Inventories\InventoryList;
use App\Livewire\Inventories\InventoryForm;
use App\Livewire\Inventories\InventoryDetail;
use App\Livewire\Surveys\SurveyList;
use App\Livewire\Surveys\SurveyForm;
use App\Livewire\Surveys\SurveyDetail;
use App\Livewire\Schedules\ScheduleList;
use App\Livewire\Schedules\ScheduleForm;
use App\Livewire\Users\UserList;
use App\Livewire\Users\UserForm;
use App\Livewire\Users\UserDetail; 
use App\Http\Controllers\InventoryController; 
use App\Livewire\Profile\UpdateProfile; 
use App\Livewire\Help\GuidePage;
use App\Livewire\Logs\ActivityList; 


// --- Import Controller Bawaan Breeze ---
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Di sinilah Anda dapat mendaftarkan semua rute untuk aplikasi Anda.
|
*/

// Rute default, mengarahkan pengguna ke halaman login jika belum masuk.
Route::get('/', function () {
    return redirect()->route('login');
});

// --- Grup Rute yang Memerlukan Autentikasi (Login) ---
Route::middleware('auth')->group(function () {
    
    // Halaman Dashboard
    Route::get('/dashboard', Dashboard::class)->name('dashboard');

    // Halaman Profil Pengguna (bawaan Breeze)
    // RUTE BARU UNTUK HALAMAN PROFIL
    Route::get('/profile', UpdateProfile::class)->name('profile.show');
    //Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    //Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    //Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // --- Modul Inventaris ---
    Route::get('/inventaris', InventoryList::class)->name('inventories.list');
    Route::get('/inventaris/tambah', InventoryForm::class)->name('inventories.create');
    Route::get('/inventaris/{inventory}/edit', InventoryForm::class)->name('inventories.edit');
    Route::get('/inventaris/{inventory}', InventoryDetail::class)->name('inventories.detail');
    Route::get('/inventaris/export/csv', [InventoryController::class, 'exportCsv'])->name('inventories.csv'); // <-- TAMBAHKAN INI

    // --- Modul Survey ---
    Route::get('/surveys', SurveyList::class)->name('surveys.list');
    Route::get('/surveys/tambah', SurveyForm::class)->name('surveys.create');
    Route::get('/surveys/{survey}/edit', SurveyForm::class)->name('surveys.edit');
    Route::get('/surveys/{survey}', SurveyDetail::class)->name('surveys.detail');

    // --- Modul Jadwal Pemeliharaan ---
    Route::get('/schedules', ScheduleList::class)->name('schedules.list');
    // Hanya admin yang bisa membuat dan mengedit jadwal
    Route::middleware('can:admin')->group(function () {
        Route::get('/schedules/tambah', ScheduleForm::class)->name('schedules.create');
        Route::get('/schedules/{schedule}/edit', ScheduleForm::class)->name('schedules.edit');
    });

    // --- Modul Manajemen Pengguna (Hanya untuk Admin) ---
    Route::middleware('can:admin')->group(function () {
        Route::get('/users', UserList::class)->name('users.list');
        Route::get('/users/tambah', UserForm::class)->name('users.create');
        Route::get('/users/{user}/edit', UserForm::class)->name('users.edit');
        Route::get('/users/{user}', UserDetail::class)->name('users.detail');
        Route::get('/activity-logs', ActivityList::class)->name('logs.activity');
    });

    Route::get('/panduan', GuidePage::class)->name('guide.show');
});


// Memuat rute-rute autentikasi (login, register, logout, dll.)
require __DIR__.'/auth.php';