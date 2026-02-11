<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReligionController;

Route::get('/dashboard', function () {
    return view('dashboard');
});

Route::get('/religion', [ReligionController::class, 'index']);

Route::get('/religion', [ReligionController::class, 'index'])->name('religion.index');
Route::get('/religion/create', [ReligionController::class, 'create'])->name('religion.create');
Route::post('/religion/store', [ReligionController::class, 'store'])->name('religion.store');
Route::get('/religion/edit/{id}', [ReligionController::class, 'edit'])->name('religion.edit');
Route::post('/religion/update/{id}', [ReligionController::class, 'update'])->name('religion.update');
Route::get('/religion/delete/{id}', [ReligionController::class, 'destroy'])->name('religion.delete');

Route::get('/religion/trash', [ReligionController::class, 'trash'])->name('religion.trash');
Route::get('/religion/restore/{id}', [ReligionController::class, 'restore'])->name('religion.restore');
Route::get('/religion/force-delete/{id}', [ReligionController::class, 'forceDelete'])->name('religion.forceDelete');


