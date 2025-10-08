<?php

namespace Database\Seeders;

use App\Models\Parceiro;
use App\Models\Premio;
use App\Models\Ponto;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Criar parceiros
        $parceiros = Parceiro::factory(10)->create();

        // Criar prêmios
        $premios = [
            [
                'nome' => 'Cafeteira Elétrica',
                'descricao' => 'Cafeteira elétrica premium com timer programável',
                'pontos_necessarios' => 5000,
                'categoria' => 'Eletrodomésticos'
            ],
            [
                'nome' => 'Jantar Romântico',
                'descricao' => 'Vale-jantar para duas pessoas em restaurante parceiro',
                'pontos_necessarios' => 3000,
                'categoria' => 'Experiências'
            ],
            [
                'nome' => 'Fim de Semana na Praia',
                'descricao' => 'Hospedagem de 2 noites em resort à beira-mar',
                'pontos_necessarios' => 15000,
                'categoria' => 'Viagens'
            ],
            [
                'nome' => 'Smartwatch',
                'descricao' => 'Relógio inteligente com monitor de atividades',
                'pontos_necessarios' => 8000,
                'categoria' => 'Tecnologia'
            ]
        ];

        foreach ($premios as $premio) {
            Premio::create($premio);
        }

        // Adicionar pontos para os parceiros
        foreach ($parceiros as $parceiro) {
            Ponto::create([
                'parceiro_id' => $parceiro->id,
                'quantidade' => rand(1000, 20000),
                'origem' => 'venda',
                'pedido_numero' => 'PED' . rand(1000, 9999),
                'observacao' => 'Pontos referentes à venda do mês'
            ]);
        }
    }
}