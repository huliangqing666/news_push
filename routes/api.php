<?php

use App\Http\Controllers\Api\QueueController;
use App\Http\Controllers\Api\WecomQueueController;
use Illuminate\Support\Facades\Route;

Route::post('/wecom/queue-text', [WecomQueueController::class, 'queueText']);
Route::get('/queue/stats', [QueueController::class, 'stats']);

