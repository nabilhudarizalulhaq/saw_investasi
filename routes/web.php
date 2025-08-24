<?php

use Illuminate\Support\Facades\Route;

Route::prefix('admin')->group(function () {
    Route::group(['middleware' => ['auth']], function () {
        Route::get('/home', App\Http\Controllers\Admin\HomeController::class)->name('admin.home');
        Route::resource('/criterias', \App\Http\Controllers\Admin\CriteriaController::class, ['as' => 'admin']);
        Route::resource('/alternatives', \App\Http\Controllers\Admin\AlternativeController::class, ['as' => 'admin']);
        Route::resource('/societies', \App\Http\Controllers\Admin\SocietyController::class, ['as' => 'admin']);
    });
});

Route::get('/', function () {
    if (auth()->guard('society')->check()) {
        return redirect()->route('society.home');
    }
    return \Inertia\Inertia::render('Auth/Society/Login');
});

Route::post('/societies/login', \App\Http\Controllers\Society\LoginController::class)->name('society.login');
Route::get('/societies/register', [\App\Http\Controllers\Society\RegisterController::class, 'index'])->name('society.register.index');
Route::post('/societies/register', [\App\Http\Controllers\Society\RegisterController::class, 'store'])->name('society.register.store');

Route::prefix('society')->group(function () {
    Route::group(['middleware' => 'society'], function () {
        Route::get('/input', App\Http\Controllers\Society\HomeController::class)->name('society.input');
        Route::post('/predict', [App\Http\Controllers\Society\HomeController::class, 'store'])->name('society.data');
        Route::get('/result', App\Http\Controllers\Society\SAWController::class)->name('society.result');
        Route::delete('/result/{session_code}', [App\Http\Controllers\Society\HomeController::class, 'destroy'])->name('society.destroy');
    });
    Route::get('/home', [App\Http\Controllers\Society\HomeController::class, 'home'])->name('society.home');
    Route::get('/table', [App\Http\Controllers\Society\HomeController::class, 'table'])->name('society.table');
});
