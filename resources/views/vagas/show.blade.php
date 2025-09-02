@extends('layouts.app-home')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="flex items-center mb-8">
        <a href="{{ route('vagas.index') }}" 
           class="text-blue-600 hover:text-blue-800 mr-4">
            <i class="fas fa-arrow-left text-xl"></i>
        </a>
        <div>
            <h1 class="text-3xl font-bold text-gray-800">{{ $vaga->titulo }}</h1>
            <p class="text-gray-600 mt-2">{{ $vaga->empresa ?? ($vaga->contratante->nome ?? 'Empresa não informada') }}</p>
        </div>
    </div>

    <!-- Informações da Vaga -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-8">
        <!-- Status e Informações Básicas -->
        <div class="flex flex-wrap items-center gap-4 mb-6 pb-6 border-b border-gray-200">
            <span class="px-3 py-1 rounded-full text-sm font-medium
                {{ $vaga->status === 'ativa' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                {{ ucfirst($vaga->status) }}
            </span>
            @if($vaga->localizacao)
                <span class="text-gray-600">
                    <i class="fas fa-map-marker-alt mr-1"></i>
                    {{ $vaga->localizacao }}
                </span>
            @endif
            @if($vaga->nivel)
                <span class="text-gray-600">
                    <i class="fas fa-briefcase mr-1"></i>
                    {{ ucfirst($vaga->nivel) }}
                </span>
            @endif
            @if($vaga->tipo_contrato)
                <span class="text-gray-600">
                    <i class="fas fa-file-contract mr-1"></i>
                    {{ ucfirst($vaga->tipo_contrato) }}
                </span>
            @endif
            @if($vaga->regime_trabalho)
                <span class="text-gray-600">
                    <i class="fas fa-laptop mr-1"></i>
                    {{ ucfirst($vaga->regime_trabalho) }}
                </span>
            @endif
            @if($vaga->salario_formatado)
                <span class="text-gray-600">
                    <i class="fas fa-dollar-sign mr-1"></i>
                    {{ $vaga->salario_formatado }}
                </span>
            @endif
        </div>

        <!-- Descrição -->
        @if($vaga->descricao)
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Descrição da Vaga</h3>
                <div class="prose max-w-none text-gray-700">
                    {!! nl2br(e($vaga->descricao)) !!}
                </div>
            </div>
        @endif

        <!-- Requisitos -->
        @if($vaga->requisitos)
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Requisitos</h3>
                <div class="prose max-w-none text-gray-700">
                    {!! nl2br(e($vaga->requisitos)) !!}
                </div>
            </div>
        @endif

        <!-- Benefícios -->
        @if($vaga->beneficios)
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Benefícios</h3>
                <div class="prose max-w-none text-gray-700">
                    {!! nl2br(e($vaga->beneficios)) !!}
                </div>
            </div>
        @endif

        <!-- Habilidades -->
        @if($vaga->skills && count($vaga->skills) > 0)
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Habilidades Necessárias</h3>
                <div class="flex flex-wrap gap-2">
                    @foreach($vaga->skills as $skill)
                        <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm">
                            {{ trim($skill) }}
                        </span>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Informações Adicionais -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8 p-6 bg-gray-50 rounded-lg">
            <div>
                <h4 class="font-medium text-gray-800 mb-2">Data de Publicação</h4>
                <p class="text-gray-600">{{ $vaga->created_at->format('d/m/Y') }}</p>
            </div>
            @if($vaga->data_limite)
                <div>
                    <h4 class="font-medium text-gray-800 mb-2">Data Limite</h4>
                    <p class="text-gray-600">{{ $vaga->data_limite->format('d/m/Y') }}</p>
                </div>
            @endif
        </div>

        <!-- Ações (apenas para o contratante dono da vaga) -->
        @if(auth()->check() && auth()->user()->cliente && auth()->user()->cliente->contratante && auth()->user()->cliente->contratante->id === $vaga->contratante_id)
            <div class="flex flex-wrap gap-4 pt-6 border-t border-gray-200">
                <a href="{{ route('vagas.edit', $vaga) }}" 
                   class="px-6 py-3 bg-blue-500 hover:bg-blue-600 text-white rounded-lg transition duration-200">
                    <i class="fas fa-edit mr-2"></i>
                    Editar Vaga
                </a>
                
                <form action="{{ route('vagas.toggleStatus', $vaga) }}" method="POST" class="inline">
                    @csrf
                    @method('PATCH')
                    <button type="submit" 
                            class="px-6 py-3 {{ $vaga->status === 'ativa' ? 'bg-yellow-500 hover:bg-yellow-600' : 'bg-green-500 hover:bg-green-600' }} text-white rounded-lg transition duration-200">
                        <i class="fas {{ $vaga->status === 'ativa' ? 'fa-pause' : 'fa-play' }} mr-2"></i>
                        {{ $vaga->status === 'ativa' ? 'Pausar Vaga' : 'Ativar Vaga' }}
                    </button>
                </form>

                <form action="{{ route('vagas.destroy', $vaga) }}" method="POST" class="inline"
                      onsubmit="return confirm('Tem certeza que deseja excluir esta vaga?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="px-6 py-3 bg-red-500 hover:bg-red-600 text-white rounded-lg transition duration-200">
                        <i class="fas fa-trash mr-2"></i>
                        Excluir Vaga
                    </button>
                </form>
            </div>
        @endif

        <!-- Candidatura (para candidatos autenticados e não já aplicados) -->
        @if(auth()->check() && auth()->user()->cliente && auth()->user()->cliente->candidato && (!App\Models\Candidatura::where('candidato_id', auth()->user()->cliente->candidato->id)->where('vaga_id', $vaga->id)->exists()))
            <form action="{{ route('vagas.aplicar', $vaga) }}" method="POST" class="mb-6">
                @csrf
                <button type="submit" class="px-6 py-3 bg-green-600 hover:bg-green-700 text-white rounded-lg transition duration-200 w-full md:w-auto">
                    <i class="fas fa-paper-plane mr-2"></i>
                    Candidatar-se para esta vaga
                </button>
            </form>
        @elseif(auth()->check() && auth()->user()->cliente && auth()->user()->cliente->candidato)
            <div class="mb-6 flex items-center gap-4">
                <span class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg">Você já se candidatou para esta vaga.</span>
                <form action="{{ route('vagas.descandidatar', $vaga) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja cancelar sua candidatura?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg transition duration-200">
                        Cancelar candidatura
                    </button>
                </form>
            </div>
        @endif
    </div>
</div>
@endsection