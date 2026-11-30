
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TicketController;

Route::get('/', function () {
    return redirect('/tickets');
});

Route::get('/tickets', [TicketController::class, 'index']);

Route::get('/profil-pelapor', [TicketController::class, 'profil']);
