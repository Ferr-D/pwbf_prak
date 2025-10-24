<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiteController;

Route::get('/', [SiteController::class, 'home']);
Route::get('/home', [SiteController::class, 'home']);
Route::get('/layanan', [SiteController::class, 'layanan']);
Route::get('/struktur', [SiteController::class, 'struktur']);
Route::get('/visimisi', [SiteController::class, 'visimisi']);
Route::get('/login', [SiteController::class, 'login']);
