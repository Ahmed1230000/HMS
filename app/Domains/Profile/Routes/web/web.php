<?php

use Illuminate\Support\Facades\Route;



Route::middleware(['verified', 'auth'])->group(function () {

    Route::livewire('profile', 'pages::profile.index')->name('profile');
});
