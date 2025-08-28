<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\FantasyController;

use App\Models\User;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::view('/','welcome');
Route::get('/login', [UserController::class, 'Login']);
Route::post('/login', [UserController::class, 'LoginGomb']);
Route::get('/reg', [UserController::class, 'RegForm']);
Route::post('/reg', [UserController::class, 'RegButton']);
Route::get('/newpass', [UserController::class, 'Newpass']);
Route::post('/newpass', [UserController::class, 'NewpassButton']);
Route::get('/valaszto', [FantasyController::class, 'Valaszto']);
Route::get('/jatekterlovag', [FantasyController::class, 'Jatekterlovag']);
Route::get('/bevezeto', [FantasyController::class, 'Bevezeto']);
