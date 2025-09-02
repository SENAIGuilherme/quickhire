<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $users = User::query();
        if ($search) {
            $users = $users->where(function ($query) use ($search) {
                $query->where('id', $search)
                    ->orWhere('name', 'like', "%$search%")
                    ->orWhere('email', 'like', "%$search%");
            });
        }
        $users = $users->get();
        return view('users.index', compact('users'));
    }

    public function show(User $user)
    {
        $user->load([
            'cliente.profile',
            'cliente.candidato',
            'cliente.contratante'
        ]);
        return view('users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $user->load(['cliente.profile']);
        $cliente = $user->cliente;
        $profile = $cliente ? $cliente->profile : null;
        return view('auth.edit', compact('user', 'cliente', 'profile'));
    }

    public function update(Request $request, User $user)
    {
        // Validações básicas para todos os usuários
        $baseRules = [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'gender' => 'required|in:male,female,other,prefer_not_to_say',
            'cliente.cpf' => 'required|string|max:14',
            'cliente.phone' => 'required|string|max:15',
            'cliente.cep' => 'required|string|max:9',
            'cliente.state' => 'required|string|size:2',
            'cliente.city' => 'required|string|max:100',
            'cliente.street' => 'required|string|max:255',
            'cliente.number' => 'required|string|max:10',
            'cliente.complement' => 'nullable|string|max:255',
            'birthDate' => 'required|date',
            'about' => 'nullable|string',
            'photo' => 'nullable|image|max:2048',
            'password' => 'nullable|string|min:8|confirmed'
        ];

        // Adiciona validações específicas para contratantes
        if ($user->cliente && $user->cliente->contratante) {
            $baseRules['role'] = 'required|string|max:100';
            $baseRules['company'] = 'required|string|max:100';
            $baseRules['department'] = 'required|string|max:100';
            $baseRules['cnpj'] = 'required|string|max:18|unique:contratantes,cnpj,' . $user->cliente->contratante->id;
        }

        // Adiciona validações específicas para candidatos
        if ($user->cliente && $user->cliente->candidato) {
            $baseRules['skills'] = 'nullable|string'; // JSON string
        }

        $request->validate($baseRules);

        // Atualiza dados do usuário
        $user->update($request->only(['name', 'email', 'gender']));
        
        if ($request->filled('password')) {
            $user->update(['password' => bcrypt($request->password)]);
        }

        // Atualiza dados do cliente
        if ($user->cliente) {
            $user->cliente->update($request->input('cliente'));
        }

        // Atualiza dados do profile
        if ($user->cliente && $user->cliente->profile) {
            $profile = $user->cliente->profile;
            $profile->update([
                'birthDate' => $request->birthDate,
                'about' => $request->about,
            ]);

            if ($request->hasFile('photo')) {
                $path = $request->file('photo')->store('profile_photos', 'public');
                $profile->update(['photo' => $path]);
            }
        }

        // Atualiza dados do contratante se existir
        if ($user->cliente && $user->cliente->contratante) {
            $user->cliente->contratante->update([
                'role' => $request->role,
                'company' => $request->company,
                'department' => $request->department,
                'cnpj' => $request->cnpj,
            ]);
        }

        // Atualiza dados do candidato se existir
        if ($user->cliente && $user->cliente->candidato && $request->has('skills')) {
            $skills = $request->input('skills');
            if (is_string($skills)) {
                $skills = json_decode($skills, true) ?? [];
            }
            $user->cliente->candidato->update([
                'skills' => $skills,
            ]);
        }

        // Determina para onde redirecionar
        $redirectTo = $request->input('redirect_to');
        
        // Se não há redirect_to ou é inválido, usa o profile como padrão
        if (!$redirectTo || !filter_var($redirectTo, FILTER_VALIDATE_URL)) {
            $redirectTo = route('profile');
        }

        return redirect($redirectTo)->with('success', 'Perfil atualizado com sucesso!');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('users.index')->with('success', 'Usuário excluído com sucesso!');
    }
}
