<?php 

use Illuminate\Support\Facades\Route;
use App\Models\User;
use App\Http\Controllers\Api\ScoreController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/cek-mongo', function () {
    $users = User::all();
    return $users;
});

Route::resource('/api/scores', ScoreController::class);