<?php

use App\Http\Controllers\museeController;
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

Route::get("/create", [museeController::class, "index"]);
// Route::get("/create", [museeController::class, "aff"]);
Route::get("/", [museeController::class, "Read"]);
Route::POST("/{idOeuvre}", [museeController::class, "Update"]);
Route::DELETE("/{idOeuvre}", [museeController::class, "Delete"]);
Route::post("/", [museeController::class, "store"])->name("createOeuvre");



