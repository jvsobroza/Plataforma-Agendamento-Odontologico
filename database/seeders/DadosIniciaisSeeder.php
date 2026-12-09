<?php

namespace Database\Seeders;

use App\Models\Filial;
use App\Models\Servico;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DadosIniciaisSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $servicosIniciais = [
            1 => 'Carie Dentária',
            3 => 'Consulta Básica',
            5 => 'Consulta Odontológica',
            6 => 'Avaliação Odontológica',
            7 => 'Limpeza Dentária',
            8 => 'Raspagem de Tártaro',
            9 => 'Aplicação de Flúor',
            10 => 'Clareamento Dental',
            11 => 'Restauração Dentária',
            12 => 'Tratamento de Canal',
            13 => 'Tratamento de Gengivite',
            14 => 'Tratamento Periodontal',
            15 => 'Extração de Siso',
            16 => 'Implante Dentário',
            17 => 'Prótese Dentária',
            18 => 'Coroa Dentária',
            19 => 'Faceta de Porcelana',
            20 => 'Lente de Contato Dental',
            21 => 'Aplicação de Selante',
            22 => 'Aparelho Ortodôntico',
            23 => 'Manutenção Ortodôntica',
            24 => 'Remoção de Aparelho Ortodôntico',
            25 => 'Tratamento de Bruxismo',
            26 => 'Radiografia Periapical',
            27 => 'Radiografia Panorâmica',
            28 => 'Cirurgia Periodontal',
            29 => 'Atendimento Odontológico de Urgência',
        ];

        $servicos = [];
        foreach ($servicosIniciais as $idOriginal => $nome) {
            $servicos[$idOriginal] = Servico::updateOrCreate(
                ['nome' => $nome],
                ['ativo' => true],
            );
        }

        $filiaisIniciais = [
            [
                'cidade' => 'Jaguari',
                'endereco' => 'Rua José Bonifácio, 120',
                'datas_agenda' => '1;4;5',
                'servicos' => [1, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 29],
            ],
            [
                'cidade' => 'São Francisco de Assis',
                'endereco' => 'Rua Sete de Setembro, 890',
                'datas_agenda' => '2;3',
                'servicos' => [1, 5, 6, 7, 9, 10, 11, 17, 18, 19, 20, 21, 22, 23, 24],
            ],
            [
                'cidade' => 'Santiago',
                'endereco' => 'Rua Pedro Alvarés, 320',
                'datas_agenda' => '3',
                'servicos' => [1, 5, 6, 7, 8, 11, 12, 13, 14, 15, 16, 17, 25, 26, 27, 28, 29],
            ],
        ];

        foreach ($filiaisIniciais as $dados) {
            $idsServicos = array_map(
                fn (int $idOriginal) => $servicos[$idOriginal]->id,
                $dados['servicos'],
            );

            $filial = Filial::updateOrCreate(
                [
                    'cidade' => $dados['cidade'],
                    'endereco' => $dados['endereco'],
                ],
                [
                    'datas_agenda' => $dados['datas_agenda'],
                    'servicos' => implode(';', $idsServicos),
                    'ativo' => true,
                ],
            );

            $filial->servicosFilial()->sync($idsServicos);
        }

    }
}
