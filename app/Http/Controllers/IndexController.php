<?php

namespace App\Http\Controllers;

use App\Models\Vaga;

class IndexController extends Controller
{
    public function index()
    {
        // Buscar as 6 vagas mais recentes e ativas
        $vagas = Vaga::with(['user.cliente.profile', 'contratante'])
            ->ativas()
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();

        return view('index', compact('vagas'));
    }
}
