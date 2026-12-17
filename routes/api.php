<?php

use App\Http\Resources\TrackResource;
use App\Models\Track;
use Illuminate\Support\Facades\Route;

Route::get('/tracks', fn () => TrackResource::collection(Track::latest()->get()))->middleware('throttle:60,1');
