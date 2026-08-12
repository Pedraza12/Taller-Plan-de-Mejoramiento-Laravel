<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ConsultasController;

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

Route::get('/egresados-con-titulo',[ConsultasController::class,'egresadosConTitulosAcademicos']);
Route::get('/infoegresados',[ConsultasController::class,'egresadosinfo']);
Route::get('/trabajo',[ConsultasController::class,'trabajo']);
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
