<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RegisterTypeController extends Controller
{
    public function showTypeForm()
    {
        return view('auth.register-type');
    }
    public function showCandidatoForm()
    {
        return view('auth.register-candidato');
    }
    public function showContratanteForm()
    {
        return view('auth.register-contratante');
    }
}
