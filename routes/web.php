<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\Front\SearchController;
use App\Http\Controllers\Front\ProfileController;


Route::get('/lang/{lang}',function($lang){

session()->put('lang',$lang);

return back();

})->name('lang.switch');

Route::get('/',[HomeController::class,'index'])
->name('home');



Route::get('/search',
[SearchController::class,'index'])
->name('search');

Route::get('/profile/{id}',
[ProfileController::class,'show'])
->name('profile.view');

Route::get('/admin/biodata/pdf', [App\Http\Controllers\Admin\BiodataController::class, 'generatePdf'])
     ->name('admin.biodata.pdf');
