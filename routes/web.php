<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChatController;

Route::get('/', [ChatController::class, 'index'])->name('chat.index');
Route::post('/send', [ChatController::class, 'store'])->name('chat.send');
Route::post('/feedback', [ChatController::class, 'feedback'])->name('chat.feedback');
