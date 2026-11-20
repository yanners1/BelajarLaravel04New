<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SapaController;
use App\Http\Controllers\ProductController;

Route::get('/sapa', [SapaController::class, 'index']);
Route::get('/', function () {
    return view('pages.beranda');
});



Route::get('/about', function () {
    return view('pages.about', [
        'nama'=> 'ryan',
        'kelas'=> '04',
        'nim' => '0123456789',
    ]);
});


//Route::get('/latihan', function () {
//    $matakuliah = ['Pemrograman Web', 'Basis Data', 'UI/UX'];
//    return view('pages.latihan', ['matakuliah' => $matakuliah]);
//});

Route::get('/latihan', function () {
    $matakuliah = ['Pemrograman Web',
    'Basis Data', 
    'UI/UX'];
    return view('pages.latihan', ['matakuliah' => $matakuliah]);
});

Route::view('/contact', 'pages.contact');
//Route::view('/product', 'pages.product'); 
Route::get('/product', [ProductController::class, 'index']);
Route::get('/product/addProduct', [ProductController::class, 'addProduct']);
Route::post('/product', [ProductController::class, 'store']);