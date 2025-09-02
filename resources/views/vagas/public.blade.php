@extends('layouts.app-home')

@section('title', 'Vagas Disponíveis - QuickHire')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Cabeçalho -->
    <div class="text-center mb-12">
        <h1 class="text-4xl font-bold text-gray-800 mb-4">Vagas Disponíveis</h1>
        <p class="text-lg text-gray-600 max-w-2xl mx-auto">
            Explore todas as oportunidades de trabalho disponíveis na nossa plataforma
        </p>
    </div>

    <!-- Filtros (futuro) -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-8">
        <div class="flex flex-wrap gap-4 items-center">
            <div class="flex-1 min-w-64">
                <input type="text" placeholder="Buscar por título, empresa ou localização..." 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
            </div>
            <button class="px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors">
                <i class="fas fa-search mr-2"></i>Buscar
            </button>
        </div>
    </div>

    @if($vagas->count() > 0)
        <!-- Lista de vagas -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            @foreach($vagas as $vaga)
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
                    <!-- Cabeçalho da vaga -->
                    <div class="flex justify-between items-start mb-4">
                        <div class="flex-1">
                            <h3 class="text-xl font-semibold text-gray-800 mb-2">{{ $vaga->titulo }}</h3>
                            <p class="text-gray-600">{{ $vaga->empresa ?? ($vaga->contratante->nome ?? 'Empresa não informada') }}</p>
                        </div>
                        <span class="bg-green-100 text-green-800 text-sm font-medium px-3 py-1 rounded-full">
                            {{ ucfirst($vaga->status) }}
                        </span>
                    </div>

                    <!-- Informações principais -->
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        @if($vaga->localizacao)
                            <div class="flex items-center text-gray-600">
                                <i class="fas fa-map-marker-alt mr-2 text-purple-600"></i>
                                <span class="text-sm">{{ $vaga->localizacao }}</span>
                            </div>
                        @endif
                        
                        @if($vaga->nivel)
                            <div class="flex items-center text-gray-600">
                                <i class="fas fa-layer-group mr-2 text-purple-600"></i>
                                <span class="text-sm">{{ ucfirst($vaga->nivel) }}</span>
                            </div>
                        @endif
                        
                        @if($vaga->tipo_contrato)
                            <div class="flex items-center text-gray-600">
                                <i class="fas fa-briefcase mr-2 text-purple-600"></i>
                                <span class="text-sm">{{ ucfirst($vaga->tipo_contrato) }}</span>
                            </div>
                        @endif
                        
                        @if($vaga->regime_trabalho)
                            <div class="flex items-center text-gray-600">
                                <i class="fas fa-clock mr-2 text-purple-600"></i>
                                <span class="text-sm">{{ ucfirst($vaga->regime_trabalho) }}</span>
                            </div>
                        @endif
                    </div>

                    <!-- Salário -->
                    @if($vaga->salario_min || $vaga->salario_max)
                        <div class="mb-4">
                            <div class="flex items-center text-green-600 font-semibold">
                                <i class="fas fa-dollar-sign mr-2"></i>
                                <span>{{ $vaga->salario_formatado }}</span>
                            </div>
                        </div>
                    @endif

                    <!-- Descrição -->
                    @if($vaga->descricao)
                        <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                            {{ Str::limit($vaga->descricao, 150) }}
                        </p>
                    @endif

                    <!-- Skills -->
                    @if($vaga->skills && count($vaga->skills) > 0)
                        <div class="mb-4">
                            <div class="flex flex-wrap gap-2">
                                @foreach(array_slice($vaga->skills, 0, 4) as $skill)
                                    <span class="bg-purple-100 text-purple-800 text-xs font-medium px-2.5 py-1 rounded">
                                        {{ $skill }}
                                    </span>
                                @endforeach
                                @if(count($vaga->skills) > 4)
                                    <span class="text-gray-500 text-xs px-2.5 py-1">
                                        +{{ count($vaga->skills) - 4 }} mais
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endif

                    <!-- Rodapé -->
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-gray-500 text-sm">
                            Publicada {{ $vaga->data_formatada }}
                        </span>
                        <div class="flex space-x-2">
                            <a href="{{ route('vagas.show', $vaga) }}" 
                               class="inline-flex items-center px-4 py-2 bg-purple-600 text-white text-sm font-medium rounded-lg hover:bg-purple-700 transition-colors">
                                Ver detalhes
                                <i class="fas fa-arrow-right ml-2"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Paginação -->
        <div class="flex justify-center">
            {{ $vagas->links() }}
        </div>
    @else
        <!-- Estado vazio -->
        <div class="text-center py-16">
            <div class="w-32 h-32 mx-auto mb-6 bg-gray-100 rounded-full flex items-center justify-center">
                <i class="fas fa-briefcase text-5xl text-gray-400"></i>
            </div>
            <h3 class="text-2xl font-semibold text-gray-600 mb-4">Nenhuma vaga disponível</h3>
            <p class="text-gray-500 mb-8">Novas oportunidades serão publicadas em breve!</p>
            <a href="{{ route('index') }}" 
               class="inline-flex items-center px-6 py-3 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors">
                <i class="fas fa-home mr-2"></i>
                Voltar ao início
            </a>
        </div>
    @endif
</div>
@endsection