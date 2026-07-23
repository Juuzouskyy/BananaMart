<?php

use Illuminate\Support\Facades\Route;
use App\Models\Product;
use App\Models\Category;
use App\Models\Supplier;

Route::get('/products', function () {
    return Product::all();
});

Route::get('/categories', function () {
    return Category::all();
});

Route::get('/suppliers', function () {
    return Supplier::all();
});
