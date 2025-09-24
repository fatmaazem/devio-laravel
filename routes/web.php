<?php
use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\Front\PostController As FrontPostController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostsController; 
use App\Http\Controllers\UserController; 
use App\Http\Controllers\TagController; 
use App\Http\Controllers\AjaxTagController; 

//Route::get('/', function () {
    //return view('home');
//});
Route::get('/', [HomeController::class, 'index'])->name('front.home');
Route::get('/about', [HomeController::class, 'about'])->name('front.about');
Route::get('/contact', [HomeController::class, 'contact'])->name('front.contact');
Route::post('/contact', [HomeController::class, 'sendMessage'])->name('front.sendMessage');
Route::get('search', [FrontPostController::class, 'search'])->name('front.search');
Route::middleware('auth')->group(function(){
Route::get('posts', [PostsController::class, 'index'])->name('posts.index');

Route::get('posts/create', [PostsController::class, 'create']);



Route::get('posts/{id}', [PostsController::class, 'show']);
Route::post('posts', [PostsController::class, 'store']);

Route::get('posts/{id}/edit', [PostsController::class, 'edit']);
Route::put('posts/{id}', [PostsController::class, 'update']);
Route::delete('posts/{id}', [PostsController::class, 'destroy']);
Route::get('posts/search', [PostsController::class, 'search']);
Route::resource('users',UserController::class);//->middleware('can:admin_control')

Route::get('users/{id}/posts', [UserController::class, 'posts'])->name('users.posts');
Route::resource('tags',TagController::class);
Route::resource('ajax-tags',AjaxTagController::class);

});

Auth::routes();

//Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Auth::routes();

//Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
