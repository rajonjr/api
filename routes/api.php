<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\PostController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/all/posts', [PostController::class, 'allPost']);
Route::get('/single/post/{post_id}', [PostController::class, 'getPost']);

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    //Post CRUD api
    Route::post('/create/post', [PostController::class, 'createPost']);
    Route::post('/edit/post', [PostController::class, 'editPost']);
    Route::post('/update/post/{post_id}', [PostController::class, 'updatePost']);
    Route::post('/delete/post/{post_id}', [PostController::class, 'deletePost']);

    //Comment
    Route::post('/comment', [CommentController::class, 'postComment']);
    //Like
    Route::post('/like', [LikeController::class, 'postLike']);

});
