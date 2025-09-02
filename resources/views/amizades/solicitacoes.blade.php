@extends('layouts.app-home')

@section('content')
<div class="max-w-2xl mx-auto py-8">
    <h2 class="text-2xl font-bold text-blue-600 mb-6">Solicitações de Conexão</h2>
    
    <!-- Mensagens de sucesso/erro -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6" role="alert">
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif
    
    @if($solicitacoes->isEmpty())
        <div class="bg-white rounded-lg shadow p-6 text-center text-gray-500">
            <i class="fas fa-users text-4xl mb-4 text-gray-300"></i>
            <p>Você não possui solicitações de conexão pendentes.</p>
        </div>
    @else
        <div class="space-y-4">
            @foreach($solicitacoes as $solicitacao)
                @php
                    $user = $solicitacao->user;
                    $profile = $user->cliente && $user->cliente->profile ? $user->cliente->profile : null;
                    $foto = $profile && $profile->photo ? asset('storage/' . $profile->photo) : null;
                @endphp
                <div class="bg-white rounded-lg shadow flex items-center justify-between p-4">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-full bg-blue-100 flex items-center justify-center text-blue-500 text-xl font-bold overflow-hidden">
                            @if($foto)
                                <img src="{{ $foto }}" alt="Foto de perfil" class="w-14 h-14 object-cover rounded-full">
                            @else
                                {{ strtoupper(collect(explode(' ', $user->name))->map(fn($n) => $n[0])->implode('')) }}
                            @endif
                        </div>
                        <div>
                            <div class="font-semibold text-gray-800 text-lg">{{ $user->name }}</div>
                            <div class="text-gray-500 text-sm flex items-center gap-2">
                                <i class="fas fa-envelope mr-1"></i> {{ $user->email }}
                            </div>
                            @if($user->cliente && $user->cliente->city)
                                <div class="text-gray-400 text-xs flex items-center gap-1 mt-1">
                                    <i class="fas fa-map-marker-alt"></i> {{ $user->cliente->city }}
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <form action="{{ route('amizade.aceitar', $user->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-4 py-2 rounded-lg bg-green-500 text-white font-semibold border border-green-700 hover:bg-green-600 transition">
                                <i class="fas fa-check mr-1"></i> Aceitar
                            </button>
                        </form>
                        <form action="{{ route('amizade.recusar', $user->id) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja recusar esta solicitação de conexão?')">
                            @csrf
                            <button type="submit" class="px-4 py-2 rounded-lg bg-red-500 text-white font-semibold border border-red-700 hover:bg-red-600 transition">
                                <i class="fas fa-times mr-1"></i> Recusar
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
