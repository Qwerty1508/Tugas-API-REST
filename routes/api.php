<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// --- ENDPOINT PUBLIK (Tanpa Token) ---

// Route untuk mendaftarkan akun baru
Route::post('/register', [AuthController::class, 'register']);

// Route untuk login dan mendapatkan token JWT
Route::post('/login', [AuthController::class, 'login']);


// --- ENDPOINT PRIVAT (Wajib Token JWT) ---
Route::middleware('auth:api')->group(function () {
    
    // Mengecek data profil user yang sedang login
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Mengelola data mahasiswa (CRUD)
    Route::apiResource('/students', StudentController::class);

    // Menghapus token (Logout)
    Route::post('/logout', [AuthController::class, 'logout']);
});