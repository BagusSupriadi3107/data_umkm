<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\JenisusahaController;
use App\Http\Controllers\StatusUsahaController;
use App\Http\Controllers\UmkmController;
use Illuminate\Support\Facades\Route;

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

Route::get('/', [AuthController::class, 'login']);
Route::post('/login', [AuthController::class, 'authenticate']);
Route::post('/logout', [AuthController::class, 'logout']);
Route::get('/register', [AuthController::class, 'registerView']);
Route::post('/register', [AuthController::class, 'register']);

Route::get('/dashboard', function () { return view('pages.dashboard');});


Route::get('/jenisusaha', [JenisusahaController::class, 'index']);
Route::get('/jenisusaha/create', [JenisusahaController::class, 'create']);
Route::post('/jenisusaha', [JenisusahaController::class, 'store']);
Route::get('/jenisusaha/{ju_id}', [JenisusahaController::class, 'edit']);
Route::put('/jenisusaha/{ju_id}', [JenisusahaController::class, 'update']);
Route::delete('/jenisusaha/{ju_id}', [JenisusahaController::class,'delete']);

Route::get('/statususaha', [StatusUsahaController::class, 'index']);
Route::get('/statususaha/create', [StatusUsahaController::class, 'create']);
Route::post('/statususaha', [StatusUsahaController::class, 'store']);
Route::get('/statususaha/{su_id}', [StatusUsahaController::class, 'edit']);
Route::put('/statususaha/{su_id}', [StatusUsahaController::class, 'update']);
Route::delete('/statususaha/{su_id}', [StatusUsahaController::class,'delete']);

Route::get('/umkm', [UmkmController::class, 'index']);
Route::get('/umkm/create', [UmkmController::class, 'create']);
Route::post('/umkm', [UmkmController::class, 'store']);
Route::get('/umkm/{umkm_id}', [UmkmController::class, 'edit']);
Route::put('/umkm/{umkm_id}', [UmkmController::class, 'update']);
Route::delete('/umkm/{umkm_id}', [UmkmController::class,'delete']);
