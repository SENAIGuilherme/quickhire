<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;

class DashboardExport implements FromArray
{
    protected $dados;

    public function __construct($dados)
    {
        $this->dados = $dados;
    }

    public function array(): array
    {
        return [
            ['Indicador', 'Valor'],
            ['Usuários', $this->dados['usuarios'] ?? 0],
            ['Usuários Contratados', $this->dados['usuarios_contratados'] ?? 0],
            ['Clientes', $this->dados['clientes'] ?? 0],
            ['Candidatos', $this->dados['candidatos'] ?? 0],
            ['Contratantes', $this->dados['contratantes'] ?? 0],
            ['Vagas', $this->dados['vagas'] ?? 0],
            ['Sucesso IA Match', $this->dados['taxa_sucesso_ia'] ?? '0%'],
        ];
    }
}
