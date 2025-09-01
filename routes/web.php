<?php

use App\Http\Controllers\BillController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('bills.index'));
Route::resource('bills', BillController::class);
