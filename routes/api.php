<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('public')->group(function(){

    Route::post('/register', 'App\Http\Controllers\LoginController@register')->name('register');

    Route::post('/login', 'App\Http\Controllers\LoginController@login')->name('login');

    Route::post('/refresh-token', 'App\Http\Controllers\LoginController@refreshToken')->name('refresh.token');

    Route::get('/group/index', 'App\Http\Controllers\GroupController@index')->name('group.index');
});

Route::prefix('user')->middleware('detectUser')->group(function(){

    Route::get('/info', 'App\Http\Controllers\UserController@info')->name('user.info');

    Route::get('/post/view', 'App\Http\Controllers\UserController@postView')->name('user.post.view');

    Route::get('/post/search', 'App\Http\Controllers\UserController@search')->name('user.post.search');
});

Route::prefix('tag')->middleware('detectUser')->group(function(){

    Route::get('/index', 'App\Http\Controllers\TagController@index')->name('tag.index');
});

Route::prefix('post')->middleware('detectUser')->group(function(){

    Route::post('/create', 'App\Http\Controllers\PostController@create')->name('post.create');

    Route::post('/ai', 'App\Http\Controllers\PostController@ai')->name('post.ai');

    Route::post('/edit', 'App\Http\Controllers\PostController@edit')->name('post.edit');

    Route::get('/comments', 'App\Http\Controllers\PostController@comments')->name('post.comments');

    Route::middleware('detectUser')->get('/detail', 'App\Http\Controllers\PostController@detail')->name('post.detail');
});

Route::prefix('comment')->middleware('detectUser')->group(function(){

    Route::post('/create', 'App\Http\Controllers\CommentController@create')->name('post.create');
});
