<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\ReservationController;
use Illuminate\Support\Facades\Route;

// US1
Route::get('/', [HotelController::class, 'listerHotels'])->name('accueil');

// US2
Route::get('/hotel', [HotelController::class, 'detailHotel'])->name('hotel');

// US3
Route::get('/inscription', [ClientController::class, 'clientSaisir'])->name('inscription');
Route::post('/inscription', [ClientController::class, 'clientCreer']);

// US4
Route::get('/connexion', [ClientController::class, 'connexionSaisir'])->name('connexion');
Route::post('/connexion', [ClientController::class, 'connexion']);
Route::get('/deconnexion', [ClientController::class, 'deconnexion'])->name('deconnexion');

// US5
Route::get('/reservation', [ReservationController::class, 'reservationSaisir'])->name('reservation');
Route::post('/reservation', [ReservationController::class, 'reservationCreer']);

// US6
Route::get('/mesreservations', [ReservationController::class, 'mesReservations'])->name('mesreservations');

// =====================================================================
// BACK-OFFICE (espace administrateur / gerant d'hotel)
// =====================================================================
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/connexion', [Admin\AuthController::class, 'formulaire'])->name('connexion');
    Route::post('/connexion', [Admin\AuthController::class, 'connexion']);

    // pages accessibles aux admins et aux gerants
    Route::middleware('admin')->group(function () {
        Route::post('/deconnexion', [Admin\AuthController::class, 'deconnexion'])->name('deconnexion');
        Route::get('/', [Admin\TableauBordController::class, 'index'])->name('tableau');

        Route::get('/hotels', [Admin\HotelController::class, 'index'])->name('hotels.index');
        Route::get('/hotels/{hotel}/modifier', [Admin\HotelController::class, 'edit'])->name('hotels.edit');
        Route::put('/hotels/{hotel}', [Admin\HotelController::class, 'update'])->name('hotels.update');

        Route::post('/hotels/{hotel}/chambres', [Admin\ChambreController::class, 'store'])->name('chambres.store');
        Route::delete('/chambres/{chambre}', [Admin\ChambreController::class, 'destroy'])->name('chambres.destroy');

        Route::get('/reservations', [Admin\ReservationController::class, 'index'])->name('reservations.index');
        Route::get('/reservations/export', [Admin\ReservationController::class, 'export'])->name('reservations.export');
        Route::get('/reservations/{reservation}', [Admin\ReservationController::class, 'show'])->name('reservations.show');
        Route::delete('/reservations/{reservation}', [Admin\ReservationController::class, 'destroy'])->name('reservations.destroy');

        Route::get('/clients', [Admin\ClientController::class, 'index'])->name('clients.index');
        Route::get('/clients/{client}', [Admin\ClientController::class, 'show'])->name('clients.show');

        Route::get('/mot-de-passe', [Admin\AdministrateurController::class, 'motDePasse'])->name('motdepasse');
        Route::put('/mot-de-passe', [Admin\AdministrateurController::class, 'changerMotDePasse']);
    });

    // pages reservees aux administrateurs
    Route::middleware('admin:admin')->group(function () {
        Route::get('/hotels/nouveau', [Admin\HotelController::class, 'create'])->name('hotels.create');
        Route::post('/hotels', [Admin\HotelController::class, 'store'])->name('hotels.store');
        Route::delete('/hotels/{hotel}', [Admin\HotelController::class, 'destroy'])->name('hotels.destroy');

        Route::get('/comptes', [Admin\AdministrateurController::class, 'index'])->name('comptes.index');
        Route::post('/comptes', [Admin\AdministrateurController::class, 'store'])->name('comptes.store');
        Route::patch('/comptes/{administrateur}/basculer', [Admin\AdministrateurController::class, 'basculer'])->name('comptes.basculer');
    });
});
