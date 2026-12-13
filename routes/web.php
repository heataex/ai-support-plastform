<?php

use App\Http\Controllers\Admin\ConversationController as AdminConversationController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Admin\WebsiteController;
use App\Http\Controllers\Dashboard\ConversationController;
use App\Http\Controllers\Dashboard\ConversationMessageController;
use App\Http\Controllers\ProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/widget/frame', function (Request $request) {
    $publicKey = $request->query('key');

    if (! $publicKey) {
        abort(400, 'Thiếu Widget Public Key.');
    }

    return view('widget.frame', [
        'publicKey' => $publicKey,
    ]);
})->name('widget.frame');

Route::middleware(['auth'])->prefix('dashboard')->name('dashboard.')->group(function () {
    Route::get('/conversations', [ConversationController::class, 'index'])
        ->name('conversations.index');
    Route::get('/conversations/{conversation}', [ConversationController::class, 'show'])
        ->withTrashed()
        ->name('conversations.show');

    Route::post('/conversations/{conversation}/messages', [ConversationMessageController::class, 'store'])
        ->name('conversations.messages.store');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', AdminDashboardController::class)->name('index');
    Route::patch('/conversations/{conversation}/status', [AdminConversationController::class, 'updateStatus'])
        ->name('conversations.status');
    Route::patch('/conversations/{conversation}/assignment', [AdminConversationController::class, 'assign'])
        ->name('conversations.assignment');
    Route::patch('/conversations/{conversation}/ai', [AdminConversationController::class, 'updateAi'])
        ->name('conversations.ai');
    Route::post('/conversations/{conversation}/archive', [AdminConversationController::class, 'archive'])
        ->name('conversations.archive');
    Route::patch('/conversations/{conversation}/restore', [AdminConversationController::class, 'restore'])
        ->withTrashed()
        ->name('conversations.restore');
    Route::resource('staff', StaffController::class)->except('show');
    Route::resource('websites', WebsiteController::class)->except('show');
    Route::resource('faqs', FaqController::class)->except('show');
});

require __DIR__.'/auth.php';
