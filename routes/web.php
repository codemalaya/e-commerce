<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.public.index');
});

Route::get('/products', function () {
    return view('pages.public.product.index');
});

Route::get('/product/detail', function () {
    return view('pages.public.product.detail');
});
