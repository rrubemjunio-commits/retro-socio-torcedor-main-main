<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Produto;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $categoriasExtras = [
            ['Camisas e uniforme', 'shirt'],
            ['Acessórios', 'bag'],
            ['Memorabilia', 'collection'],
            ['Experiências', 'ticket-perforated'],
            ['Hospitalidade', 'star'],
            ['Descontos parceiros', 'percent'],
            ['Conteúdo exclusivo', 'camera-reels'],
            ['Eventos da torcida', 'people'],
        ];

        foreach ($categoriasExtras as [$nome, $icone]) {
            Categoria::firstOrCreate(
                ['nome' => $nome],
                ['icone' => $icone]
            );
        }

        $catalogo = [
            'Bebidas' => [
                ['Água mineral', 'Água gelada para acompanhar a partida.', 5.00, true],
                ['Refrigerante', 'Lata gelada para curtir cada lance.', 8.00, false],
                ['Suco natural', 'Suco preparado na hora.', 10.00, false],
            ],
            'Acompanhamentos' => [
                ['Batata frita', 'Porção crocante para dividir com a torcida.', 16.00, true],
                ['Mandioca frita', 'Porção dourada e temperada.', 18.00, false],
            ],
        ];
        $icones = [
            'Bebidas' => 'cup-straw',
            'Acompanhamentos' => 'basket2',
        ];

        foreach ($catalogo as $nomeCategoria => $itens) {
            $categoria = Categoria::firstOrCreate(
                ['nome' => $nomeCategoria],
                ['icone' => $icones[$nomeCategoria]]
            );

            foreach ($itens as [$nome, $descricao, $valor, $destaque]) {
                Produto::firstOrCreate(
                    ['categoria_id' => $categoria->id, 'nome' => $nome],
                    [
                        'descricao' => $descricao,
                        'valor' => $valor,
                        'imagem' => null,
                        'destaque' => $destaque,
                        'disponivel' => true,
                    ]
                );
            }
        }
    }
}
