<?php

use App\Http\Controllers\Api\ConversationController;
use App\Http\Controllers\Api\MessageController;
use App\Http\Controllers\Api\WidgetController;

Route::post('/widget/initialize', [
    WidgetController::class,
    'initialize',
]);

Route::post('/widget/broadcasting/auth', [
    WidgetController::class,
    'authorizeBroadcast',
]);

Route::post('/widget/conversations/start', [
    ConversationController::class,
    'start',
]);

Route::post(
    '/widget/conversations/{conversation}/messages',
    [MessageController::class, 'store']
);
