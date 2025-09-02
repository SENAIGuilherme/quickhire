<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/home');
        }
        return back()->withErrors(['email' => 'Credenciais inválidas'])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'cpf' => 'required|string|max:20|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'required|string|max:20',
            'birthDate' => 'required|date',
            'gender' => 'required|string|max:20',
            'cep' => 'required|string|max:20',
            'state' => 'required|string|max:50',
            'city' => 'required|string|max:100',
            'street' => 'required|string|max:255',
            'number' => 'required|string|max:20',
            'complement' => 'nullable|string|max:255',
            'password' => 'required|string|min:6|confirmed',
        ]);
        $user = User::create([
            'name' => $request->name,
            'cpf' => $request->cpf,
            'email' => $request->email,
            'phone' => $request->phone,
            'birthDate' => $request->birthDate,
            'gender' => $request->gender,
            'cep' => $request->cep,
            'state' => $request->state,
            'city' => $request->city,
            'street' => $request->street,
            'number' => $request->number,
            'complement' => $request->complement,
            'password' => Hash::make($request->password),
        ]);
        Auth::login($user);
        return redirect('/home');
    }

    // public function home()
    // {
    //     return view('home');
    // }

    public function profile()
    {
        $user = Auth::user();
        $cliente = $user->cliente;
        $profile = $cliente ? $cliente->profile : null;
        return view('auth.profile', compact('user', 'cliente', 'profile'));
    }

    public function edit()
    {
        $user = Auth::user();
        $cliente = $user->cliente;
        $profile = $cliente ? $cliente->profile : null;
        return view('auth.edit', compact('user', 'cliente', 'profile'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $cliente = $user->cliente;
        $profile = $cliente ? $cliente->profile : null;

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'required|string|max:20',
            'about' => 'nullable|string|max:1000',
            'password' => 'nullable|string|min:6|confirmed',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Atualiza User
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        // Atualiza Cliente
        if ($cliente) {
            $cliente->update([
                'phone' => $request->phone,
            ]);
        }

        // Atualiza Profile
        if ($profile) {
            $profileData = [
                'about' => $request->about,
            ];
            if ($request->hasFile('photo')) {
                $photoPath = $request->file('photo')->store('profile_photos', 'public');
                $profileData['photo'] = $photoPath;
            }
            $profile->update($profileData);
        }

        if ($request->filled('password')) {
            $user->update(['password' => Hash::make($request->password)]);
        }

        return redirect()->route('profile')->with('success', 'Perfil atualizado com sucesso!');
    }
}
