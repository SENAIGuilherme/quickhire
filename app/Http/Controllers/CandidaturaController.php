<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Candidatura;
use App\Models\Vaga;
use App\Http\Controllers\NotificacaoController;

class CandidaturaController extends Controller
{
    public function store(Request $request, $vagaId)
    {
        $user = Auth::user();
        if (!$user || !$user->cliente || !$user->cliente->candidato) {
            return redirect()->back()->with('error', 'Apenas candidatos podem se aplicar a vagas.');
        }
        $candidato = $user->cliente->candidato;
        $vaga = Vaga::findOrFail($vagaId);

        // Evita duplicidade
        $existe = Candidatura::where('candidato_id', $candidato->id)
            ->where('vaga_id', $vaga->id)
            ->exists();
        if ($existe) {
            return redirect()->back()->with('error', 'Você já se candidatou para esta vaga.');
        }

        Candidatura::create([
            'candidato_id' => $candidato->id,
            'vaga_id' => $vaga->id,
        ]);

        // Criar notificação para o contratante que postou a vaga
        if ($vaga->user_id !== $user->id) {
            NotificacaoController::criar(
                $vaga->user_id, // contratante que recebe
                $user->id, // candidato que aplicou
                'candidatura',
                'Nova candidatura!',
                $user->name . ' se candidatou para a vaga: "' . $vaga->titulo . '"',
                ['vaga_id' => $vaga->id, 'candidato_id' => $candidato->id]
            );
        }

        return redirect()->back()->with('success', 'Candidatura realizada com sucesso!');
    }

    public function destroy($vagaId)
    {
        $user = auth()->user();
        if (!$user || !$user->cliente || !$user->cliente->candidato) {
            return redirect()->back()->with('error', 'Apenas candidatos podem cancelar candidatura.');
        }
        $candidato = $user->cliente->candidato;
        $candidatura = \App\Models\Candidatura::where('candidato_id', $candidato->id)
            ->where('vaga_id', $vagaId)
            ->first();
        if ($candidatura) {
            $candidatura->delete();
            return redirect()->back()->with('success', 'Candidatura cancelada com sucesso!');
        }
        return redirect()->back()->with('error', 'Candidatura não encontrada.');
    }
}
