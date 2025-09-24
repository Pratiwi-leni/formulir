<?php

use App\Http\Controllers\formcontroller;

Route::get('/form', function () {
    return view('form');
});


Route::get('/form', [FormController::class, 'create'])->name('form.create');
Route::post('/form', [FormController::class, 'store'])->name('form.store');

