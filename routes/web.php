<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MonstersController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [\App\Http\Controllers\PagesController::class,'home'])
->name('pages.home');

Route::get('/monsters/{monster}/edit', [MonstersController::class, 'edit'])
->name('monsters.edit');

Route::put('/monsters/{monster}', [MonstersController::class, 'update'])
->name('monsters.update');


Route::get('/monsters', [\App\Http\Controllers\MonstersController::class, 'index'])
->name('monsters.index');

Route::get('/monsters/{id}/{slug}', [\App\Http\Controllers\MonstersController::class, 'show'])
->name('monsters.show');

Route::get('/monsters/create', [MonstersController::class, 'create'])
->name('monsters.create');

Route::post('/monsters', [MonstersController::class, 'store'])
->name('monsters.store');


Route::delete('/monsters/{monster}', [MonstersController::class, 'destroy'])
->name('monsters.destroy');


