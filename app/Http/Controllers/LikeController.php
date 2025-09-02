<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Postagem;
use App\Models\Like;
use App\Http\Controllers\NotificacaoController;

class LikeController extends Controller
{
    public function toggle($postagemId)
    {
        $user = Auth::user();
        $postagem = Postagem::find($postagemId);
        $like = Like::where('postagem_id', $postagemId)->where('user_id', $user->id)->first();
        $action = '';
        
        if ($like) {
            $like->delete();
            $action = 'unliked';
        } else {
            Like::create([
                'postagem_id' => $postagemId,
                'user_id' => $user->id,
            ]);
            $action = 'liked';
            
            // Criar notificação se não for o próprio usuário curtindo sua postagem
            if ($postagem && $postagem->user_id !== $user->id) {
                NotificacaoController::criar(
                    $postagem->user_id, // usuário que recebe
                    $user->id, // usuário que curtiu
                    'like',
                    'Nova curtida!',
                    $user->name . ' curtiu sua postagem: "' . \Illuminate\Support\Str::limit($postagem->titulo, 50) . '"',
                    ['postagem_id' => $postagemId]
                );
            }
        }

        // Para atualização dinâmica via AJAX/fetch
        if (request()->expectsJson()) {
            $postagem = Postagem::withCount('likes')->find($postagemId);
            return response()->json([
                'status' => 'ok',
                'action' => $action,
                'likes_count' => $postagem->likes_count,
            ]);
        }

        // Fallback para requisições normais
        $message = $action === 'liked' ? 'Postagem curtida!' : 'Like removido!';
        return redirect()->back()->with('success', $message);
    }
}
