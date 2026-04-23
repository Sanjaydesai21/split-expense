<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\FileController;

use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return auth()->check() ? redirect()->route('home') : redirect()->route('login');
});

// Login, Register, Logout
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Group routes protected by auth middleware
Route::group(['middleware' => ['auth']], function () {
    Route::get('/home', [GroupController::class, 'index'])->name('home');

    Route::get('/groups', [GroupController::class, 'groups'])->name('groups.groups');
    Route::get('/groups/group_create', [GroupController::class, 'create']);
    Route::post('/groups/store', [GroupController::class, 'store']);

    Route::get('/groups/{id}/add-member', [GroupController::class, 'addMemberForm']);
    Route::post('/groups/{id}/add-member', [GroupController::class, 'storeMember']);

    Route::get('/groups/{id}', [GroupController::class, 'view']);

    // Add Expense
    Route::get('/groups/{id}/add_expense', [GroupController::class, 'addExpenseForm']);
    Route::post('/groups/{id}/add_expense', [GroupController::class, 'storeExpense']);

    // Settle Up
    Route::get('/groups/{id}/settle-up', [GroupController::class, 'show']);
    Route::get('/groups/{id}/settle-up', [GroupController::class, 'settleUp']);

    Route::get('/test', [FileController::class, 'test']);
});
