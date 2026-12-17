<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\ReaderController;
use App\Http\Controllers\StudyController;
use App\Http\Controllers\Teacher\MaterialValidationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| CeriaBelajar Web Routes
|--------------------------------------------------------------------------
*/

// Halaman Publik & Belajar Anak (mendukung mode tamu "Coba Baca Tanpa Login")
Route::get('/', [StudyController::class, 'landing'])->name('landing');
Route::get('/beranda', [StudyController::class, 'home'])->name('home');
Route::get('/bukuku', [StudyController::class, 'myBooks'])->name('my-books');
Route::get('/lencana', [StudyController::class, 'badges'])->name('badges');
Route::get('/panduan', [StudyController::class, 'guide'])->name('guide');
Route::get('/buku/pratinjau', [StudyController::class, 'bookPreview'])->name('books.preview');
Route::get('/menu', [StudyController::class, 'sidebar'])->name('menu');

// Pembaca Cerita Visual & Penjelasan 3 Langkah
Route::get('/baca', [ReaderController::class, 'show'])->name('reader');
Route::get('/baca/penjelasan-visual', [ReaderController::class, 'visualExplanation'])->name('reader.visual');

// Kuis & Penyelesaian Bab
Route::get('/kuis', [QuizController::class, 'show'])->name('quiz');
Route::post('/kuis/jawab', [QuizController::class, 'submit'])->name('quiz.submit');
Route::get('/selesai', [QuizController::class, 'finished'])->name('finished');

// Autentikasi (Masuk, Daftar, Keluar)
Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
Route::post('/masuk', [AuthController::class, 'login'])->name('login.store');
Route::post('/daftar', [AuthController::class, 'register'])->name('register.store');
Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');

// Profil & Pendampingan Orang Tua
Route::get('/profil', [ProfileController::class, 'show'])->name('profile');
Route::get('/profil/edit', [ProfileController::class, 'edit'])->name('profile.edit');
Route::put('/profil/edit', [ProfileController::class, 'update'])->name('profile.update');
Route::get('/orang-tua', [ProfileController::class, 'parents'])->name('parents');

// Panel Admin / Validator Materi Guru (Wajib Login & Role Guru/Admin + MaterialPolicy)
Route::middleware(['auth', 'role:teacher,admin'])->group(function (): void {
    Route::get('/guru', [MaterialValidationController::class, 'index'])->name('teacher');
    Route::patch('/guru/materi/{material}/verifikasi', [MaterialValidationController::class, 'verify'])
        ->name('teacher.materials.verify');
});
