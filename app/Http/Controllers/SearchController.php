<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vaga;
use App\Models\Postagem;
use App\Models\User;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = trim($request->input('q', ''));
        $vagas = collect();
        $postagens = collect();
        $usuarios = collect();
        if ($query !== '') {
            $vagas = Vaga::with(['user', 'user.cliente', 'user.cliente.contratante'])
                ->where('titulo', 'like', "%$query%")
                ->orWhere('descricao', 'like', "%$query%")
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();
            $postagens = Postagem::with('user.cliente.profile')
                ->where('titulo', 'like', "%$query%")
                ->orWhere('descricao', 'like', "%$query%")
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();
            $usuarios = User::where('name', 'like', "%$query%")
                ->orWhere('email', 'like', "%$query%")
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();
        }
        return view('search-results', compact('query', 'vagas', 'postagens', 'usuarios'));
    }
}
