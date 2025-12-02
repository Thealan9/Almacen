<?php

use App\Livewire\Inquilinos;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;
use App\Livewire\Propiedads;
use App\Livewire\Products;
use App\Livewire\Registro;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

    Route::get('/almacen',Products::class)->name('almacen')->middleware(['auth']);
    Route::get('/historial',Registro::class)->name('historial')->middleware(['auth']);

require __DIR__.'/auth.php';
