<?php

use Illuminate\Support\Facades\Route;

Route::get('/dashboard', function () {
    $user = auth()->user();

    if ($user && in_array($user->role, ['admin', 'staff'], true)) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('account.index');
})->middleware(['auth'])->name('dashboard');

require __DIR__.'/store.php';
require __DIR__.'/admin.php';
require __DIR__.'/settings.php';
