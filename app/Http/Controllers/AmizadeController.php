<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Amizade;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AmizadeController extends Controller
{
    // Enviar solicitação de conexão
    public function solicitar($id)
    {
        $user = Auth::user();
        if ($user->id == $id) {
            return back()->with('error', 'Você não pode se conectar consigo mesmo.');
        }
        $jaSolicitado = Amizade::where('user_id', $user->id)
            ->where('amigo_id', $id)
            ->where('status', 'pendente')
            ->exists();
        if ($jaSolicitado) {
            return back()->with('error', 'Solicitação já enviada.');
        }
        Amizade::create([
            'user_id' => $user->id,
            'amigo_id' => $id,
            'status' => 'pendente',
        ]);
        return back()->with('success', 'Solicitação de conexão enviada!');
    }

    // Aceitar solicitação de conexão
    public function aceitar($id)
    {
        $amizade = Amizade::where('user_id', $id)
            ->where('amigo_id', Auth::id())
            ->where('status', 'pendente')
            ->first();
        if ($amizade) {
            $amizade->status = 'aceito';
            $amizade->save();
            return back()->with('success', 'Conexão aceita!');
        }
        return back()->with('error', 'Solicitação não encontrada.');
    }

    // Recusar solicitação de conexão
    public function recusar($id)
    {
        $amizade = Amizade::where('user_id', $id)
            ->where('amigo_id', Auth::id())
            ->where('status', 'pendente')
            ->first();
        if ($amizade) {
            $amizade->delete();
            return back()->with('success', 'Solicitação recusada!');
        }
        return back()->with('error', 'Solicitação não encontrada.');
    }

    // Listar solicitações recebidas
    public function solicitacoes()
    {
        $solicitacoes = Amizade::where('amigo_id', Auth::id())
            ->where('status', 'pendente')
            ->with('user')
            ->get();
        return view('amizades.solicitacoes', compact('solicitacoes'));
    }

    // Desfazer conexão
    public function desfazer($id)
    {
        $userId = Auth::id();
        $amizade = Amizade::where(function($q) use ($userId, $id) {
            $q->where('user_id', $userId)->where('amigo_id', $id);
        })->orWhere(function($q) use ($userId, $id) {
            $q->where('user_id', $id)->where('amigo_id', $userId);
        })->where('status', 'aceito')->first();
        if ($amizade) {
            $amizade->delete();
            return back()->with('success', 'Conexão desfeita.');
        }
        return back()->with('error', 'Conexão não encontrada.');
    }

    // Listar todas as conexões do usuário autenticado
    public function todas()
    {
        $user = Auth::user();
        // Considerando que existe o método allAmigos() no model User
        $conexoes = $user->allAmigos();
        return view('amizades.todas', compact('conexoes'));
    }

    // Listar todas as conexões de um usuário específico
    public function conexoesDoUsuario($id)
    {
        $usuario = User::findOrFail($id);
        $conexoes = $usuario->allAmigos();
        return view('amizades.usuario', compact('conexoes', 'usuario'));
    }
}
