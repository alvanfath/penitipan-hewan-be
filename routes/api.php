<?php

use App\Http\Controllers\HewanController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ListController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
}); 

Route::get('/list-hewan', [HewanController::class, 'index']);

Route::prefix('/transaksi')->group(function () {
    Route::get('/list-transaksi', [TransaksiController::class, 'getListTransaksi']);
    Route::post('/create-transaksi', [TransaksiController::class, 'createTransaksi']);
    Route::put('/pengambilan-hewan', [TransaksiController::class, 'pengambilanHewan']);
});
