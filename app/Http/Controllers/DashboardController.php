<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\DashboardExport;

class DashboardController extends Controller
{
    public function index()
    {
        // Dados reais do banco
        $usuarios = \App\Models\User::count();
        $vagas = \App\Models\Vaga::count();
        $aplicacoes = \App\Models\Vaga::sum('aplicacoes');
        $contratantes = \App\Models\Contratante::count();
        $clientes = \App\Models\Cliente::count();
        $candidatos = \App\Models\Candidato::count();
        $postagens = \App\Models\Postagem::count();

        // Exemplo de dados para gráficos de produtos (mock)
        $produtos = [
            'A' => [523000, 153200, 192300, 153200],
            'B' => [808000, 195000, 221000, 195000],
            'C' => [1012000, 221000, 192300, 221000],
        ];

        // Exemplo de dados regionais (mock)
        $regioes = [
            'Norte' => 56,
            'Sul' => 56,
            'Centro-Oeste' => 313,
            'Sudeste' => 506,
            'Nordeste' => 78,
        ];

        // Total de acessos: quantidade de registros na tabela users (aproximação)
        $acessos = \App\Models\User::count();
        $dados = [
            'usuarios' => $usuarios,
            'vagas' => $vagas,
            'aplicacoes' => $aplicacoes,
            'contratantes' => $contratantes,
            'clientes' => $clientes,
            'candidatos' => $candidatos,
            'postagens' => $postagens,
            'produtos' => $produtos,
            'regioes' => $regioes,
            'acessos' => $acessos,
        ];
        return view('dashboard', compact('dados'));
    }

    public function export()
    {
        // Pegue os mesmos dados do dashboard
        $dados = [
            'usuarios' => \App\Models\User::count(),
            'usuarios_contratados' => 0, // Substitua por lógica real se necessário
            'clientes' => \App\Models\Cliente::count(),
            'candidatos' => \App\Models\Candidato::count(),
            'contratantes' => \App\Models\Contratante::count(),
            'vagas' => \App\Models\Vaga::count(),
            'taxa_sucesso_ia' => '0%', // Substitua por lógica real se necessário
        ];
        return Excel::download(new \App\Exports\DashboardExport($dados), 'dashboard.xlsx');
    }
}
