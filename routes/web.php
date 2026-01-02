<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\ChatbotController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {
Route::get('/', [ChatbotController::class, 'index'])->name('chat.index');
Route::post('/chat', [ChatbotController::class, 'chat'])->name('chat.process');
Route::post('/clear-chat', [ChatbotController::class, 'clearChat'])->name('chat.clear');

});

require __DIR__.'/auth.php';