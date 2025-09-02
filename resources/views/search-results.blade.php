@extends('layouts.app-home')
@section('title', 'Resultados da Pesquisa')
@section('content')
<div class="container mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold mb-4">Resultados para: <span class="text-blue-500">{{ $query }}</span></h1>
    <div class="flex-grow">
    @if($usuarios->count() && !$vagas->count() && !$postagens->count())
        <div>
            <h2 class="text-xl font-semibold mb-2 text-gray-700">Usuários</h2>
            @foreach($usuarios as $usuario)
                <div class="bg-white rounded-lg shadow p-4 mb-4 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-blue-400 flex items-center justify-center text-white font-bold overflow-hidden">
                        @if(isset($usuario->cliente) && isset($usuario->cliente->profile) && $usuario->cliente->profile && $usuario->cliente->profile->photo)
                            <img src="{{ asset('storage/' . $usuario->cliente->profile->photo) }}" alt="Foto de perfil" class="w-12 h-12 object-cover rounded-full">
                        @else
                            {{ strtoupper(collect(explode(' ', $usuario->name))->map(fn($n) => $n[0])->implode('')) }}
                        @endif
                    </div>
                    <div>
                        @if(auth()->check() && auth()->id() === $usuario->id)
                            <a href="{{ route('profile') }}" class="text-blue-600 hover:underline font-semibold text-lg">{{ $usuario->name }} <span class="text-xs text-gray-400">(você)</span></a>
                        @else
                            <a href="{{ route('perfil.public', $usuario->id) }}" class="text-blue-600 hover:underline font-semibold text-lg">{{ $usuario->name }}</a>
                        @endif
                        <div class="text-gray-500 text-sm">{{ $usuario->email }}</div>
                        @if(isset($usuario->cliente) && isset($usuario->cliente->contratante) && $usuario->cliente->contratante)
                            <div class="text-xs text-gray-400 mt-1">Empresa: {{ $usuario->cliente->contratante->nome_empresa }}</div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @elseif($vagas->count() && !$postagens->count())
        <div>
            <h2 class="text-xl font-semibold mb-2 text-gray-700">Vagas</h2>
            @foreach($vagas as $vaga)
                <div class="job-card bg-white rounded-lg shadow p-6 mb-4">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="font-semibold text-lg text-gray-800">{{ $vaga->titulo }}</h3>
                            <p class="text-gray-600 text-sm">
                                @if($vaga->user && $vaga->user->cliente && $vaga->user->cliente->contratante)
                                    {{ $vaga->user->cliente->contratante->nome_empresa ?? $vaga->user->name }}
                                @else
                                    {{ $vaga->user->name ?? 'Empresa' }}
                                @endif
                                @if($vaga->localizacao)
                                    • {{ $vaga->localizacao }}
                                @endif
                                @if($vaga->nivel)
                                    • {{ $vaga->nivel }}
                                @endif
                            </p>
                        </div>
                        <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">
                            {{ $vaga->total_candidatos ?? 0 }} candidato{{ ($vaga->total_candidatos ?? 0) == 1 ? '' : 's' }}
                        </span>
                    </div>
                    <div class="my-3">
                        @if($vaga->skills && is_array($vaga->skills) && count($vaga->skills) > 0)
                            <div class="flex flex-wrap gap-2 mb-3">
                                @foreach(array_slice($vaga->skills, 0, 3) as $skill)
                                    <span class="skill-tag bg-blue-50 text-blue-600 px-3 py-1 rounded-full text-xs font-medium transition duration-200">
                                        {{ trim($skill) }}
                                    </span>
                                @endforeach
                                @if(count($vaga->skills) > 3)
                                    <span class="text-gray-500 text-xs px-2 py-1">
                                        +{{ count($vaga->skills) - 3 }} mais
                                    </span>
                                @endif
                            </div>
                        @endif
                        <p class="text-gray-700 text-sm">
                            {{ Str::limit($vaga->descricao, 120) }}
                        </p>
                    </div>
                    <div class="flex justify-between items-center">
                        <div class="text-xs text-gray-500">
                            <i class="fas fa-clock mr-1"></i> {{ $vaga->created_at->diffForHumans() }}
                        </div>
                        <div class="flex space-x-2">
                            <a href="{{ route('vagas.show', $vaga) }}" class="text-blue-500 hover:text-blue-700 text-sm font-medium">
                                <i class="fas fa-eye mr-1"></i> Ver detalhes
                            </a>
                            @if(auth()->check() && auth()->user()->cliente && auth()->user()->cliente->contratante && auth()->user()->id === $vaga->user_id)
                                <a href="{{ route('vagas.edit', $vaga) }}" class="text-green-500 hover:text-green-700 text-sm font-medium">
                                    <i class="fas fa-edit mr-1"></i> Editar
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @elseif($postagens->count() && !$vagas->count())
        <div>
            <h2 class="text-xl font-semibold mb-2 text-gray-700">Postagens</h2>
            @foreach($postagens as $postagem)
                <div class="bg-white rounded-lg shadow p-6 mb-4">
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex items-start space-x-3">
                            <div class="w-12 h-12 rounded-full bg-blue-400 flex items-center justify-center text-white font-bold overflow-hidden">
                                @if($postagem->user && $postagem->user->cliente && $postagem->user->cliente->profile && $postagem->user->cliente->profile->photo)
                                    <img src="{{ asset('storage/' . $postagem->user->cliente->profile->photo) }}" 
                                         alt="Foto de {{ $postagem->user->name }}"
                                         class="w-12 h-12 object-cover rounded-full">
                                @elseif($postagem->user)
                                    {{ strtoupper(collect(explode(' ', $postagem->user->name))->map(fn($n) => $n[0])->implode('')) }}
                                @else
                                    U
                                @endif
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-800">
                                    @if($postagem->user)
                                        <a href="{{ route('perfil.public', $postagem->user->id) }}" class="text-blue-600 hover:underline">
                                            {{ $postagem->user->name }}
                                        </a>
                                    @else
                                        Usuário
                                    @endif
                                </h3>
                                <p class="text-sm text-gray-500">
                                    {{ ucfirst($postagem->autor_tipo ?? '') }} • {{ $postagem->created_at->diffForHumans() }}
                                </p>
                            </div>
                        </div>
                        @if(auth()->check() && auth()->id() === $postagem->user_id)
                            <form action="{{ route('postagens.destroy', $postagem) }}" method="POST" 
                                  onsubmit="return confirm('Tem certeza que deseja excluir esta postagem?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        @endif
                    </div>
                    <h4 class="font-semibold text-lg text-gray-800 mb-2">{{ $postagem->titulo }}</h4>
                    <p class="text-gray-700 mb-4">{{ $postagem->descricao }}</p>
                    @if($postagem->imagem)
                        <div class="mb-4">
                            <img src="{{ asset('storage/' . $postagem->imagem) }}" 
                                 alt="Imagem da postagem" 
                                 class="w-full max-h-64 object-cover rounded-lg border border-gray-200 cursor-pointer"
                                 onclick="openImageModal('{{ asset('storage/' . $postagem->imagem) }}')">
                        </div>
                    @endif
                    <div class="flex items-center justify-between pt-3 border-t border-gray-200">
                        <div class="flex space-x-6">
                            <button class="flex items-center text-gray-500 hover:text-blue-500 text-sm">
                                <i class="far fa-thumbs-up mr-2"></i> Curtir
                            </button>
                            <button class="flex items-center text-gray-500 hover:text-blue-500 text-sm">
                                <i class="far fa-comment mr-2"></i> Comentar
                            </button>
                            <button class="flex items-center text-gray-500 hover:text-blue-500 text-sm">
                                <i class="fas fa-share mr-2"></i> Compartilhar
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div>
                <h2 class="text-xl font-semibold mb-2 text-gray-700">Usuários</h2>
                @if($usuarios->count())
                    @foreach($usuarios as $usuario)
                        <div class="bg-white rounded-lg shadow p-4 mb-4 flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full bg-blue-400 flex items-center justify-center text-white font-bold overflow-hidden">
                                @if(isset($usuario->cliente) && isset($usuario->cliente->profile) && $usuario->cliente->profile && $usuario->cliente->profile->photo)
                                    <img src="{{ asset('storage/' . $usuario->cliente->profile->photo) }}" alt="Foto de perfil" class="w-12 h-12 object-cover rounded-full">
                                @else
                                    {{ strtoupper(collect(explode(' ', $usuario->name))->map(fn($n) => $n[0])->implode('')) }}
                                @endif
                            </div>
                            <div>
                                <a href="{{ route('perfil.public', $usuario->id) }}" class="text-blue-600 hover:underline font-semibold text-lg">{{ $usuario->name }}</a>
                                <div class="text-gray-500 text-sm">{{ $usuario->email }}</div>
                                @if(isset($usuario->cliente) && isset($usuario->cliente->contratante) && $usuario->cliente->contratante)
                                    <div class="text-xs text-gray-400 mt-1">Empresa: {{ $usuario->cliente->contratante->nome_empresa }}</div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                @else
                    <p class="text-gray-400">Nenhum usuário encontrado.</p>
                @endif
            </div>
            <div>
                <h2 class="text-xl font-semibold mb-2 text-gray-700">Vagas</h2>
                @if($vagas->count())
                    @foreach($vagas as $vaga)
                        <div class="job-card bg-white rounded-lg shadow p-6 mb-4">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h3 class="font-semibold text-lg text-gray-800">{{ $vaga->titulo }}</h3>
                                    <p class="text-gray-600 text-sm">
                                        @if($vaga->user && $vaga->user->cliente && $vaga->user->cliente->contratante)
                                            {{ $vaga->user->cliente->contratante->nome_empresa ?? $vaga->user->name }}
                                        @else
                                            {{ $vaga->user->name ?? 'Empresa' }}
                                        @endif
                                        @if($vaga->localizacao)
                                            • {{ $vaga->localizacao }}
                                        @endif
                                        @if($vaga->nivel)
                                            • {{ $vaga->nivel }}
                                        @endif
                                    </p>
                                </div>
                                <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">
                                    {{ $vaga->total_candidatos ?? 0 }} candidato{{ ($vaga->total_candidatos ?? 0) == 1 ? '' : 's' }}
                                </span>
                            </div>
                            <div class="my-3">
                                @if($vaga->skills && is_array($vaga->skills) && count($vaga->skills) > 0)
                                    <div class="flex flex-wrap gap-2 mb-3">
                                        @foreach(array_slice($vaga->skills, 0, 3) as $skill)
                                            <span class="skill-tag bg-blue-50 text-blue-600 px-3 py-1 rounded-full text-xs font-medium transition duration-200">
                                                {{ trim($skill) }}
                                            </span>
                                        @endforeach
                                        @if(count($vaga->skills) > 3)
                                            <span class="text-gray-500 text-xs px-2 py-1">
                                                +{{ count($vaga->skills) - 3 }} mais
                                            </span>
                                        @endif
                                    </div>
                                @endif
                                <p class="text-gray-700 text-sm">
                                    {{ Str::limit($vaga->descricao, 120) }}
                                </p>
                            </div>
                            <div class="flex justify-between items-center">
                                <div class="text-xs text-gray-500">
                                    <i class="fas fa-clock mr-1"></i> {{ $vaga->created_at->diffForHumans() }}
                                </div>
                                <div class="flex space-x-2">
                                    <a href="{{ route('vagas.show', $vaga) }}" class="text-blue-500 hover:text-blue-700 text-sm font-medium">
                                        <i class="fas fa-eye mr-1"></i> Ver detalhes
                                    </a>
                                    @if(auth()->check() && auth()->user()->cliente && auth()->user()->cliente->contratante && auth()->user()->id === $vaga->user_id)
                                        <a href="{{ route('vagas.edit', $vaga) }}" class="text-green-500 hover:text-green-700 text-sm font-medium">
                                            <i class="fas fa-edit mr-1"></i> Editar
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <p class="text-gray-400">Nenhuma vaga encontrada.</p>
                @endif
            </div>
            <div>
                <h2 class="text-xl font-semibold mb-2 text-gray-700">Postagens</h2>
                @if($postagens->count())
                    @foreach($postagens as $postagem)
                        <div class="bg-white rounded-lg shadow p-6 mb-4">
                            <div class="flex items-start justify-between mb-4">
                                <div class="flex items-start space-x-3">
                                    <div class="w-12 h-12 rounded-full bg-blue-400 flex items-center justify-center text-white font-bold overflow-hidden">
                                        @if($postagem->user && $postagem->user->cliente && $postagem->user->cliente->profile && $postagem->user->cliente->profile->photo)
                                            <img src="{{ asset('storage/' . $postagem->user->cliente->profile->photo) }}" 
                                                 alt="Foto de {{ $postagem->user->name }}"
                                                 class="w-12 h-12 object-cover rounded-full">
                                        @elseif($postagem->user)
                                            {{ strtoupper(collect(explode(' ', $postagem->user->name))->map(fn($n) => $n[0])->implode('')) }}
                                        @else
                                            U
                                        @endif
                                    </div>
                                    <div>
                                        <h3 class="font-semibold text-gray-800">
                                            @if($postagem->user)
                                                <a href="{{ route('perfil.public', $postagem->user->id) }}" class="text-blue-600 hover:underline">
                                                    {{ $postagem->user->name }}
                                                </a>
                                            @else
                                                Usuário
                                            @endif
                                        </h3>
                                        <p class="text-sm text-gray-500">
                                            {{ ucfirst($postagem->autor_tipo ?? '') }} • {{ $postagem->created_at->diffForHumans() }}
                                        </p>
                                    </div>
                                </div>
                                @if(auth()->check() && auth()->id() === $postagem->user_id)
                                    <form action="{{ route('postagens.destroy', $postagem) }}" method="POST" 
                                          onsubmit="return confirm('Tem certeza que deseja excluir esta postagem?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                            <h4 class="font-semibold text-lg text-gray-800 mb-2">{{ $postagem->titulo }}</h4>
                            <p class="text-gray-700 mb-4">{{ $postagem->descricao }}</p>
                            @if($postagem->imagem)
                                <div class="mb-4">
                                    <img src="{{ asset('storage/' . $postagem->imagem) }}" 
                                         alt="Imagem da postagem" 
                                         class="w-full max-h-64 object-cover rounded-lg border border-gray-200 cursor-pointer"
                                         onclick="openImageModal('{{ asset('storage/' . $postagem->imagem) }}')">
                                </div>
                            @endif
                            <div class="flex items-center justify-between pt-3 border-t border-gray-200">
                                <div class="flex space-x-6">
                                    <button class="flex items-center text-gray-500 hover:text-blue-500 text-sm">
                                        <i class="far fa-thumbs-up mr-2"></i> Curtir
                                    </button>
                                    <button class="flex items-center text-gray-500 hover:text-blue-500 text-sm">
                                        <i class="far fa-comment mr-2"></i> Comentar
                                    </button>
                                    <button class="flex items-center text-gray-500 hover:text-blue-500 text-sm">
                                        <i class="fas fa-share mr-2"></i> Compartilhar
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <p class="text-gray-400">Nenhuma postagem encontrada.</p>
                @endif
            </div>
        </div>
    @endif
    </div>
</div>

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
