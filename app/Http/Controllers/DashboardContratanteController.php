<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Vaga;

class DashboardContratanteController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $contratante = $user && $user->cliente ? $user->cliente->contratante : null;
        if (!$contratante) {
            abort(403, 'Acesso restrito a contratantes.');
        }

        // Vagas do contratante
        $vagas = \App\Models\Vaga::where('contratante_id', $contratante->id)->get();

        // Vagas por status
        $vagas_abertas = $vagas->where('status', 'ativa');
        $vagas_em_analise = $vagas->where('status', 'pausada');
        $vagas_fechadas = $vagas->where('status', 'encerrada');

        // Candidatos em processo (todas candidaturas das vagas do contratante)
        $candidatos_em_processo = \App\Models\Candidatura::whereIn('vaga_id', $vagas->pluck('id'))->count();

        // Candidatos por vaga
        $vagas_labels = $vagas->pluck('titulo')->toArray();
        $candidatos_por_vaga = $vagas->map(function($vaga) { return $vaga->candidaturas()->count(); })->toArray();

        // Etapas do processo seletivo: coluna 'etapa' não existe, exibir N/A
        $etapas_labels = ['Triagem', 'Entrevista', 'Aprovação'];
        $etapas_qtd = array_fill(0, count($etapas_labels), 'N/A');

        // Tempo médio para preencher vaga (exemplo fictício, ajuste conforme sua lógica)
        $tempo_medio_preencher = $vagas->avg(function($vaga) {
            // Supondo que existe data_fechamento e data_abertura
            if ($vaga->data_abertura && $vaga->data_fechamento) {
                return \Carbon\Carbon::parse($vaga->data_fechamento)->diffInDays(\Carbon\Carbon::parse($vaga->data_abertura));
            }
            return null;
        });
        $tempo_medio_preencher = $tempo_medio_preencher ? round($tempo_medio_preencher) . ' dias' : 'N/A';

        $dados = [
            'colaboradores_ativos' => 0, // Implemente se houver relação
            'vagas_abertas' => $vagas_abertas->count(),
            'candidatos_em_processo' => $candidatos_em_processo,
            'tempo_medio_preencher' => $tempo_medio_preencher,
            'vagas_em_analise' => $vagas_em_analise->count(),
            'vagas_fechadas' => $vagas_fechadas->count(),
            'vagas_labels' => $vagas_labels,
            'candidatos_por_vaga' => $candidatos_por_vaga,
            'etapas_labels' => $etapas_labels,
            'etapas_qtd' => $etapas_qtd,
        ];
        return view('dashboard_contratante', [
            'dados' => $dados
        ]);
    }
}
