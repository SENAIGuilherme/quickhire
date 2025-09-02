<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Postagem;
use App\Models\Comentario;
use App\Models\Like;
use App\Http\Controllers\NotificacaoController;

class ComentarioController extends Controller
{
    public function store(Request $request, $postagemId)
    {
        $request->validate([
            'comentario' => 'required|string|max:1000',
        ]);
        
        $user = Auth::user();
        $postagem = Postagem::find($postagemId);
        
        $comentario = Comentario::create([
            'postagem_id' => $postagemId,
            'user_id' => $user->id,
            'comentario' => $request->comentario,
        ]);

        // Criar notificação se não for o próprio usuário comentando sua postagem
        if ($postagem && $postagem->user_id !== $user->id) {
            NotificacaoController::criar(
                $postagem->user_id, // usuário que recebe
                $user->id, // usuário que comentou
                'comentario',
                'Novo comentário!',
                $user->name . ' comentou em sua postagem: "' . \Illuminate\Support\Str::limit($postagem->titulo, 50) . '"',
                ['postagem_id' => $postagemId, 'comentario_id' => $comentario->id]
            );
        }

        if ($request->expectsJson()) {
            // Renderiza o HTML do novo comentário (pode ser um partial blade, mas aqui inline)
            $html = view('components.comentario-item', [
                'comentario' => $comentario
            ])->render();
            $comentariosCount = Comentario::where('postagem_id', $postagemId)->count();
            return response()->json([
                'status' => 'ok',
                'comentario_html' => $html,
                'comentarios_count' => $comentariosCount,
            ]);
        }
        return redirect()->back()->with('success', 'Comentário adicionado!');
    }
    
    public function destroy(Request $request, $comentarioId)
    {
        $comentario = Comentario::findOrFail($comentarioId);
        if (Auth::id() !== $comentario->user_id) {
            return response()->json(['status' => 'error', 'message' => 'Não autorizado.'], 403);
        }
        $comentario->delete();
        if ($request->expectsJson()) {
            $comentariosCount = Comentario::where('postagem_id', $comentario->postagem_id)->count();
            return response()->json([
                'status' => 'ok',
                'comentarios_count' => $comentariosCount,
            ]);
        }
        return redirect()->back()->with('success', 'Comentário excluído!');
    }
}
