<?php

use App\Services\Scraper\ExampleScraperService;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('master');
});

// Serve the SPA for frontend routes (Vue Router history mode)
Route::get('/{any}', function () {
    return view('master');
})->where('any', '.*');
