<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about-us', function () {
    return view('about');
})-> name('about');

Route::get('/catalog', function () {
    return view('catalog');
})-> name('catalog');

Route::get('/single-product', function () {
    return view('single-product');
})-> name('single-product');

Route::get('/contacts', function () {
    return view('contacts');
})-> name('contacts');

Route::get('/buyer', function () {
    return view('buyer');
})-> name('buyer');

Route::get('/catalog', function () {
    return view('catalog');
})-> name('catalog');

Route::get('/cart', function () {
    return view('cart');
})-> name('cart');

Route::get('/checkout', function () {
    return view('checkout');
})-> name('checkout');