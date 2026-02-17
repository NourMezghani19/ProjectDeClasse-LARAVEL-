<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\RegistrationController;


Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');


Route::middleware('auth')->group(function () {

    
    Route::get('/events', [EventController::class, 'index'])
        ->name('events.index');

    Route::get('/events/{id}', [EventController::class, 'show'])
        ->name('events.show');
  Route::delete('/events/{event}/unregister', [RegistrationController::class, 'destroy'])
        ->name('events.unregister');

  
    Route::post('/events/{event}/register', [RegistrationController::class, 'store'])
        ->name('events.register');

  

Route::post('/users/registrations', [RegistrationController::class, 'store'])
        ->name('registrations.store');
    Route::get('/users', [RegistrationController::class, 'myRegistrations'])
        ->name('registrations.myRegistrations');
});


Route::prefix('admin')
    ->middleware(['auth', 'admin'])
    ->group(function () {

   

        Route::get('/users/{user}', [UserController::class, 'show'])
            ->name('admin.users.show');

        Route::get('/categories', [CategoryController::class, 'index'])
            ->name('admin.categories.index');

        Route::get('/categories/create', [CategoryController::class, 'create'])
            ->name('admin.categories.create');

        Route::post('/categories', [CategoryController::class, 'store'])
            ->name('admin.categories.store');

        Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])
            ->name('admin.categories.edit');

        Route::put('/categories/{category}', [CategoryController::class, 'update'])
            ->name('admin.categories.update');

        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])
            ->name('admin.categories.destroy');


        Route::get('/events', [EventController::class, 'adminIndex'])
            ->name('admin.events.index');

        Route::get('/events/create', [EventController::class, 'create'])
            ->name('admin.events.create');

        Route::post('/events', [EventController::class, 'store'])
            ->name('admin.events.store');

        Route::get('/events/{event}/edit', [EventController::class, 'edit'])
            ->name('admin.events.edit');

        Route::put('/events/{event}', [EventController::class, 'update'])
            ->name('admin.events.update');

        Route::delete('/events/{event}', [EventController::class, 'destroy'])
            ->name('admin.events.destroy');

        Route::get('/registrations', [RegistrationController::class, 'allRegistrations'])
            ->name('admin.registrations.index');
});