<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MatrizDataController;
use App\Http\Controllers\TiendasController;
use App\Http\Controllers\UserController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
**
* Route::get        | Consultar
* Route::post       | Guardar
* Route::delete     | Eliminar
* Route::put        | Actualizar

*/

Route::get('/', function () {
    return view('home');
});


Route::get('/matriz', [MatrizDataController::class, 'index'])->name('matriz.index');
Route::get('/tiendas', [MatrizDataController::class, 'tiendas'])->name('tiendas.index');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
