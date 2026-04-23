<?php

use App\Http\Controllers\EventController;
use App\Http\Controllers\EventParticipantController;
use App\Http\Controllers\ParticipantController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('events.index'));

Route::resource('events', EventController::class)
    ->only(['index', 'create', 'store', 'show']);

Route::post('events/{event}/participants', [EventParticipantController::class, 'store'])
    ->name('events.participants.store');

Route::resource('participants', ParticipantController::class)
    ->only(['index', 'create', 'store']);
