<?php

namespace App\Http\Controllers;

use App\Models\Postagem;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PostagemController extends Controller
{
    public function index()
    {
        $postagens = Postagem::with(['user.cliente.profile'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('postagens.index', compact('postagens'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'descricao' => 'required|string|max:1000',
            'imagem' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = Auth::user();
        
        // Determinar o tipo de autor baseado no relacionamento
        $autorTipo = 'usuario';
        if ($user->cliente) {
            if ($user->cliente->candidato) {
                $autorTipo = 'candidato';
            } elseif ($user->cliente->contratante) {
                $autorTipo = 'contratante';
            }
        }

        $imagemPath = null;
        if ($request->hasFile('imagem')) {
            $imagemPath = $request->file('imagem')->store('postagens', 'public');
        }

        Postagem::create([
            'user_id' => $user->id,
            'titulo' => $request->titulo,
            'descricao' => $request->descricao,
            'autor_tipo' => $autorTipo,
            'imagem' => $imagemPath,
        ]);

        return redirect()->back()->with('success', 'Postagem criada com sucesso!');
    }

    public function destroy(Postagem $postagem)
    {
        // Verificar se o usuário é o autor da postagem
        if ($postagem->user_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Você não tem permissão para excluir esta postagem.');
        }

        // Excluir a imagem se existir
        if ($postagem->imagem && Storage::disk('public')->exists($postagem->imagem)) {
            Storage::disk('public')->delete($postagem->imagem);
        }

        $postagem->delete();

        return redirect()->back()->with('success', 'Postagem excluída com sucesso!');
    }
}