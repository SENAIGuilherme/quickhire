<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterCandidatoController extends Controller
{
    public function showForm()
    {
        return view('auth.register-candidato');
    }

    public function store(Request $request)
    {
        // Validação apenas dos campos essenciais
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'birthDate' => 'required|date',
            'gender' => 'required|string|max:20',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = \App\Models\User::create([
            'name' => $request->name,
            'email' => $request->email,
            'type' => 'cliente',
            'password' => Hash::make($request->password),
        ]);

        $cliente = \App\Models\Cliente::create([
            'user_id' => $user->id,
        ]);

        $candidato = \App\Models\Candidato::create([
            'cliente_id' => $cliente->id,
        ]);

        $profile = \App\Models\Profile::create([
            'cliente_id' => $cliente->id,
            'gender' => $request->gender,
            'birthDate' => $request->birthDate,
        ]);

        Auth::login($user);
        return redirect('/home')->with('success', 'Cadastro realizado com sucesso!');
    }
}
