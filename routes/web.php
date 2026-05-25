<?php

use App\Http\Controllers\ArmyCorpController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\ConsultasController;
use App\Http\Controllers\QuarterController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SoldierController;
use App\Models\Soldier;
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

Route::get('/', function () {
    return view('welcome');
});

Route::get('/con',[ConsultasController::class, 'consultas']);

// Route::get('/con',[ArmyCorpController::class, 'prueba']);
// Route::get('/con',[CompanyController::class, 'prueba_dos']);
// Route::get('/con',[QuarterController::class, 'prueba_tres']);
// Route::get('/con',[ServiceController::class, 'prueba_cuatro']);
// Route::get('/con',[SoldierController::class, 'prueba_cinco']);






