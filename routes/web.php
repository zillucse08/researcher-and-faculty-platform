<?php

use App\Http\Controllers\PublicationController;
use App\Http\Controllers\ResearchController;
use App\Http\Controllers\TeachingController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/publications', [PublicationController::class, 'index'])->name('publications.index');
Route::get('/publications/{publication:slug}', [PublicationController::class, 'show'])->name('publications.show');

Route::get('/research', [ResearchController::class, 'index'])->name('research.index');
Route::get('/research/projects', [ResearchController::class, 'projects'])->name('research.projects.index');
Route::get('/research/projects/{project:slug}', [ResearchController::class, 'projectShow'])->name('research.projects.show');

Route::get('/teaching', [TeachingController::class, 'index'])->name('teaching.index');
