<?php

use App\Http\Controllers\CityController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\StateController;
use Illuminate\Support\Facades\Route;

// Route::get('/{page?}', function ($page = null) {
//     $page = $page ?? 'index.html';

//     $path = public_path("html/{$page}");

//     if (File::exists($path)) {
//         return response()->file($path);
//     }

//     abort(404);
// });

// Route::get('/{page}', function ($page) {return view($page);});

Route::get('/', function () {
    return view('welcome');
});
Route::resource('city', CityController::class)->names('city');
Route::get('city-list', [CityController::class, 'cityList'])->name('city.list');
Route::resource('state', StateController::class)->names('state');
Route::get('state-list', [StateController::class, 'stateList'])->name('state.list');
Route::resource('country', CountryController::class)->names('country');
Route::get('country-list', [CountryController::class, 'countryList'])->name('country.list');

Route::get('/getCountry/{id}', [CountryController::class, 'getCountry']);
Route::get('/getState/{id}', [StateController::class, 'getState']);
Route::get('/getCity/{id}', [CityController::class, 'getCity']);
