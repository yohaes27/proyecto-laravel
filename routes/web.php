<?php

use App\Http\Controllers\Empresa;
use App\Models\servicios;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('Empresa.login.ingreso');
})->name('login');

Route::resource('/catalogo', Empresa::class);

Route::get('/admin', function () {
    return view('Empresa.admin.admin');
});

Route::post('/admin', [Empresa::class, 'store']);

Route::get('/crear-cuenta', function () {
    return view('empresa.login.crear_cuenta');
})->name('crear.cuenta');

// Para editar empresa
// Route::get('/Empresa/{id}/edit', [servicios::class, 'edit'])->name('Empresa.edit');

// Para eliminar catálogo
// Route::delete('/catalogo/{id}', [servicios::class, 'destroy'])->name('Empresa.destroy');
// } );


// Route::get('/');


// Route::get('/Empresa/{id}/edit', [Empresa::class, 'edit']);



// contenido bariable{} con esto se puede usar una sola ruta para dirigir a barias lugares lo que espesifica para donde se dirige es el nombre o lo que tenga la "function" y los "{}"

// Route::get('/posts/{post}/{category?}', function ($post , $category = null) {
//     if ($category){
//         return "sadd";
//     }
//     return view('welcome');
//     // return "hhols";
// });