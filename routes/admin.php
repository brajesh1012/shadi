<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GotraController;
use App\Http\Controllers\Admin\EducationController;
use App\Http\Controllers\Admin\OccupationController;
use App\Http\Controllers\Admin\StateController;
use App\Http\Controllers\Admin\CityController;
use App\Http\Controllers\Admin\BiodataController;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->group(function () {

    // Auto redirect
    Route::get('/', function () {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('admin.login');
    });

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AuthController::class, 'login'])->name('admin.login.submit');

    // Protected
    Route::middleware('admin.auth')->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('admin.dashboard');

        Route::get('/profile', [AuthController::class, 'profile'])->name('admin.profile');
        Route::post('/profile', [AuthController::class, 'updateProfile'])->name('admin.profile.update');

        Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');

        Route::resource('gotra', GotraController::class)->names('admin.gotra');
        Route::resource('education', EducationController::class)->names('admin.education');
		Route::resource('occupation', OccupationController::class)->names('admin.occupation');
		Route::resource('state', StateController::class)->names('admin.state');
		Route::resource('city', CityController::class)->names('admin.city');

		// PDF Generation
		Route::get('/biodata/pdf', [BiodataController::class, 'generatePdf'])->name('admin.biodata.pdf');
		
    });

});
