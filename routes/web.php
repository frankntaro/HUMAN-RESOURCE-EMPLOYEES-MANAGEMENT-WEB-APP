<?php

use App\Livewire\Admin;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Dashboard and Companies
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', Admin\Dashboard::class)->name('dashboard');

    Route::prefix('companies')->name('companies.')->group(function () {
        Route::get('/', Admin\Companies\Index::class)->name('index');
        Route::get('/create', Admin\Companies\Create::class)->name('create');
        Route::get('/{id}/edit', Admin\Companies\Edit::class)->name('edit');
    });
});

// Company Context Protected Routes
Route::middleware(['company.context'])->group(function () {
  
    // Departments
    Route::prefix('departments')->name('departments.')->middleware(['auth', 'verified'])->group(function () {
        Route::get('/', Admin\Departments\Index::class)->name('index');
        Route::get('/create', Admin\Departments\Create::class)->name('create');
        Route::get('/{id}/edit', Admin\Departments\Edit::class)->name('edit');
    });
    Route::prefix('designations')->name('designations.')->group(callback: function () {
    Route::get( '/', action: Admin\Designations\Index::class)->name(name: 'index');
    Route::get( '/create', action: Admin\Designations\Create::class)->name(name: 'create');
    Route::get('/{id}/edit', action: Admin\Designations\Edit::class)->name(name: 'edit');
});


    // Employees
    Route::prefix('employees')->name('employees.')->middleware(['auth', 'verified'])->group(function () {
        Route::get('/', Admin\Employees\Index::class)->name('index');
        Route::get('/create', Admin\Employees\Create::class)->name('create');
        Route::get('/{id}/edit', Admin\Employees\Edit::class)->name('edit');
    });

    // Contracts
    Route::prefix('contracts')->name('contracts.')->middleware(['auth', 'verified'])->group(function () {
        Route::get('/', Admin\Contracts\Index::class)->name('index');
        Route::get('/create', Admin\Contracts\Create::class)->name('create');
        Route::get('/{id}/edit', Admin\Contracts\Edit::class)->name('edit');
    });

    // Payrolls
    Route::prefix('payrolls')->name('payrolls.')->middleware(['auth', 'verified'])->group(function () {
        Route::get('/', Admin\Payrolls\Index::class)->name('index');
        Route::get('/{id}/show', Admin\Payrolls\Show::class)->name('show'); // corrected route name
    });
    Route::prefix('payments')->name('payments.')->group(callback: function () {
    Route::get(uri: '/', action: Admin\Payments\Index::class)->name(name: 'index');
    Route::get(uri: '/{id}/show', action: Admin\Payments\Show::class)->name(name: 'show');
});
});

// Volt Settings Pages
Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');
    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

// Auth Routes
require __DIR__.'/auth.php';
