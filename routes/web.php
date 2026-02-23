<?php

use Illuminate\Support\Facades\Route;

/* |-------------------------------------------------------------------------- | NEXA STUDIO ROUTES |-------------------------------------------------------------------------- */

Route::get('/', function () {
    return view('home'); })->name('home');
Route::get('/quienes-somos', function () {
    return view('about'); })->name('about');
Route::get('/servicios', function () {
    return view('services'); })->name('services');
Route::get('/portafolio', function () {
    return view('portfolio'); })->name('portfolio');
Route::get('/proceso', function () {
    return view('process'); })->name('process');
Route::get('/contacto', function () {
    return view('contact'); })->name('contact');
