<?php
Route::get('/', function () {
    return view('dashboard', [
        "title" => "Dashboard"
    ]);
});

Route::get('/kategori', function () {
    return view('dashboard', [
        "title" => "Kategori"
    ]);
})->name('kategori.index');