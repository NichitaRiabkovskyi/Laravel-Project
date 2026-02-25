<?php

use Illuminate\Support\Facades\Route;

// 1. Rutele GET modificate să folosească View-uri [cite: 19, 36, 37]
Route::get('/', function () {
    // Sarcina 13: Link către contact folosind ruta numită [cite: 39, 40]
    return '<h1>Pagina Principala</h1><a href="'.route('contact.page').'">Mergi la Contact</a>';
});

Route::get('/about', function () {
    return view('about'); // [cite: 33, 37]
});

// Sarcina 12: Atribuirea unui nume rutei /contact [cite: 38]
Route::get('/contact', function () {
    return view('contact'); // [cite: 34, 37]
})->name('contact.page');

// 2. Ruta de tip POST pentru /login [cite: 25, 27]
Route::post('/login', function () {
    return "Autentificare...";
});

// 3. Rute cu parametri [cite: 28, 30]
Route::get('/user/{id}', function ($id) {
    return "Profil utilizator cu ID = " . $id; // [cite: 29]
});

Route::get('/article/{category}/{id}', function ($category, $id) {
    return "Articol din categoria: $category cu ID = $id"; // [cite: 31]
});

// 4. Sarcina 14 & 16: Grup de rute pentru zona de administrare protejată [cite: 41, 46, 47]
Route::prefix('admin')->middleware('auth')->group(function () {
    
    Route::get('/', function () {
        return "Zona Admin - Dashboard"; // [cite: 42, 45]
    });

    Route::get('/users', function () {
        return "Zona Admin - Gestiune Utilizatori"; // [cite: 43, 45]
    });

    Route::get('/settings', function () {
        return "Zona Admin - Setari"; // [cite: 44, 45]
    });
});