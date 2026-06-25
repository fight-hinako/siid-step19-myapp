<?php


use Illuminate\Support\Facades\Route;

use App\Livewire\CreatePost;
use App\Livewire\ShowPosts;
use App\Livewire\ShowPost;
use App\Livewire\MyPosts;
use App\Livewire\EditPost;
use App\Livewire\Dashboard;

Route::view('/', 'welcome')->name('home');


Route::middleware(['auth'])->group(function () {
    Route::get('dashboard',Dashboard::class)->name('dashboard');
});

Route::middleware(['auth', 'verified'])->group(function () {
Route::get('/posts/create', CreatePost::class)
    ->name('posts.create');

 Route::get('/posts/{post}', ShowPost::class)->name('post');
 Route::get('/posts/{post}/edit', EditPost::class)->name('posts.edit');

 Route::get('/my-posts', MyPosts::class)->name('my-posts');


});

Route::get('/posts', ShowPosts::class)->name('posts');


// Route::middleware(['auth'])->group(function () {
//     Route::view('posts/create', 'posts.create')
//         ->name('posts.create');
// });
require __DIR__.'/settings.php';
