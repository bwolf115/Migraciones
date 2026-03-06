<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NoteController;

Route::get('/note', [NoteController::class, 'index'])->name('notes.index');
Route::get('/note/create', [NoteController::class, 'create'])->name('notes.create');
Route::post('/note/store', [NoteController::class, 'store'])->name('notes.store');