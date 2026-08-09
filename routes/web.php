<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CvController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PublicationController;
use App\Http\Controllers\ResearchController;
use App\Http\Controllers\RobotsController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\TeachingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/about', [AboutController::class, 'index'])->name('about');

Route::get('/publications', [PublicationController::class, 'index'])->name('publications.index');
Route::get('/publications/{publication:slug}', [PublicationController::class, 'show'])->name('publications.show');

Route::get('/research', [ResearchController::class, 'index'])->name('research.index');
Route::get('/research/projects', [ResearchController::class, 'projects'])->name('research.projects.index');
Route::get('/research/projects/{project:slug}', [ResearchController::class, 'projectShow'])->name('research.projects.show');

Route::get('/teaching', [TeachingController::class, 'index'])->name('teaching.index');

Route::get('/activities', [ActivityController::class, 'index'])->name('activities.index');

Route::get('/news', [NewsController::class, 'index'])->name('news.index');
Route::get('/news/{post:slug}', [NewsController::class, 'show'])->name('news.show');

Route::get('/cv', [CvController::class, 'show'])->name('cv.show');

Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.store');

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', [RobotsController::class, 'index'])->name('robots');

Route::get('/media/{media}', [MediaController::class, 'show'])->name('media.show');
