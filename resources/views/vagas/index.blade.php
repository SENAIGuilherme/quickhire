@extends('layouts.app-home')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Minhas Vagas</h1>
            <p class="text-gray-600 mt-2">Gerencie suas oportunidades de emprego</p>
        </div>
        <a href="{{ route('vagas.create') }}" 
           class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-lg font-medium transition duration-200 flex items-center">
            <i class="fas fa-plus mr-2"></i>
            Nova Vaga
        </a>
    </div>

    <!-- Mensagens de sucesso/erro -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
            {{ session('error') }}
        </div>
    @endif

    <!-- Lista de Vagas -->
    @if($vagas->count() > 0)
        <div class="grid gap-6">
            @foreach($vagas as $vaga)
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition duration-200">
                    <div class="flex justify-between items-start mb-4">
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-2">
                                <h3 class="text-xl font-semibold text-gray-800">{{ $vaga->titulo }}</h3>
                                <span class="px-3 py-1 rounded-full text-xs font-medium
                                    @if($vaga->status === 'ativa') bg-green-100 text-green-800
                                    @elseif($vaga->status === 'pausada') bg-yellow-100 text-yellow-800
                                    @else bg-red-100 text-red-800 @endif">
                                    {{ ucfirst($vaga->status) }}
                                </span>
                            </div>
                            <div class="flex flex-wrap gap-4 text-sm text-gray-600 mb-3">
                                <span><i class="fas fa-map-marker-alt mr-1"></i> {{ $vaga->localizacao }}</span>
                                <span><i class="fas fa-briefcase mr-1"></i> {{ $vaga->nivel }}</span>
                                <span><i class="fas fa-clock mr-1"></i> {{ $vaga->regime_trabalho }}</span>
                                <span><i class="fas fa-file-contract mr-1"></i> {{ $vaga->tipo_contrato }}</span>
                                @if($vaga->salario_formatado !== 'A combinar')
                                    <span><i class="fas fa-dollar-sign mr-1"></i> {{ $vaga->salario_formatado }}</span>
                                @endif
                            </div>
                            <p class="text-gray-700 mb-3">{{ Str::limit($vaga->descricao, 150) }}</p>
                            
                            @if($vaga->skills && count($vaga->skills) > 0)
                                <div class="flex flex-wrap gap-2 mb-3">
                                    @foreach(array_slice($vaga->skills, 0, 5) as $skill)
                                        <span class="bg-blue-50 text-blue-600 px-2 py-1 rounded text-xs">{{ $skill }}</span>
                                    @endforeach
                                    @if(count($vaga->skills) > 5)
                                        <span class="text-gray-500 text-xs">+{{ count($vaga->skills) - 5 }} mais</span>
                                    @endif
                                </div>
                            @endif
                        </div>
                        
                        <!-- Estatísticas -->
                        <div class="ml-6 text-right">
                            <div class="grid grid-cols-2 gap-4 text-center">
                                <div class="bg-blue-50 p-3 rounded-lg">
                                    <div class="text-2xl font-bold text-blue-600">{{ $vaga->visualizacoes }}</div>
                                    <div class="text-xs text-gray-600">Visualizações</div>
                                </div>
                                <div class="bg-green-50 p-3 rounded-lg">
                                    <div class="text-2xl font-bold text-green-600">{{ $vaga->aplicacoes }}</div>
                                    <div class="text-xs text-gray-600">Candidatos</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Ações -->
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <div class="text-sm text-gray-500">
                            Criada {{ $vaga->data_formatada }}
                            @if($vaga->data_limite)
                                • Expira em {{ $vaga->data_limite->format('d/m/Y') }}
                            @endif
                        </div>
                        
                        <div class="flex gap-2">
                            <a href="{{ route('vagas.show', $vaga) }}" 
                               class="text-blue-600 hover:text-blue-800 px-3 py-1 rounded text-sm font-medium">
                                <i class="fas fa-eye mr-1"></i> Ver
                            </a>
                            <a href="{{ route('vagas.edit', $vaga) }}" 
                               class="text-green-600 hover:text-green-800 px-3 py-1 rounded text-sm font-medium">
                                <i class="fas fa-edit mr-1"></i> Editar
                            </a>
                            <form action="{{ route('vagas.toggleStatus', $vaga) }}" method="POST" class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" 
                                        class="text-yellow-600 hover:text-yellow-800 px-3 py-1 rounded text-sm font-medium">
                                    <i class="fas fa-{{ $vaga->status === 'ativa' ? 'pause' : 'play' }} mr-1"></i>
                                    {{ $vaga->status === 'ativa' ? 'Pausar' : 'Ativar' }}
                                </button>
                            </form>
                            <form action="{{ route('vagas.destroy', $vaga) }}" method="POST" class="inline" 
                                  onsubmit="return confirm('Tem certeza que deseja excluir esta vaga?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="text-red-600 hover:text-red-800 px-3 py-1 rounded text-sm font-medium">
                                    <i class="fas fa-trash mr-1"></i> Excluir
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Paginação -->
        <div class="mt-8">
            {{ $vagas->links() }}
        </div>
    @else
        <div class="bg-white rounded-lg shadow-sm p-12 text-center">
            <i class="fas fa-briefcase text-gray-400 text-6xl mb-4"></i>
            <h3 class="text-xl font-medium text-gray-600 mb-2">Nenhuma vaga criada ainda</h3>
            <p class="text-gray-500 mb-6">Comece criando sua primeira oportunidade de emprego</p>
            <a href="{{ route('vagas.create') }}" 
               class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-lg font-medium transition duration-200 inline-flex items-center">
                <i class="fas fa-plus mr-2"></i>
                Criar Primeira Vaga
            </a>
        </div>
    @endif
</div>
@endsection