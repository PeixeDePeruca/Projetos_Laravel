<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use Illuminate\Http\Request;

class ProdutoController extends Controller
{
    
    public function index(){
        $produtos = Produto::all();
        return view('produtos.index', compact('produtos'));
         /*['produtos' => $produtos]);  --pode ser assim também, mas o compact parecer ser MUITO MELHOR*/
    }
}
