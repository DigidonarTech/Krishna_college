<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.home')->name('home');

Route::view('/privacy-policy', 'pages.privacy-policy')->name('privacy.policy');

Route::view('/terms-and-conditions', 'pages.terms-and-conditions')->name('terms.conditions');

Route::view('/contact-us', 'pages.contact-us')->name('contact.us');


// this is final comment