<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\GamesController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

use App\Models\Score;
use App\Models\User;
use App\Models\games;

Route::get('/', function () {
    return view('welcome');
});

//Route for admin users
Route::get('/admin', [AdminController::class,'index']);
//Route for platform users
Route::get('/admin/users',[UserController::class,'index']);
//Route for usernames
Route::get('/admin/users/{user}', [UserController::class, 'show']);
//Route for games
Route::get('/admin/games',[GamesController::class,'index'])->name('admin.games.index');
//Route for one game
Route::get('/admin/games/{game:slug}', [GamesController::class,'show']);

// block user
Route::put('/admin/users/{user}/block', [UserController::class, 'block']);
// unblock user
Route::put('/admin/users/{user}/unblock', [UserController::class, 'unblock']); 

//Delete game
Route::delete('/admin/games/{game:slug}', [GamesController::class,'destroy']
);


Route::get('test',function(){

    // //Finds Primary Key
    // return User::find(1);

    // //Conditional Query
    // return User::where('block_reason','like', '%spam%')->get();

    // //Find many possible values
    // return Score::whereNotIn('id',[1,3,5])->get();

    // //aggregate functions
    // return User::where('is_blocked',0)->count();

    // //Get min or max Score
    // return Score::min('score');

    //find user developed games
    // return User::find(1)->playedGames;
});