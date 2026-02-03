<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;

// Route::get('debug', function() {
//     return '
//         <h1>Debug Info</h1>
//         <p>Base URL: ' . url('/') . '</p>
//         <p>Current URL: ' . url()->current() . '</p>
//         <p>Full URL: ' . url()->full() . '</p>
//         <p>APP_URL: ' . config('app.url') . '</p>
//         <hr>
//         <p><a href="' . route('login') . '">Login Page</a></p>
//         <p><a href="' . route('register') . '">Register Page</a></p>
//         <p><a href="' . route('home') . '">Home Page</a></p>
//     ';
// })->name('debug');


Route::get('/', function () {
    return view('welcome'); 
})->name('home');


Route::get('/login', function(){
    return 'suka blyat';
})->name('login');
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);


Route::middleware(['auth'])->group(function () {

    Route::get('/profile', function () {
        return view('profile');
    })->name('profile');
    

    Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        

        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
        
        Route::post('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])
            ->name('users.toggle-status');
    });
});