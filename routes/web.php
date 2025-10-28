<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\HotelFacilityController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\RoomFacilityController;
use App\Http\Controllers\RoomTypeController;
use App\Http\Controllers\TransactionController;

Route::group(['middleware' => 'prevent'], function () {

    // ──────────────────────────────────────────────────────────────
    // الصفحات العامة (لا تحتاج تسجيل دخول)
    // ──────────────────────────────────────────────────────────────
    Route::get('/', [HomeController::class, 'index'])->name('landing');
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/detail/room/{id}', [RoomTypeController::class, 'detailRoom'])->name('detail.room');

    // Auth (login / register / …)
    Auth::routes();

    // ──────────────────────────────────────────────────────────────
    // كل ما يحتاج تسجيل دخول (auth)
    // ──────────────────────────────────────────────────────────────
    Route::middleware('auth')->group(function () {

        // ──────── Customer Routes (بدون prefix للـ booking) ────────
        Route::prefix('customer')->name('customer.')->group(function () {
            Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions');
            Route::get('/cancel/{id}', [TransactionController::class, 'transactionCancel'])->name('cancel');
            Route::get('/confirm-payment/{id}', [TransactionController::class, 'transactionPay'])->name('confirm-payment');
            Route::get('/transaction/proof/{id}', [TransactionController::class, 'transactionProof'])->name('transaction.proof');
        });

        // ──────── Booking Form (نقلناه خارج prefix لتفادي التعارض) ────────
        // هذا هو الـ route الذي يُستدعى في الـ Blade بـ route('booking.submit')
        Route::get('/booking-form', [TransactionController::class, 'showBookingForm'])
            ->name('booking.form');
        Route::post('/booking-form', [TransactionController::class, 'submitBookingForm'])
            ->name('booking.submit');   // <-- هذا هو الاسم الصحيح

        // ──────── باقي الـ Customer Routes (payment …) ────────
        Route::get('/pay', [PaymentController::class, 'index'])->name('customer.pay');
        Route::post('/invoice', [PaymentController::class, 'invoice'])->name('customer.invoice');
        Route::post('/payment/proof/upload', [PaymentController::class, 'uploadProof'])->name('upload.proof');
        Route::get('/transaction/proof/print/{id}', [PaymentController::class, 'transactionProofPrint'])
            ->name('transaction.proof.print');

        // ──────────────────────────────────────────────────────────────
        // Admin Routes
        // ──────────────────────────────────────────────────────────────
        Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {

            Route::get('/', [HomeController::class, 'admin'])->name('home');
            Route::get('/logs', [TransactionController::class, 'logs'])->name('logs');

            // Rooms
            Route::resource('room', RoomController::class)->names([
                'index'   => 'room.index',
                'create'  => 'room.create',
                'store'   => 'room.store',
                'show'    => 'room.show',
                'edit'    => 'room.edit',
                'update'  => 'room.update',
            ])->except('destroy');
            Route::get('room/delete/{id}', [RoomController::class, 'destroy'])->name('room.delete');

            // Room Types
            Route::resource('roomtype', RoomTypeController::class)->names([
                'index'   => 'roomtype.index',
                'create'  => 'roomtype.create',
                'store'   => 'roomtype.store',
                'show'    => 'roomtype.show',
                'edit'    => 'roomtype.edit',
                'update'  => 'roomtype.update',
            ])->except('destroy');
            Route::get('roomtype/delete/{id}', [RoomTypeController::class, 'destroy'])->name('roomtype.delete');

            // Room Facilities
            Route::resource('roomfacility', RoomFacilityController::class)->names([
                'index'   => 'roomfacility.index',
                'create'  => 'roomfacility.create',
                'store'   => 'roomfacility.store',
                'show'    => 'roomfacility.show',
                'edit'    => 'roomfacility.edit',
                'update'  => 'roomfacility.update',
            ])->except('destroy');
            Route::get('roomfacility/delete/{id}', [RoomFacilityController::class, 'destroy'])->name('roomfacility.delete');

            // Hotel Facilities
            Route::resource('hotelfacility', HotelFacilityController::class)->names([
                'index'   => 'hotelfacility.index',
                'create'  => 'hotelfacility.create',
                'store'   => 'hotelfacility.store',
                'show'    => 'hotelfacility.show',
                'edit'    => 'hotelfacility.edit',
                'update'  => 'hotelfacility.update',
            ])->except('destroy');
            Route::get('hotelfacility/delete/{id}', [HotelFacilityController::class, 'destroy'])->name('hotelfacility.delete');
        });

        // ──────────────────────────────────────────────────────────────
        // Receptionist Routes
        // ──────────────────────────────────────────────────────────────
        Route::middleware('receptionis')
            ->prefix('receptionis')
            ->name('receptionis.')
            ->group(function () {

                Route::get('/', [HomeController::class, 'receptionis'])->name('home');
                Route::get('/reservations', [TransactionController::class, 'reservations'])->name('reservations');

                Route::get('/to_process/{id}', [TransactionController::class, 'toProcessTransaction'])->name('toprocess');
                Route::get('/to_verified/{id}', [TransactionController::class, 'toVerifiedTransaction'])->name('toverified');
                Route::get('/to_failed/{id}', [TransactionController::class, 'toFailedTransaction'])->name('tofailed');
                Route::get('/to_rejected/{id}', [TransactionController::class, 'toRejectedTransaction'])->name('torejected');

                Route::get('/checkin', [TransactionController::class, 'checkIn'])->name('checkin');
                Route::get('/checkin-pdata', [TransactionController::class, 'checkInPersonalData'])->name('checkin.pdata');
                Route::post('/checkin/post', [TransactionController::class, 'checkInPost'])->name('checkin.post');
                Route::post('/checkin-pdata/post', [TransactionController::class, 'checkInPersonalDataPost'])->name('checkin.pdata.post');

                Route::get('/checkout/{id}', [TransactionController::class, 'checkOut'])->name('checkout');
                Route::get('/checkout-pdata/{id}', [TransactionController::class, 'checkPersonalDataOut'])->name('pdata.checkout');

                Route::get('/logs', [TransactionController::class, 'logs'])->name('logs');
                Route::post('/proof/upload', [PaymentController::class, 'receptionisUploadProof'])->name('upload.proof');
            });
    });
});