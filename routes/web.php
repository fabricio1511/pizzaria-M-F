<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// HOME
Route::get('/home', function () {
    return view('home');
})->name('home');

// CARDAPIO
Route::get('/cardapio', function () {
    return view('cardapio');
})->name('cardapio');

// PEDIDO
Route::get('/pedido', function () {
    return view('pedido');
})->name('pedido');

// PAGAMENTO (GET - abrir tela)
Route::get('/pagamento', function () {
    return view('pagamento');
});

// PAGAMENTO (POST - receber dados)
Route::post('/pagamento', function (Request $request) {

    $dados = $request->all();

    return view('pagamento', compact('dados'));

})->name('pagamento');

// FINALIZADO
Route::get('/pedido-finalizado', function () {
    return view('pedido-finalizado');
})->name('pedido.finalizado');