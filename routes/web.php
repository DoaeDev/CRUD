<?php

use App\Http\Controllers\TestController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('posts.index');
});



Route::get('/posts', [TestController::class, 'index'])->name('posts.index');
Route::get('/posts/create',[TestController::class, 'create'])->name('posts.create');

Route::post('/posts',[TestController::class, 'store'])->name( 'posts.store');
Route::get('/posts/{post}',[TestController::class,'show'])->name('posts.show');
Route::get('/posts/{post}/edit' , [TestController:: class, 'edit'])->name('posts.edit');
Route::put('/posts/{post}',[TestController::class,'update'])->name('posts.update');
Route::delete('/posts/{post}', [TestController::class, 'destroy'])->name('posts.destroy');
