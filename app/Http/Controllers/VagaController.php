<?php

namespace App\Http\Controllers;

use App\Models\Vaga;
use App\Models\User;
use App\Models\Candidato;
use App\Models\Candidatura;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VagaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        
        // Verificar se o usuário é contratante
        if (!$user->cliente || !$user->cliente->contratante) {
            return redirect()->route('home')->with('error', 'Apenas contratantes podem acessar esta área.');
        }

        $vagas = Vaga::with(['user.cliente.profile'])
            ->where('contratante_id', $user->cliente->contratante->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('vagas.index', compact('vagas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = Auth::user();
        
        // Verificar se o usuário é contratante
        if (!$user->cliente || !$user->cliente->contratante) {
            return redirect()->route('home')->with('error', 'Apenas contratantes podem criar vagas.');
        }

        return view('vagas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        
        // Verificar se o usuário é contratante
        if (!$user->cliente || !$user->cliente->contratante) {
            return redirect()->route('home')->with('error', 'Apenas contratantes podem criar vagas.');
        }

        $request->validate([
            'titulo' => 'required|string|max:255',
            'descricao' => 'required|string|max:2000',
            'localizacao' => 'required|string|max:255',
            'nivel' => 'required|in:Júnior,Pleno,Sênior,Especialista',
            'tipo_contrato' => 'required|in:CLT,PJ,Estágio,Freelancer,Temporário',
            'regime_trabalho' => 'required|in:Presencial,Remoto,Híbrido',
            'salario_min' => 'nullable|numeric|min:0',
            'salario_max' => 'nullable|numeric|min:0|gte:salario_min',
            'beneficios' => 'nullable|string|max:1000',
            'requisitos' => 'nullable|string|max:1000',
            'data_limite' => 'nullable|date|after:today',
            'skills' => 'nullable|string',
        ]);

        // Processar skills
        $skills = [];
        if ($request->skills) {
            $skills = array_map('trim', explode(',', $request->skills));
            $skills = array_filter($skills); // Remove valores vazios
        }

        Vaga::create([
            'titulo' => $request->titulo,
            'descricao' => $request->descricao,
            'empresa' => $user->cliente->contratante->company,
            'localizacao' => $request->localizacao,
            'nivel' => $request->nivel,
            'tipo_contrato' => $request->tipo_contrato,
            'regime_trabalho' => $request->regime_trabalho,
            'salario_min' => $request->salario_min,
            'salario_max' => $request->salario_max,
            'beneficios' => $request->beneficios,
            'requisitos' => $request->requisitos,
            'data_limite' => $request->data_limite,
            'skills' => $skills,
            'user_id' => $user->id,
            'contratante_id' => $user->cliente->contratante->id,
        ]);

        return redirect()->route('vagas.index')->with('success', 'Vaga criada com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Vaga $vaga)
    {
        $vaga->load(['user.cliente.profile', 'contratante']);
        
        // Incrementar visualizações
        $vaga->increment('visualizacoes');

        return view('vagas.show', compact('vaga'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Vaga $vaga)
    {
        $user = Auth::user();
        
        // Verificar se o usuário é contratante e dono da vaga
        if (!$user->cliente || !$user->cliente->contratante || $vaga->contratante_id !== $user->cliente->contratante->id) {
            return redirect()->route('vagas.index')->with('error', 'Você não tem permissão para editar esta vaga.');
        }

        return view('vagas.edit', compact('vaga'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Vaga $vaga)
    {
        $user = Auth::user();
        
        // Verificar se o usuário é contratante e dono da vaga
        if (!$user->cliente || !$user->cliente->contratante || $vaga->contratante_id !== $user->cliente->contratante->id) {
            return redirect()->route('vagas.index')->with('error', 'Você não tem permissão para editar esta vaga.');
        }

        $request->validate([
            'titulo' => 'required|string|max:255',
            'descricao' => 'required|string|max:2000',
            'localizacao' => 'required|string|max:255',
            'nivel' => 'required|in:Júnior,Pleno,Sênior,Especialista',
            'tipo_contrato' => 'required|in:CLT,PJ,Estágio,Freelancer,Temporário',
            'regime_trabalho' => 'required|in:Presencial,Remoto,Híbrido',
            'salario_min' => 'nullable|numeric|min:0',
            'salario_max' => 'nullable|numeric|min:0|gte:salario_min',
            'beneficios' => 'nullable|string|max:1000',
            'requisitos' => 'nullable|string|max:1000',
            'data_limite' => 'nullable|date|after:today',
            'skills' => 'nullable|string',
        ]);

        // Processar skills
        $skills = [];
        if ($request->skills) {
            $skills = array_map('trim', explode(',', $request->skills));
            $skills = array_filter($skills); // Remove valores vazios
        }

        $vaga->update([
            'titulo' => $request->titulo,
            'descricao' => $request->descricao,
            'localizacao' => $request->localizacao,
            'nivel' => $request->nivel,
            'tipo_contrato' => $request->tipo_contrato,
            'regime_trabalho' => $request->regime_trabalho,
            'salario_min' => $request->salario_min,
            'salario_max' => $request->salario_max,
            'beneficios' => $request->beneficios,
            'requisitos' => $request->requisitos,
            'data_limite' => $request->data_limite,
            'skills' => $skills,
        ]);

        return redirect()->route('vagas.show', $vaga)->with('success', 'Vaga atualizada com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Vaga $vaga)
    {
        $user = Auth::user();
        
        // Verificar se o usuário é contratante e dono da vaga
        if (!$user->cliente || !$user->cliente->contratante || $vaga->contratante_id !== $user->cliente->contratante->id) {
            return redirect()->route('vagas.index')->with('error', 'Você não tem permissão para excluir esta vaga.');
        }

        $vaga->delete();

        return redirect()->route('vagas.index')->with('success', 'Vaga excluída com sucesso!');
    }

    /**
     * Listar todas as vagas ativas para candidatos
     */
    public function publicIndex()
    {
        $vagas = Vaga::with(['user.cliente.profile', 'contratante'])
            ->ativas()
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('vagas.public', compact('vagas'));
    }

    /**
     * Alterar status da vaga
     */
    public function toggleStatus(Vaga $vaga)
    {
        $user = Auth::user();
        
        // Verificar se o usuário é contratante e dono da vaga
        if (!$user->cliente || !$user->cliente->contratante || $vaga->contratante_id !== $user->cliente->contratante->id) {
            return redirect()->route('vagas.index')->with('error', 'Você não tem permissão para alterar esta vaga.');
        }

        $novoStatus = $vaga->status === 'ativa' ? 'pausada' : 'ativa';
        $vaga->update(['status' => $novoStatus]);

        $mensagem = $novoStatus === 'ativa' ? 'Vaga ativada com sucesso!' : 'Vaga pausada com sucesso!';
        
        return redirect()->back()->with('success', $mensagem);
    }

    /**
     * Candidatar-se a uma vaga
     */
}
