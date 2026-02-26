<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SerpController;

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

Route::get('/',  [SerpController::class, 'index'])->name('serp.index');
Route::post('/',  [SerpController::class, 'store'])->name('serp.store');
