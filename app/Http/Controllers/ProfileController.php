<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\Candidato;

class ProfileController extends Controller
{
    // Desmarca o candidato como contratado
    public function desmarcarComoContratado($userId)
    {
        $user = \App\Models\User::with('cliente.candidato')->findOrFail($userId);
        $cliente = $user->cliente;
        if (!$cliente || !$cliente->candidato) {
            return redirect()->back()->withErrors('Apenas candidatos podem ser alterados.');
        }
        $candidato = $cliente->candidato;
        $candidato->is_contratado = false;
        $candidato->save();
        return redirect()->back()->with('success', 'Status de contratação removido!');
    }
    // Marca o candidato como contratado
    public function marcarComoContratado($userId)
    {
        $user = \App\Models\User::with('cliente.candidato')->findOrFail($userId);
        $cliente = $user->cliente;
        if (!$cliente || !$cliente->candidato) {
            return redirect()->back()->withErrors('Apenas candidatos podem ser marcados como contratados.');
        }
        $candidato = $cliente->candidato;
        $candidato->is_contratado = true;
        $candidato->save();
        return redirect()->back()->with('success', 'Candidato marcado como contratado!');
    }
    // Exibe o perfil público de qualquer usuário
    public function publicProfile($userId)
    {
        $user = User::with(['cliente.profile', 'cliente.candidato', 'cliente.contratante'])->findOrFail($userId);
        $cliente = $user->cliente;
        $profile = $cliente ? $cliente->profile : null;
        $postagens = \App\Models\Postagem::with('user.cliente.profile')
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
        $minhasVagas = collect();
        if ($cliente && $cliente->contratante) {
            $minhasVagas = \App\Models\Vaga::with(['user', 'user.cliente', 'user.cliente.contratante'])
                ->where('contratante_id', $cliente->contratante->id)
                ->orderBy('created_at', 'desc')
                ->get();
        }
        $skills = null;
        if ($cliente && $cliente->candidato) {
            $skills = $cliente->candidato->skills ?? [];
        }

        // Status da conexão
        $amizadeStatus = null;
        if (auth()->check() && auth()->id() !== $user->id) {
            $amizade = \App\Models\Amizade::where(function($q) use ($user) {
                $q->where('user_id', auth()->id())->where('amigo_id', $user->id);
            })->orWhere(function($q) use ($user) {
                $q->where('user_id', $user->id)->where('amigo_id', auth()->id());
            })->first();
            if ($amizade) {
                $amizadeStatus = $amizade->status;
                // Se a solicitação foi enviada pelo perfil visitado, permitir aceitar
                if ($amizade->status === 'pendente' && $amizade->user_id == $user->id && $amizade->amigo_id == auth()->id()) {
                    $amizadeStatus = 'precisa_aceitar';
                }
            }
        }
        return view('auth.profile-public', compact('user', 'cliente', 'profile', 'postagens', 'minhasVagas', 'skills', 'amizadeStatus'));
    }

    // Exibe o perfil do usuário autenticado (com skills)
    public function myProfile()
    {
        $userId = Auth::id();
        $user = User::with(['cliente.profile', 'cliente.candidato', 'cliente.contratante'])->find($userId);
        $cliente = $user ? $user->cliente : null;
        $profile = $cliente ? $cliente->profile : null;
        $postagens = \App\Models\Postagem::with('user.cliente.profile')
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
        $minhasVagas = collect();
        if ($cliente && $cliente->contratante) {
            $minhasVagas = \App\Models\Vaga::with(['user', 'user.cliente', 'user.cliente.contratante'])
                ->where('contratante_id', $cliente->contratante->id)
                ->orderBy('created_at', 'desc')
                ->get();
        }
        $vagasCandidatadas = collect();
        if ($cliente && $cliente->candidato) {
            $vagasCandidatadas = \App\Models\Vaga::whereHas('candidaturas', function($q) use ($cliente) {
                $q->where('candidato_id', $cliente->candidato->id);
            })->with(['user', 'user.cliente', 'user.cliente.contratante'])->get();
        }
        $skills = null;
        if ($cliente && $cliente->candidato) {
            $skills = $cliente->candidato->skills ?? [];
        }
        return view('auth.profile', compact('user', 'cliente', 'profile', 'postagens', 'minhasVagas', 'vagasCandidatadas', 'skills'));
    }

    // Atualiza as skills do candidato autenticado
    public function updateSkills(Request $request)
    {
        $user = Auth::user();
        $cliente = $user ? $user->cliente : null;
        if (!$cliente || !$cliente->candidato) {
            return redirect()->back()->withErrors('Apenas candidatos podem atualizar competências.');
        }
        $skills = $request->input('skills', []);
        if (!is_array($skills)) {
            $skills = array_filter(array_map('trim', explode(',', $skills)));
        }
        // Adiciona nova competência se enviada
        $newSkill = trim($request->input('new_skill', ''));
        if ($newSkill !== '') {
            if (!in_array($newSkill, $skills)) {
                $skills[] = $newSkill;
            }
        }
        $candidato = $cliente->candidato;
        $candidato->skills = $skills;
        $candidato->save();
        return redirect()->back()->with('success', 'Competências atualizadas com sucesso!');
    }
}
