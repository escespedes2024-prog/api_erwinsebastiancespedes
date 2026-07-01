<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductWebController;

Route::get('/', function () {
    return redirect()->route('productos.index');
});

Route::resource('productos', ProductWebController::class);
