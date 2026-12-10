<?php

use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect('/tickets'));

Route::resource('tickets', TicketController::class)
    ->only(['index', 'create', 'store', 'show']);