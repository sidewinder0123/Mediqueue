<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\PreListingController;
use App\Http\Controllers\Api\RoleController;
use App\Http\Controllers\Api\ClinicalRecordController;
use App\Http\Controllers\ClinicalRecordController as ControllersClinicalRecordController;
use App\Models\ClinicalRecord;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

Route::middleware(['role:Admin'])->group(function () {

    Route::controller(UserController::class)->group(function () {
        Route::post('/storeUser', 'storeUser');
    });

});

});

Route::controller(UserController::class)->group(function () {
    Route::get('/loadUsers', 'loadUsers');
    Route::put('/updateUser/{user}', 'updateUser');
    Route::put('/destroyUser/{user}', 'destroyUser');
    });

Route::controller(RoleController::class)->group(function () {
    Route::get('/loadRoles', 'loadRoles');
    Route::post('/storeRole', 'storeRole');
    Route::put('/updateRole/{role}', 'updateRole');
    Route::put('/destroyRole/{role}', 'destroyRole');

    });

Route::controller(PreListingController::class)->group(function () {
    Route::post('/prelistings', 'store');
    Route::post('/walkins', 'storeWalkIn');
    Route::delete('/destroyPreListing/{id}', 'destroyPreListing');
    Route::get('/pendingPreListings', 'loadPendingPreListings');
    Route::get('/confirmedPreListings', 'loadConfirmedPreListings');
    Route::post('/prelistings/{id}/confirm', 'confirm');
    Route::get('/prelistings/{id}/print', 'print')->name('prelistings.print');
    Route::get('prelistings/{id}/print-pdf', 'printPdf')->name('prelistings.printPdf');

});

Route::controller(ClinicalRecordController::class)->group(function () {
    Route::get('/clinical-records', 'index');
    Route::post('/storeRecord', 'storeRecord');
    Route::get('/loadRecord/{id}', 'loadRecord');
    Route::put('/updateRecord/{id}', 'updateRecord');
    Route::put('/destroyRecord/{id}', 'destroyRecord');
    Route::get('/clinical-records/{id}/download', 'downloadPdf')->name('clinical-records.downloadPdf');

});




