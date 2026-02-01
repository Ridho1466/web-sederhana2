<?php

use App\Models\Article;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\GalleryController;

Route::get('/', HomeController::class);

Route::get('/about', [AboutController::class,  'index']);

Route::get('/contact', [ContactController::class, 'index']);

Route::get('/gallery', [GalleryController::class, 'index']);




#User:
Route::post('/users', [UserController::class, 'store']);
Route::get('/users', [UserController::class, 'index']);

Route::get('/users/create', [UserController::class, 'create']);


Route::get('/users/{user:id}', [UserController::class, 'show']);

Route::get('/users/{user:id}/edit', [UserController::class, 'edit']);

Route::put('/users/{user}', [UserController::class, 'update']);






















// Route::get('/article/create', function () {
//     Article::create([
//         'title' => $title = 'My first article',
//         'slug' => str($title)->slug(),
//         'body' => $body = 'This is body of my first article',
//         'teaser' => $teaser = str($body)->limit(160),
//         'meta_title' => $title,
//         'meta_description' => $teaser,
//     ]);
// });















// Route::get('/users', function (){
//     $users = [
//         ['id' => 1, 'name' => 'Dodo', 'email' => 'handoko@gmail.com'],
//         ['id' => 2, 'name' => 'Dodi', 'email' => 'handoko@gmail.com']
//     ];

//     return view('index', compact('users'));

// });
