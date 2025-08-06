<?php

use App\Http\Controllers\empresa;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('usuarios/catalogo.php');
    // return "hhols";
});

// Route::get('/' , [empresa::class , 'in'] )

//contenido bariable{} con esto se puede usar una sola ruta para dirigir a barias lugares lo que espesifica para donde se dirige es el nombre o lo que tenga la "function" y los "{}"
// Route::get('/posts/{post}/{category?}', function ($post , $category = null) {
//     if ($category){
//         return "sadd";
//     }
//     return view('welcome');
//     // return "hhols";
// });