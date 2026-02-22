<?php

use App\Mail\SendEmail;
use App\Models\Spendings;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::livewire('/product', 'products.index')->name('products.index');
    Route::livewire('/product/create', 'products.create')->name('products.create');
    Route::livewire('/product/edit', 'products.edit')->name('products.edit');

    Route::get('send-mail', function () {
    
    $spending = Spendings::latest()->first();

    Mail::to(auth()->user())->send(new SendEmail($spending));

    return "Mail sent to " . auth()->user()->email;
});
});



require __DIR__.'/settings.php';
