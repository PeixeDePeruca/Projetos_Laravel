<?php

use App\Http\Controllers\MensagemController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});




//ROTA COM RETORNO DIRETO

Route::get('/ola',
[MensagemController::class, 'mostrarMensagem']
);

Route::get('/ola',
[MensagemController::class, 'enviarMensagem']
);

Route::get('/ola/{nome}', 
[MensagemController::class, 'saudacoes']
);

Route::get('/usuario/{nome}/{idade}', [UsuarioController::class,
'exibir']);