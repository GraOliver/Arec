<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AppControllers\GlobalController;
use App\Http\Controllers\FormationControllers\GlobalController as FormationController;
use App\Http\Controllers\BibliothequeControllers\GlobalController as BibliothequeController;
use App\Http\Controllers\UserControllers\ProfileController as ProfileController;
use App\Http\Controllers\UniversiteControllers\GlabalController as UniversiteController;
use App\Http\Controllers\EventControllers\GlabalController as EventController;
use App\Http\Controllers\LeconController;
use App\Http\Controllers\ParagrapheController;
use Illuminate\Auth\Events\Verified;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


Route::get('/', function () {
    return view('welcome');
})->name('welcome');
// Route::middleware(['auth', 'verified'])->group(function () { 
//     Route::view('home', 'home')->name('home'); 
// });

Auth::routes();


Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/admin',[AdminController::class,'home'])->name('admin.home');
Route::get('/apropos',[GlobalController::class,'about'])->name('about');
Route::get('/contact',[GlobalController::class,'contact'])->name('contact');
Route::resource('formations',FormationController::class);
Route::resource('lecons',LeconController::class);
Route::resource('{lecon}/paragraphe',ParagrapheController::class);
Route::get('/formations/{form}/inscription', [FormationController::class,'inscription'])->name('form-inscription');
Route::resource('bibliotheque',BibliothequeController::class);
Route::resource('profiles',ProfileController::class);
Route::resource('universite',UniversiteController::class);
Route::get('/institution/{institution}/inscription', [UniversiteController::class,'inscription'])->name('univ-inscription');
Route::resource('event',EventController::class);
