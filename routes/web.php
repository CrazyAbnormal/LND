<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TrainingController;
use App\Models\Training;
use App\Models\User;

Route::get('/', function () {
    return view('auth.login');
});

Route::view('/login', 'auth.login')->name('login');
Route::get('/user', function () {
    $user = User::first();
    $trainings = $user
        ? Training::where('user_id', $user->id)->latest()->get()
        : collect();

    return view('user.dashboard', [
        'user' => $user,
        'trainings' => $trainings,
    ]);
})->name('user.dashboard');

Route::post('/trainings', [TrainingController::class, 'store'])->name('trainings.store');
