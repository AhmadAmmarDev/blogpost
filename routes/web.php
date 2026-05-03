<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('posts.index');
});

Route::resource('posts', PostController::class);

Route::middleware('auth')->group(function () {
    // These methods already covered by resource, but we apply middleware here if needed.
    // However, it's better to protect specific methods in the controller or use authorizeResource.
});

Route::get('/dashboard', function () {
    $stats = [
        'total_posts' => \App\Models\Post::count(),
        'my_posts' => \App\Models\Post::where('author_id', auth()->id())->count(),
    ];
    return view('dashboard', compact('stats'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    Route::middleware('can:admin')->group(function () {
        Route::get('/admin/activities', [\App\Http\Controllers\Admin\ActivityController::class, 'index'])->name('admin.activities.index');
        Route::resource('/admin/users', \App\Http\Controllers\Admin\UserController::class)->names('admin.users');
    });
});

require __DIR__.'/auth.php';

