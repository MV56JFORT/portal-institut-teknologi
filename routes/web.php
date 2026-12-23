<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/profil', [PublicController::class, 'profile'])->name('profile');

Route::get('/berita', [PublicController::class, 'postsIndex'])->name('posts.index');
Route::get('/berita/{slug}', [PublicController::class, 'postsShow'])->name('posts.show');

Route::get('/program-studi', [PublicController::class, 'programsIndex'])->name('programs.index');
Route::get('/fasilitas', [PublicController::class, 'facilitiesIndex'])->name('facilities.index');

Route::get('/riset', [PublicController::class, 'researchIndex'])->name('research.index');
Route::get('/riset/{slug}', [PublicController::class, 'researchShow'])->name('research.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::middleware('role:admin,editor')->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::resource('posts', PostController::class)->except(['show']);
        Route::resource('researchers', \App\Http\Controllers\Admin\ResearcherController::class)->except(['show']);
        Route::resource('publications', \App\Http\Controllers\Admin\PublicationController::class)->except(['show']);
    });

    Route::middleware('role:admin')->group(function () {
        Route::resource('study-programs', StudyProgramController::class)->except(['show']);
        Route::resource('facilities', FacilityController::class)->except(['show']);
        Route::resource('users', UserController::class)->except(['show']);
    });
});
