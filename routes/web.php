<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\SiteLinkController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/profil', [PublicController::class, 'profil'])->name('profil');
Route::get('/jurusan', [PublicController::class, 'jurusan'])->name('jurusan');
Route::get('/fasilitas', [PublicController::class, 'fasilitas'])->name('fasilitas');
Route::get('/berita', [PublicController::class, 'beritaIndex'])->name('berita.index');
Route::get('/berita/{slug}', [PublicController::class, 'beritaShow'])->name('berita.show');
Route::get('/agenda', [PublicController::class, 'agendaIndex'])->name('agenda.index');
Route::get('/agenda/{slug}', [PublicController::class, 'agendaShow'])->name('agenda.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::resource('hero-slides', HeroSlideController::class)->except('show');
    Route::get('pages/sambutan', [PageController::class, 'editSambutan'])->name('pages.sambutan.edit');
    Route::get('pages/visi-misi', [PageController::class, 'editVisiMisi'])->name('pages.visi-misi.edit');
    Route::put('pages/{page}', [PageController::class, 'update'])->name('pages.update');
    Route::resource('posts', PostController::class)->except('show');
    Route::resource('study-programs', StudyProgramController::class)->except('show');
    Route::resource('facilities', FacilityController::class)->except('show');
    Route::resource('testimonials', TestimonialController::class)->except('show');
    Route::resource('site-links', SiteLinkController::class)->except('show');
    Route::resource('users', UserController::class)->except('show');
    Route::resource('events', EventController::class)->except('show');
});
