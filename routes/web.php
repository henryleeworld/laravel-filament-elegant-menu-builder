<?php

use App\Models\Category;
use App\Models\Page;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/categories/{category:slug}', function (Category $category) {
    return view('categories.show', compact('category'));
})->name('categories.show');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::get('/pages/{page:slug}', function (Page $page) {
    return view('pages.show', compact('page'));
})->name('pages.show');
