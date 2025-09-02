@extends('layouts.app')
@section('title', 'QuickHire - Cadastro')
@section('content')
    <div class="flex flex-col items-center justify-center flex-1 min-h-[60vh] py-8">
        <div class="bg-white p-6 rounded shadow-md w-full max-w-md text-center">
            <h2 class="text-2xl font-bold mb-6">Como deseja se cadastrar?</h2>
            <div class="flex flex-col gap-4">
                <a href="{{ route('register.candidato') }}"
                    class="w-full py-3 bg-blue-500 hover:bg-blue-600 text-white rounded font-semibold transition">Registrar
                    como Candidato</a>
                <a href="{{ route('register.contratante') }}"
                    class="w-full py-3 bg-green-500 hover:bg-green-600 text-white rounded font-semibold transition">Registrar
                    como Contratante</a>
            </div>
        </div>
    </div>
@endsection
