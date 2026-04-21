<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\WecomMessageAdminController;

Route::get('/', function () {
    return view('welcome');
});



Route::get('/test',[\App\Http\Controllers\TestController::class,'index']);

Route::prefix('admin')->group(function () {
    Route::get('/wecom-messages', [WecomMessageAdminController::class, 'index'])->name('admin.wecom-messages.index');
    Route::get('/wecom-messages/create', [WecomMessageAdminController::class, 'create'])->name('admin.wecom-messages.create');
    Route::post('/wecom-messages', [WecomMessageAdminController::class, 'store'])->name('admin.wecom-messages.store');
    Route::get('/wecom-messages/{wecomMessage}', [WecomMessageAdminController::class, 'show'])->name('admin.wecom-messages.show');
});
