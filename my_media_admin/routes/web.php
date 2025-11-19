<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ListController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TrendPostController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth:sanctum',config('jetstream.auth_session'),'verified',])->group(function () {

    // admin
    Route::get('dashboard',[ProfileController::class,'index'])->name('dashboard');
    Route::post('admin/update',[ProfileController::class,'update'])->name('admin#update');
    Route::get('admin/changePasswordPage',[ProfileController::class,'changePasswordPage'])->name('admin#changePasswordPage');
    Route::post('admin/changePassword',[ProfileController::class,'changePassword'])->name('admin#changePassword');

    // admin list
    Route::get('admin/list',[ListController::class,'index'])->name('admin#list');
    Route::get('admin/delete/{id}',[ListController::class,'deleteAccount'])->name('admin#accountDelete');
    Route::post('admin/list',[ListController::class,'listSearch'])->name('admin#listSearch');

    //category
    Route::get('category',[CategoryController::class,'index'])->name('admin#category');
    Route::post('category',[CategoryController::class,'createCategory'])->name('category#create');
    Route::get('category/delete/{id}',[CategoryController::class,'deleteCategory'])->name('category#delete');
    Route::post('category/search',[CategoryController::class,'searchCategory'])->name('category#search');
    Route::get('category/update/{id}',[CategoryController::class,'updatePage'])->name('category#updatePage');
    Route::post('category/update/{id}',[CategoryController::class,'updateCategory'])->name('category#update');


    //post
    Route::get('post',[PostController::class,'index'])->name('admin#post');
    Route::post('post/create',[PostController::class,'createPost'])->name('post#create');
    Route::get('post/delete/{id}',[PostController::class,'deletePost'])->name('post#delete');
    Route::get('post/updatePage/{id}',[PostController::class,'updatePage'])->name('post#updatePage');
    Route::post('post/update/{id}',[PostController::class,'updatePost'])->name('post#update');

    //trend post
    Route::get('trendPost',[TrendPostController::class,'index'])->name('admin#trendPost');
    Route::get('trendPost/details/{id}',[TrendPostController::class,'trendPostDetails'])->name('trendPost#details');
});
