<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\FestivalController;
use App\Http\Controllers\ArtistController;

Route::get('/', function () {
    return redirect()->route('festivals.index');
});

Route::resource('locations', LocationController::class);
Route::resource('festivals', FestivalController::class);
Route::resource('artists', ArtistController::class);

Route::post('festivals/{festival}/artists', [FestivalController::class, 'attachArtist'])->name('festivals.artists.attach');
Route::delete('festivals/{festival}/artists/{artist}', [FestivalController::class, 'detachArtist'])->name('festivals.artists.detach');
