<?php

use App\Http\Controllers\CultureController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PlaceController;
use App\Http\Controllers\SearchController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/wisata', [PlaceController::class, 'wisata'])->name('places.wisata');
Route::get('/kuliner', [PlaceController::class, 'kuliner'])->name('places.kuliner');
Route::get('/tempat/{place:slug}', [PlaceController::class, 'show'])->name('places.show');
Route::get('/event-budaya', [EventController::class, 'index'])->name('events.index');
Route::get('/event/{event:slug}', [EventController::class, 'show'])->name('events.show');
Route::get('/budaya/{culture:slug}', [CultureController::class, 'show'])->name('cultures.show');
Route::get('/cari', SearchController::class)->name('search');
