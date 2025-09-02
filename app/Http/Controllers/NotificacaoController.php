<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notificacao;
use App\Models\Amizade;
use Illuminate\Support\Facades\Auth;

class NotificacaoController extends Controller
{
    // Listar todas as notificações do usuário
    public function index()
    {
        $user = Auth::user();
        
        // Buscar notificações (incluindo solicitações de conexão)
        $notificacoes = Notificacao::where('user_id', $user->id)
            ->with('remetente')
            ->orderBy('created_at', 'desc')
            ->get();

        // Buscar solicitações de conexão pendentes
        $solicitacoesConexao = Amizade::where('amigo_id', $user->id)
            ->where('status', 'pendente')
            ->with('user')
            ->get();

        // Contar total de notificações não lidas
        $totalNaoLidas = $notificacoes->where('lida', false)->count() + $solicitacoesConexao->count();

        return view('notificacoes.index', compact('notificacoes', 'solicitacoesConexao', 'totalNaoLidas'));
    }

    // Marcar notificação como lida
    public function marcarComoLida($id)
    {
        $notificacao = Notificacao::where('id', $id)
            ->where('user_id', Auth::id())
            ->first();

        if ($notificacao) {
            $notificacao->marcarComoLida();
            return response()->json(['status' => 'ok']);
        }

        return response()->json(['status' => 'error'], 404);
    }

    // Marcar todas as notificações como lidas
    public function marcarTodasComoLidas()
    {
        Notificacao::where('user_id', Auth::id())
            ->where('lida', false)
            ->update([
                'lida' => true,
                'lida_em' => now()
            ]);

        return response()->json(['status' => 'ok']);
    }

    // Deletar notificação
    public function deletar($id)
    {
        $notificacao = Notificacao::where('id', $id)
            ->where('user_id', Auth::id())
            ->first();

        if ($notificacao) {
            $notificacao->delete();
            return response()->json(['status' => 'ok']);
        }

        return response()->json(['status' => 'error'], 404);
    }

    // Buscar contagem de notificações não lidas (para AJAX)
    public function contarNaoLidas()
    {
        $user = Auth::user();
        
        $notificacoesNaoLidas = Notificacao::where('user_id', $user->id)
            ->where('lida', false)
            ->count();

        $solicitacoesConexao = Amizade::where('amigo_id', $user->id)
            ->where('status', 'pendente')
            ->count();

        $total = $notificacoesNaoLidas + $solicitacoesConexao;

        return response()->json(['count' => $total]);
    }

    // Criar notificação
    public static function criar($userId, $remetenteId, $tipo, $titulo, $mensagem, $dados = null)
    {
        return Notificacao::create([
            'user_id' => $userId,
            'remetente_id' => $remetenteId,
            'tipo' => $tipo,
            'titulo' => $titulo,
            'mensagem' => $mensagem,
            'dados' => $dados
        ]);
    }
}
