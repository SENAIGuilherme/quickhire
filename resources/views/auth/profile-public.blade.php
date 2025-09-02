@extends('layouts.app-home')
@section('title', 'Perfil Público')
@section('content')
    <main class="container mx-auto px-4 py-6">
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <!-- Profile Header -->
            <div class="relative">
                <div class="h-48 bg-gradient-to-r from-blue-500 to-purple-600"></div>
                <div class="px-6 pb-6 relative">
                    <div class="flex items-end -mt-16">
                        <div class="w-32 h-32 rounded-full border-4 border-white bg-white shadow-md overflow-hidden flex items-center justify-center">
                            @if ($profile && $profile->photo)
                                <img src="{{ asset('storage/' . $profile->photo) }}" alt="Foto de perfil" class="w-32 h-32 object-cover rounded-full">
                            @else
                                <span class="text-4xl text-blue-500 font-bold">
                                    {{ strtoupper(collect(explode(' ', $user->name))->map(fn($n) => $n[0])->implode('')) }}
                                </span>
                            @endif
                        </div>
                        <div class="ml-6 mb-4">
                            <h1 class="text-2xl font-bold text-gray-800">{{ $user->name }}</h1>
                            <p class="text-gray-600">{{ $user->role ?? 'Cargo não informado' }} na {{ $user->company ?? 'Empresa não informada' }}</p>
                            <div class="flex items-center mt-2 text-sm text-gray-500">
                                <i class="fas fa-map-marker-alt mr-1"></i>
                                {{ $user->cliente->city ?? 'Cidade não informada' }}
                                @if(isset($cliente->candidato) && $cliente->candidato->is_contratado)
                                    <span class="ml-4 px-4 py-2 rounded-lg bg-green-100 text-green-800 font-semibold flex items-center border border-green-400 cursor-not-allowed select-none" title="Este candidato já foi contratado">
                                        <i class="fas fa-briefcase mr-2"></i> Candidato Contratado
                                    </span>
                                @endif
                                @auth
                                    @if(auth()->id() !== $user->id)
                                        @if(empty($amizadeStatus))
                                            <form action="{{ route('amizade.solicitar', $user->id) }}" method="POST" class="ml-4">
                                                @csrf
                                                <button type="submit" class="px-4 py-2 rounded-lg bg-blue-500 text-white font-semibold border border-blue-700 hover:bg-blue-600">Conectar</button>
                                            </form>
                                        @elseif($amizadeStatus === 'pendente')
                                            <span class="ml-4 px-4 py-2 rounded-lg bg-yellow-100 text-yellow-800 font-semibold border border-yellow-400 select-none">Solicitação Pendente</span>
                                        @elseif($amizadeStatus === 'precisa_aceitar')
                                            <div class="ml-4 flex gap-2">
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
                                        @elseif($amizadeStatus === 'aceito')
                                            <form action="{{ route('amizade.desfazer', $user->id) }}" method="POST" class="ml-4" onsubmit="return confirm('Deseja desfazer a conexão?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-4 py-2 rounded-lg bg-gray-200 text-gray-800 font-semibold border border-gray-400 hover:bg-red-200">Desfazer Conexão</button>
                                            </form>
                                        @endif
                                    @endif
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Profile Details -->
            <div class="px-6 pb-6 grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="md:col-span-2">
                    <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                        <div class="flex justify-between items-center mb-4">
                            <h2 class="text-xl font-semibold text-gray-800">Sobre</h2>
                        </div>
                        <p class="text-gray-700 mb-4">
                            {{ $profile->about ?? 'Nenhuma informação sobre este usuário cadastrada.' }}
                        </p>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">Email</h3>
                                <p class="text-gray-800">{{ $user->email }}</p>
                            </div>
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">Telefone</h3>
                                <p class="text-gray-800">{{ $cliente->phone ?? 'Não informado' }}</p>
                            </div>
                            @if($cliente && $cliente->contratante)
                                <!-- Campos específicos para contratantes -->
                                <div>
                                    <h3 class="text-sm font-medium text-gray-500">Departamento</h3>
                                    <p class="text-gray-800">{{ $cliente->contratante->department ?? 'Não informado' }}</p>
                                </div>
                                <div>
                                    <h3 class="text-sm font-medium text-gray-500">Cargo</h3>
                                    <p class="text-gray-800">{{ $cliente->contratante->role ?? 'Não informado' }}</p>
                                </div>
                                <div>
                                    <h3 class="text-sm font-medium text-gray-500">Empresa</h3>
                                    <p class="text-gray-800">{{ $cliente->contratante->company ?? 'Não informado' }}</p>
                                </div>
                                <div>
                                    <h3 class="text-sm font-medium text-gray-500">CNPJ</h3>
                                    <p class="text-gray-800">{{ $cliente->contratante->cnpj ?? 'Não informado' }}</p>
                                </div>
                            @elseif($cliente && $cliente->candidato)
                                <!-- Campos específicos para candidatos -->
                                <div class="col-span-2">
                                    <h3 class="text-sm font-medium text-gray-500">Status</h3>
                                    <p class="text-gray-800">
                                        @if($cliente->candidato->is_contratado)
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                <i class="fas fa-briefcase mr-1"></i> Contratado
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                <i class="fas fa-search mr-1"></i> Procurando oportunidades
                                            </span>
                                        @endif
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>
                    <!-- Posts Feed -->
                    <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                        <h2 class="text-xl font-semibold text-gray-800 mb-4">Publicações</h2>
                        @if($postagens && $postagens->count() > 0)
                            @foreach($postagens as $postagem)
                                <div class="border-b border-gray-200 pb-4 mb-4 last:border-b-0 last:mb-0">
                                    <div class="flex items-start space-x-3">
                                        <div class="w-10 h-10 rounded-full bg-blue-400 flex items-center justify-center text-white font-bold overflow-hidden">
                                            @if($postagem->autor_foto)
                                                <img src="{{ $postagem->autor_foto }}" alt="Foto de perfil" class="w-10 h-10 object-cover rounded-full">
                                            @else
                                                {{ $postagem->autor_iniciais }}
                                            @endif
                                        </div>
                                        <div class="flex-grow">
                                            <div class="flex items-center justify-between">
                                                <div>
                                                    <h3 class="font-medium text-gray-800">{{ $postagem->autor_nome }}</h3>
                                                    <p class="text-xs text-gray-500">{{ $postagem->data_formatada }}</p>
                                                </div>
                                            </div>
                                            <h4 class="font-semibold text-gray-900 mt-2">{{ $postagem->titulo }}</h4>
                                            <p class="text-gray-700 mt-1">{{ $postagem->descricao }}</p>
                                            @if($postagem->imagem)
                                                <div class="mt-3">
                                                    <img src="{{ asset('storage/' . $postagem->imagem) }}" 
                                                         alt="Imagem da postagem" 
                                                         class="w-full max-h-48 object-cover rounded-lg border border-gray-200 cursor-pointer"
                                                         onclick="openImageModal('{{ asset('storage/' . $postagem->imagem) }}')">
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="text-center py-8">
                                <i class="fas fa-comments text-gray-300 text-4xl mb-4"></i>
                                <p class="text-gray-500">Nenhuma postagem ainda.</p>
                            </div>
                        @endif
                    </div>
                    <!-- Minhas Vagas (apenas para contratantes) -->
                    @if($cliente && $cliente->contratante)
                        <div class="bg-white rounded-lg shadow-sm p-6">
                            <h2 class="text-xl font-semibold text-gray-800 mb-4">Vagas Publicadas</h2>
                            @if($minhasVagas && $minhasVagas->count() > 0)
                                <div class="space-y-4">
                                    @foreach($minhasVagas as $vaga)
                                        <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                                            <div class="flex justify-between items-start mb-3">
                                                <div class="flex-grow">
                                                    <h3 class="font-semibold text-gray-900 text-lg">{{ $vaga->titulo }}</h3>
                                                    <div class="flex items-center space-x-4 text-sm text-gray-600 mt-1">
                                                        @if($vaga->empresa)
                                                            <span><i class="fas fa-building mr-1"></i> {{ $vaga->empresa }}</span>
                                                        @endif
                                                        @if($vaga->localizacao)
                                                            <span><i class="fas fa-map-marker-alt mr-1"></i> {{ $vaga->localizacao }}</span>
                                                        @endif
                                                        @if($vaga->nivel)
                                                            <span><i class="fas fa-layer-group mr-1"></i> {{ $vaga->nivel }}</span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="flex items-center space-x-2">
                                                    <span class="px-2 py-1 text-xs font-medium rounded-full {{ $vaga->status === 'ativa' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                                        {{ ucfirst($vaga->status) }}
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="flex items-center justify-between text-sm text-gray-600 mb-3">
                                                @if($vaga->tipo_contrato)
                                                    <span><i class="fas fa-briefcase mr-1"></i> {{ $vaga->tipo_contrato }}</span>
                                                @endif
                                                @if($vaga->salario_min && $vaga->salario_max)
                                                    <span><i class="fas fa-dollar-sign mr-1"></i> R$ {{ number_format($vaga->salario_min, 0, ',', '.') }} - R$ {{ number_format($vaga->salario_max, 0, ',', '.') }}</span>
                                                @endif
                                                <span><i class="fas fa-calendar mr-1"></i> {{ $vaga->created_at->format('d/m/Y') }}</span>
                                            </div>
                                            @if($vaga->descricao)
                                                <p class="text-gray-700 text-sm mb-3 line-clamp-2">
                                                    {{ Str::limit($vaga->descricao, 150) }}
                                                </p>
                                            @endif
                                            @if($vaga->skills && is_array($vaga->skills) && count($vaga->skills) > 0)
                                                <div class="flex flex-wrap gap-1 mb-3">
                                                    @foreach(array_slice($vaga->skills, 0, 3) as $skill)
                                                        <span class="bg-blue-50 text-blue-600 px-2 py-1 rounded text-xs">{{ $skill }}</span>
                                                    @endforeach
                                                    @if(count($vaga->skills) > 3)
                                                        <span class="text-gray-500 text-xs px-2 py-1">+{{ count($vaga->skills) - 3 }} mais</span>
                                                    @endif
                                                </div>
                                            @endif
                                            <div class="flex justify-between items-center pt-3 border-t border-gray-100">
                                                <div class="flex space-x-4 text-xs text-gray-500">
                                                    <span><i class="fas fa-eye mr-1"></i> {{ $vaga->visualizacoes ?? 0 }} visualizações</span>
                                                    <span><i class="fas fa-users mr-1"></i> {{ $vaga->aplicacoes ?? 0 }} candidatos</span>
                                                </div>
                                                <div class="flex space-x-2">
                                                    <a href="{{ route('vagas.show', $vaga) }}" class="text-blue-500 hover:text-blue-700 text-sm">
                                                        <i class="fas fa-eye mr-1"></i> Ver
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-8">
                                    <i class="fas fa-briefcase text-gray-300 text-4xl mb-4"></i>
                                    <p class="text-gray-500 mb-4">Nenhuma vaga publicada.</p>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
                <!-- Right Column - Connections -->
                <div>
                    <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                        <div class="flex justify-between items-center mb-4">
                            <h2 class="text-xl font-semibold text-gray-800">Conexões</h2>
                            <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">{{ $user->allAmigos()->count() }}</span>
                        </div>
                        <div class="space-y-4">
                            @forelse($user->allAmigos() as $conexao)
                                <a href="{{ route('perfil.public', $conexao->id) }}" class="flex items-center hover:bg-gray-100 rounded transition-colors p-1">
                                    <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-500 mr-3 overflow-hidden">
                                        @php
                                            $iniciais = collect(explode(' ', $conexao->name))->map(fn($n) => $n[0])->implode('');
                                            $foto = $conexao->cliente && $conexao->cliente->profile && $conexao->cliente->profile->photo ? asset('storage/' . $conexao->cliente->profile->photo) : null;
                                        @endphp
                                        @if($foto)
                                            <img src="{{ $foto }}" alt="Foto de perfil" class="w-10 h-10 object-cover rounded-full">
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
                                <div class="text-center py-4 text-gray-500">Nenhuma conexão ainda.</div>
                            @endforelse
                        </div>
                        <a href="{{ route('amizade.usuario', $user->id) }}" class="w-full mt-4 text-blue-500 hover:text-blue-700 text-sm font-medium text-center block">
                            Ver todas as conexões
                        </a>
                    </div>
                    @if($cliente && $cliente->candidato)
                        <!-- Skills (apenas para candidatos) -->
                        <div class="bg-white rounded-lg shadow-sm p-6">
                            <div class="flex justify-between items-center mb-4">
                                <h2 class="text-xl font-semibold text-gray-800">Competências</h2>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                @php
                                    $candidatoSkills = $cliente->candidato->skills ?? [];
                                @endphp
                                @if(is_array($candidatoSkills) && count($candidatoSkills) > 0)
                                    @foreach($candidatoSkills as $skill)
                                        <span class="bg-blue-50 text-blue-600 px-3 py-1 rounded-full text-xs font-medium">{{ $skill }}</span>
                                    @endforeach
                                @else
                                    <span class="text-gray-400 text-xs">Nenhuma competência cadastrada.</span>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </main>

    <!-- Modal para visualizar imagem -->
    <div id="imageModal" class="fixed inset-0 bg-black bg-opacity-75 hidden z-50 flex items-center justify-center">
        <div class="relative max-w-4xl max-h-full p-4">
            <button onclick="closeImageModal()" class="absolute top-4 right-4 text-white text-2xl hover:text-gray-300">
                <i class="fas fa-times"></i>
            </button>
            <img id="modalImage" src="" alt="Imagem ampliada" class="max-w-full max-h-full object-contain">
        </div>
    </div>

@push('scripts')
<script>
function openImageModal(imageSrc) {
    const modal = document.getElementById('imageModal');
    const modalImage = document.getElementById('modalImage');
    modalImage.src = imageSrc;
    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeImageModal() {
    const modal = document.getElementById('imageModal');
    modal.classList.add('hidden');
    document.body.style.overflow = 'auto';
}

// Fechar modal ao clicar fora da imagem
document.getElementById('imageModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeImageModal();
    }
});

// Fechar modal com ESC
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeImageModal();
    }
});
</script>
@endpush
@endsection
