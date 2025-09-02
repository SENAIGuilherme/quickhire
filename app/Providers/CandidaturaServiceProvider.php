<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;

class CandidaturaServiceProvider extends ServiceProvider
{
    public function boot()
    {
        Blade::if('candidatoNaoAplicado', function ($vaga) {
            $user = auth()->user();
            if (!$user || !$user->cliente || !$user->cliente->candidato) return false;
            return !\App\Models\Candidatura::where('candidato_id', $user->cliente->candidato->id)
                ->where('vaga_id', $vaga->id)
                ->exists();
        });
    }
}
