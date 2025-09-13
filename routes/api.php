<?php

use App\Http\Controllers\SearchController;
use Illuminate\Support\Facades\Route;

Route::post('/search/vector', [SearchController::class, 'vector'])->name('api.search.vector');