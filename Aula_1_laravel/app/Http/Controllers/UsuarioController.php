<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UsuarioController extends Controller {
    public function exibir(string $nome, int $idade){
        return view(
            'usuarios.index',
             [
                'nome' => $nome, 
                'idade' => $idade
                ]);
    }
}
