<?php
use App\Http\Controllers\BoardListController;
use Illuminate\Support\Facades\Route;
/*
Route::get('/', function () {
    //return view('welcome');
    //return response('hello3333', 200);
});
*/
/*
Route::resource('posts', BoardListController::class);
Route::redirect('/', '/posts');
*/
Route::resource('posts', BoardListController::class);

