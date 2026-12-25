<?php

use App\Http\Controllers\Api\N8nInboundApiController;
use Illuminate\Support\Facades\Route;

// ─── Inbound n8n AI Automation API (Hashed Service Token + Rate Limited) ───
Route::middleware('throttle:60,1')->group(function () {
    Route::get('/products', [N8nInboundApiController::class, 'getProduct'])
        ->middleware('n8n.token:products:read')
        ->name('api.n8n.products');

    Route::post('/tasks', [N8nInboundApiController::class, 'createTask'])
        ->middleware('n8n.token:tasks:write')
        ->name('api.n8n.tasks.store');

    Route::post('/n8n/events', [N8nInboundApiController::class, 'recordAiEvent'])
        ->middleware('n8n.token:events:write')
        ->name('api.n8n.events.store');
});
