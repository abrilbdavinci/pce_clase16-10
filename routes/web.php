<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [\App\Http\Controllers\HomeController::class, 'home'])
    ->name('home');

Route::get('/quienes-somos',[\App\Http\Controllers\AboutController::class, 'about'])
    ->name('about');

Route::get('peliculas/listado', [\App\Http\Controllers\MoviesController::class, 'index'])
    ->name('movies.index');

Route::get('peliculas/{id}', [\App\Http\Controllers\MoviesController::class, 'view'])
    ->name('movies.view')
    ->whereNumber('id');

Route::get('peliculas/publicar',[\App\Http\Controllers\MoviesController::class, 'create'] )
    ->name('movies.create');

Route::post('peliculas/publicar',[\App\Http\Controllers\MoviesController::class, 'store'] )
    ->name('movies.store');

Route::get('peliculas/{id}/eliminar', [\App\Http\Controllers\MoviesController::class, 'delete'] )
    ->name('movies.delete');

Route::delete('peliculas/{id}/eliminar', [\App\Http\Controllers\MoviesController::class, 'destroy'] )
    ->name('movies.destroy');

Route::get('peliculas/editar/{id}', [\App\Http\Controllers\MoviesController::class, 'edit'])
    ->name('movies.edit');

Route::put('peliculas/editar/{id}', [\App\Http\Controllers\MoviesController::class, 'update'])
    ->name('movies.update');

Route::get('iniciar-sesion', [\App\Http\Controllers\AuthController::class, 'login'])
    ->name('auth.login');

Route::post('iniciar-sesion', [\App\Http\Controllers\AuthController::class, 'authenticate'])
    ->name('auth.authenticate');

