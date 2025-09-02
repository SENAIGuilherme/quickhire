@extends('layouts.app-conexoes')

@auth
@section('content')
<div class="container mx-auto py-8">
    <h1 class="text-2xl font-bold mb-6">Conexões de {{ $usuario->name }}</h1>
    <div class="bg-white rounded-lg shadow-sm p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse($conexoes as $conexao)
                <a href="{{ route('perfil.public', $conexao->id) }}" class="flex items-center hover:bg-gray-100 rounded transition-colors p-3">
                    <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center text-blue-500 mr-4 overflow-hidden">
                        @php
                            $iniciais = collect(explode(' ', $conexao->name))->map(fn($n) => $n[0])->implode('');
                            $foto = $conexao->cliente && $conexao->cliente->profile && $conexao->cliente->profile->photo ? asset('storage/' . $conexao->cliente->profile->photo) : null;
                        @endphp
                        @if($foto)
                            <img src="{{ $foto }}" alt="Foto de perfil" class="w-12 h-12 object-cover rounded-full">
                        @else
                            <span>{{ strtoupper($iniciais) }}</span>
                        @endif
                    </div>
                    <div>
                        <h3 class="font-medium text-gray-800 underline">{{ $conexao->name }}</h3>
                        <p class="text-xs text-gray-500">{{ $conexao->email }}</p>
                    </div>
                </a>
            @empty
                <div class="text-center py-4 text-gray-500 col-span-3">{{ $usuario->name }} ainda não tem conexões.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
@else
    {{-- Redireciona para login se não autenticado --}}
    @php header('Location: '.route('login')); exit; @endphp
@endauth
