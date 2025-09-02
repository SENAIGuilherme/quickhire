<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Cliente;
use App\Models\Contratante;
use App\Models\Profile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterContratanteController extends Controller
{
    public function showForm()
    {
        return view('auth.register-contratante');
    }

    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'company' => 'required|string|max:255',
            'cnpj' => 'required|string|max:20|unique:contratantes',
            'terms' => 'required|accepted',
        ]);

        // Criar usuário
        $user = User::create([
            'name' => $request->company, // Usando o nome da empresa como nome do usuário
            'email' => $request->email,
            'type' => 'cliente', // Tipo base para contratantes
            'password' => Hash::make($request->password),
        ]);

        // Criar cliente (necessário para manter a estrutura do banco)
        $cliente = Cliente::create([
            'user_id' => $user->id,
        ]);

        // Criar contratante
        $contratante = Contratante::create([
            'cliente_id' => $cliente->id,
            'company' => $request->company,
            'cnpj' => $request->cnpj,
        ]);

        // Criar perfil inicial
        Profile::create([
            'cliente_id' => $cliente->id,
            'gender' => 'Não informado', // Valor padrão
            'birthDate' => now(), // Data atual como placeholder
        ]);

        Auth::login($user);
        return redirect('/home')->with('success', 'Cadastro realizado com sucesso!');
    }
}
