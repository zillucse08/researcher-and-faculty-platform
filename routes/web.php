<?php

use App\Http\Controllers\PublicationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/publications', [PublicationController::class, 'index'])->name('publications.index');
Route::get('/publications/{publication:slug}', [PublicationController::class, 'show'])->name('publications.show');
