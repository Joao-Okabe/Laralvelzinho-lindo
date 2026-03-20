<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', function(){
    return '<h1>Hello World<h1>';
});

Route::get('/test/soma/{n1}/{n2}', function($n1, $n2){
    $resultado = $n1 + $n2;
    return '<h1>Valor: <h1>'.$resultado;
});


Route::get('/test/subtra/{n1}/{n2}', function($n1, $n2){
    $resultado = $n1 - $n2;
    return '<h1>Valor: <h1>'.$resultado;
});