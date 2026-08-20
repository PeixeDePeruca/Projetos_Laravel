<?php

namespace Database\Seeders;

use App\Models\Produto;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProdutoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Produto::create([

        'nome' => 'Notebook', 
        'preco' => 6000.50,
        'quantidade' => 12,
        ]);



         Produto::create([

        'nome' => 'Sabão Crá-Crá', 
        'preco' => 666.69,
        'quantidade' => 13,
        ]);


        Produto::create([
        
        'nome' => 'Lajota',
        'preco' => 63.00,
        'quantidade' => 40,
        ]);



    }
}
