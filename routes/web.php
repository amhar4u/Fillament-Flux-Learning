<?php

use App\Models\Post;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/view-posts', function () {
//     return view('components.post.view');
// });

Route::livewire('/view-posts', 'post.view');
Route::livewire('/home', 'home');