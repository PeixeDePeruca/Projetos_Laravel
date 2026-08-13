<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MensagemController extends Controller

{

    public function mostrarMensagem(){
        return 'olá, piazão, só que do controller!';

    }

public function enviarMensagem(){
    $mensagem = "Olá, tudo de buenas? Essa é uma mensagem";


    return view('mensagens.index' ,['texto' => $mensagem]);


}


public function saudacoes($nome){
    return view(
        'mensagens.pessoa',
        ['nome' => $nome]
    );
}























}




