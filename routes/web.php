<?php

use App\Http\Controllers\Admin\OrganizationController as AdminOrganizationController;
use App\Http\Controllers\OrganizationSignupController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'landing')->name('landing');
Route::view('/pricing', 'pricing')->name('pricing');

Route::post('/signup', [OrganizationSignupController::class, 'store'])
    ->name('organizations.signup');

Route::prefix('admin')->group(function () {
    Route::get('/organizations', [AdminOrganizationController::class, 'index'])
        ->name('admin.organizations.index');

    Route::post('/organizations/{organization}/approve', [AdminOrganizationController::class, 'approve'])
        ->name('admin.organizations.approve');
});
