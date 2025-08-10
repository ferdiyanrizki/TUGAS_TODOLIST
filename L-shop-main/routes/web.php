<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TodoController;

use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return redirect()->route('todo.index');
});

Route::resource('todo', TodoController::class);
Route::put('todo/{todo}/status', [TodoController::class, 'updateStatus'])->name('todo.updatestatus');
Route::put('todo/{todo}/removefile', [TodoController::class, 'removeFile'])->name('todo.removefile');
