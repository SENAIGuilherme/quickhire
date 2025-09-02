@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Comentário AJAX
    document.querySelectorAll('.comentario-form').forEach(function(form) {
        form.addEventListener('submit', async function(e) {
            e.preventDefault();
            const postagemId = form.getAttribute('data-postagem-id');
            const input = form.querySelector('.comentario-input');
            const comentario = input.value.trim();
            if (!comentario) return;
            const btn = form.querySelector('button[type="submit"]');
            btn.disabled = true;
            try {
                const response = await fetch(`/postagens/${postagemId}/comentario`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ comentario })
                });
                let data = null;
                let errorText = '';
                if (response.headers.get('content-type')?.includes('application/json')) {
                    data = await response.json();
                } else {
                    errorText = await response.text();
                }
                if (!response.ok) {
                    let msg = `Erro ao comentar. Código: ${response.status}`;
                    if (data && data.message) msg += `\n${data.message}`;
                    if (errorText) msg += `\n${errorText}`;
                    throw new Error(msg);
                }
                if (data && data.status === 'ok') {
                    // Adiciona o novo comentário no topo da lista
                    const comentariosList = document.getElementById('comentarios-list-' + postagemId);
                    if (comentariosList) {
                        comentariosList.insertAdjacentHTML('afterbegin', data.comentario_html);
                        // Limita a 3 comentários visíveis
                        const comentarios = comentariosList.querySelectorAll('.comentario-item');
                        if (comentarios.length > 3) {
                            for (let i = 3; i < comentarios.length; i++) {
                                comentarios[i].remove();
                            }
                        }
                    }
                    // Atualiza contador de comentários
                    const commentCountSpan = form.closest('.flex-col').querySelector('.fa-comment').nextSibling;
                    if (commentCountSpan) {
                        commentCountSpan.textContent = ` ${data.comentarios_count} Comentário${data.comentarios_count == 1 ? '' : 's'}`;
                    }
                    input.value = '';
                } else {
                    throw new Error('Resposta inesperada do servidor.');
                }
            } catch (err) {
                alert(err.message);
            } finally {
                btn.disabled = false;
            }
        });
    });
    // Exclusão de comentário
    document.addEventListener('click', async function(e) {
        if (e.target.closest('.btn-excluir-comentario')) {
            const btn = e.target.closest('.btn-excluir-comentario');
            const comentarioId = btn.getAttribute('data-comentario-id');
            // Exclusão direta, sem confirmação
            btn.disabled = true;
            try {
                const response = await fetch(`/comentarios/${comentarioId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                    },
                });
                let data = null;
                let errorText = '';
                if (response.headers.get('content-type')?.includes('application/json')) {
                    data = await response.json();
                } else {
                    errorText = await response.text();
                }
                if (!response.ok || !data || data.status !== 'ok') {
                    let msg = `Erro ao excluir comentário.`;
                    if (data && data.message) msg += `\n${data.message}`;
                    if (errorText) msg += `\n${errorText}`;
                    throw new Error(msg);
                }
                // Remove do DOM
                const comentarioDiv = btn.closest('.comentario-item');
                if (comentarioDiv) comentarioDiv.remove();
                // Atualiza contador de comentários
                // Procura o contador mais próximo subindo na hierarquia
                let parent = btn.closest('.flex-col');
                if (!parent) parent = btn.closest('.bg-white');
                if (parent) {
                    const commentCountSpan = parent.querySelector('.fa-comment').nextSibling;
                    if (commentCountSpan) {
                        commentCountSpan.textContent = ` ${data.comentarios_count} Comentário${data.comentarios_count == 1 ? '' : 's'}`;
                    }
                }
            } catch (err) {
                alert(err.message);
            } finally {
                btn.disabled = false;
            }
        }
    });
});
</script>
@endpush
@extends('layouts.app-home')
@section('title', 'QuickHire - Home')
@section('content')
    <!-- Overlay para o menu lateral -->
    <div id="menuOverlay" class="menu-overlay"></div>

    <!-- Hamburger Menu Lateral (Sidebar) -->
    <div id="hamburgerMenu"
        class="hamburger-menu fixed top-0 left-0 h-full w-64 bg-white shadow-lg z-50">
        <div class="p-4 border-b border-gray-200 flex justify-between items-center bg-blue-500 text-white">
            <h2 class="text-xl font-semibold">Menu QuickHire</h2>
            <button id="closeMenu" class="focus:outline-none">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <nav class="p-4">
            <div class="mb-6">
                <h3 class="text-blue-500 font-semibold mb-2 uppercase text-sm">Navegação</h3>
                <ul>
                    <li class="mb-2">
                        <a href="{{ route('home') }}"
                            class="flex items-center p-2 rounded hover:bg-blue-50 text-gray-700 hover:text-blue-600">
                            <i class="fas fa-home mr-3 text-blue-400"></i>
                            Início
                        </a>
                    </li>
                    @if(auth()->check() && auth()->user()->contratante)
                        <li class="mb-2">
                            <a href="{{ route('vagas.index') }}"
                                class="flex items-center p-2 rounded hover:bg-blue-50 text-gray-700 hover:text-blue-600">
                                <i class="fas fa-briefcase mr-3 text-blue-400"></i>
                                Minhas Vagas
                            </a>
                        </li>
                    @endif
                    <li class="mb-2">
                        <a href="{{ route('notificacoes.index') }}"
                            class="flex items-center p-2 rounded hover:bg-blue-50 text-gray-700 hover:text-blue-600">
                            <i class="fas fa-bell mr-3 text-blue-400"></i>
                            Notificações
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="{{ route('profile') }}"
                            class="flex items-center p-2 rounded hover:bg-blue-50 text-gray-700 hover:text-blue-600">
                            <i class="fas fa-user mr-3 text-blue-400"></i>
                            Perfil
                        </a>
                    </li>
                </ul>
            </div>
            
            <div class="mb-6">
                <h3 class="text-blue-500 font-semibold mb-2 uppercase text-sm">Gerenciamento</h3>
                <ul>
                    <li class="mb-2">
                        <a href="#"
                            class="flex items-center p-2 rounded hover:bg-blue-50 text-gray-700 hover:text-blue-600">
                            <i class="fas fa-tasks mr-3 text-blue-400"></i>
                            Gerenciamento de Vagas
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="#"
                            class="flex items-center p-2 rounded hover:bg-blue-50 text-gray-700 hover:text-blue-600">
                            <i class="fas fa-chart-line mr-3 text-blue-400"></i>
                            Gerar Relatórios
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="#"
                            class="flex items-center p-2 rounded hover:bg-blue-50 text-gray-700 hover:text-blue-600">
                            <i class="fas fa-spinner mr-3 text-blue-400"></i>
                            Andamento das Vagas
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="#"
                            class="flex items-center p-2 rounded hover:bg-blue-50 text-gray-700 hover:text-blue-600">
                            <i class="fas fa-users mr-3 text-blue-400"></i>
                            Candidatos
                        </a>
                    </li>
                </ul>
            </div>

            <div class="mb-6">
                <h3 class="text-blue-500 font-semibold mb-2 uppercase text-sm">Ferramentas</h3>
                <ul>
                    <li class="mb-2">
                        <a href="#"
                            class="flex items-center p-2 rounded hover:bg-blue-50 text-gray-700 hover:text-blue-600">
                            <i class="fas fa-robot mr-3 text-blue-400"></i>
                            Assistente de IA
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="#"
                            class="flex items-center p-2 rounded hover:bg-blue-50 text-gray-700 hover:text-blue-600">
                            <i class="fas fa-filter mr-3 text-blue-400"></i>
                            Filtros Inteligentes
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="#"
                            class="flex items-center p-2 rounded hover:bg-blue-50 text-gray-700 hover:text-blue-600">
                            <i class="fas fa-envelope mr-3 text-blue-400"></i>
                            Comunicação
                        </a>
                    </li>
                </ul>
            </div>

            <div>
                <h3 class="text-blue-500 font-semibold mb-2 uppercase text-sm">Configurações</h3>
                <ul>
                    <li class="mb-2">
                        <a href="#"
                            class="flex items-center p-2 rounded hover:bg-blue-50 text-gray-700 hover:text-blue-600">
                            <i class="fas fa-cog mr-3 text-blue-400"></i>
                            Configurações
                        </a>
                    </li>
                    <li class="mb-2">
                        <button id="darkModeToggleSidebar" class="w-full flex items-center p-2 rounded hover:bg-blue-50 text-gray-700 hover:text-blue-600 focus:outline-none">
                            <i class="fas fa-moon mr-3 text-blue-400"></i>
                            <span id="darkModeTextSidebar">Modo Escuro</span>
                        </button>
                    </li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}" class="block">
                            @csrf
                            <button type="submit"
                                class="w-full flex items-center p-2 rounded hover:bg-blue-50 text-gray-700 hover:text-blue-600">
                                <i class="fas fa-sign-out-alt mr-3 text-blue-400"></i>
                                Sair
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </nav>
    </div>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-6 flex flex-col md:flex-row gap-6">
        <!-- Left Sidebar -->
        <aside class="w-full md:w-1/4 space-y-6">
            <!-- Profile Card -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex flex-col items-center">
                    <div
                        class="w-24 h-24 rounded-full bg-blue-400 flex items-center justify-center text-white text-3xl font-bold mb-4 overflow-hidden">
                        @if (isset($profile) && $profile && $profile->photo)
                            <img src="{{ asset('storage/' . $profile->photo) }}" alt="Foto de perfil"
                                class="w-24 h-24 object-cover rounded-full">
                        @elseif(isset($user) && $user)
                            {{ strtoupper(collect(explode(' ', $user->name))->map(fn($n) => $n[0])->implode('')) }}
                        @else
                            RH
                        @endif
                    </div>
                    <h2 class="text-xl font-semibold text-gray-800">
                        @if (isset($user) && $user)
                            {{ $user->name }}
                        @else
                            Recursos Humanos
                        @endif
                    </h2>
                    <p class="text-gray-500 text-sm text-center mb-2">
                        @if (isset($user) && $user && $cliente)
                            @if($cliente->candidato)
                                Candidato | 
                                @if($cliente->candidato->is_contratado)
                                    <span class="text-green-600 font-medium">Contratado</span>
                                @else
                                    <span class="text-blue-600 font-medium">Livre</span>
                                @endif
                            @elseif($cliente->contratante)
                                Contratante | {{ $cliente->contratante->company ?? 'Empresa não informada' }}
                            @else
                                Usuário
                            @endif
                        @else
                            Empresa XYZ
                        @endif
                    </p>
                    @if (isset($user) && $user && $cliente)
                        <p class="text-gray-400 text-xs">
                            @if($cliente->candidato)
                                @if($cliente->candidato->skills && is_array($cliente->candidato->skills))
                                    {{ count($cliente->candidato->skills) }} competências
                                @else
                                    0 competências
                                @endif
                            @elseif($cliente->contratante)
                                {{ $cliente->contratante->department ?? 'Departamento não informado' }}
                            @endif
                        </p>
                    @endif
                    <div class="w-full border-t border-gray-200 my-4"></div>
                    <div class="w-full">
                        @if (isset($user) && $user && $cliente && isset($stats))
                            @if($cliente->candidato)
                                <!-- Estatísticas para candidatos -->
                                <div class="flex justify-between text-sm mb-1">
                                    <span class="text-gray-500">Conexões</span>
                                    <span class="font-semibold text-blue-500">{{ $stats['conexoes'] ?? 0 }}</span>
                                </div>
                                <div class="flex justify-between text-sm mb-1">
                                    <span class="text-gray-500">Vagas aplicadas</span>
                                    <span class="font-semibold text-blue-500">{{ $stats['vagas_aplicadas'] ?? 0 }}</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-500">Postagens</span>
                                    <span class="font-semibold text-blue-500">{{ $stats['postagens'] ?? 0 }}</span>
                                </div>
                            @elseif($cliente->contratante)
                                <!-- Estatísticas para contratantes -->
                                <div class="flex justify-between text-sm mb-1">
                                    <span class="text-gray-500">Vagas postadas</span>
                                    <span class="font-semibold text-blue-500">{{ $stats['vagas_postadas'] ?? 0 }}</span>
                                </div>
                                <div class="flex justify-between text-sm mb-1">
                                    <span class="text-gray-500">Candidatos aplicados</span>
                                    <span class="font-semibold text-blue-500">{{ $stats['candidatos_aplicados'] ?? 0 }}</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-500">Postagens</span>
                                    <span class="font-semibold text-blue-500">{{ $stats['postagens'] ?? 0 }}</span>
                                </div>
                            @endif
                        @else
                            <!-- Dados padrão quando não há usuário logado -->
                            <div class="flex justify-between text-sm mb-1">
                                <span class="text-gray-500">Vagas abertas</span>
                                <span class="font-semibold text-blue-500">12</span>
                            </div>
                            <div class="flex justify-between text-sm mb-1">
                                <span class="text-gray-500">Candidatos</span>
                                <span class="font-semibold text-blue-500">84</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500">Contratações</span>
                                <span class="font-semibold text-blue-500">5</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Feed -->
        <section class="w-full md:w-2/4 space-y-6">
            <!-- Mensagens de sucesso/erro -->
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Create Post -->
            <div class="bg-white rounded-lg shadow p-6">
                <form action="{{ route('postagens.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="flex items-start space-x-3 mb-4">
                        <div
                            class="w-10 h-10 rounded-full bg-blue-400 flex items-center justify-center text-white font-bold overflow-hidden">
                            @if (isset($profile) && $profile && $profile->photo)
                                <img src="{{ asset('storage/' . $profile->photo) }}" alt="Foto de perfil"
                                    class="w-10 h-10 object-cover rounded-full">
                            @elseif(isset($user) && $user)
                                {{ strtoupper(collect(explode(' ', $user->name))->map(fn($n) => $n[0])->implode('')) }}
                            @else
                                RH
                            @endif
                        </div>
                        <div class="flex-grow">
                            <input type="text" name="titulo" placeholder="Título da postagem..." 
                                class="w-full border border-gray-300 rounded-lg p-3 mb-3 focus:outline-none focus:ring-2 focus:ring-blue-300 focus:border-transparent"
                                required>
                            <textarea name="descricao" placeholder="Compartilhe uma atualização..."
                                class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-300 focus:border-transparent"
                                rows="3" required></textarea>
                            <!-- Preview da imagem -->
                            <div id="image-preview" class="hidden mt-3">
                                <img id="preview-img" src="" alt="Preview" class="max-w-full h-48 object-cover rounded-lg border border-gray-300">
                                <button type="button" id="remove-image" class="mt-2 text-red-500 hover:text-red-700 text-sm">
                                    <i class="fas fa-times mr-1"></i> Remover imagem
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="flex justify-between items-center pt-3 border-t border-gray-200">
                        <div class="flex space-x-4">
                            <label for="imagem" class="flex items-center text-gray-500 hover:text-blue-500 text-sm cursor-pointer">
                                <i class="fas fa-image mr-2 text-green-400"></i> Foto
                                <input type="file" id="imagem" name="imagem" accept="image/*" class="hidden">
                            </label>
                        </div>
                        <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg font-medium">
                            Publicar
                        </button>
                    </div>
                </form>
            </div>

            <!-- Posts Feed -->
            @if($postagens && $postagens->count() > 0)
                @foreach($postagens as $postagem)
                    <div class="bg-white rounded-lg shadow p-6">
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
                                            @if(auth()->check() && auth()->id() === $postagem->user->id)
                                                <a href="{{ route('profile') }}" class="text-blue-600 hover:underline">
                                                    {{ $postagem->user->name }}
                                                </a>
                                            @else
                                                <a href="{{ route('perfil.public', $postagem->user->id) }}" class="text-blue-600 hover:underline">
                                                    {{ $postagem->user->name }}
                                                </a>
                                            @endif
                                        @else
                                            Usuário
                                        @endif
                                    </h3>
                                    <p class="text-sm text-gray-500">
                                        {{ ucfirst($postagem->autor_tipo) }} • {{ $postagem->created_at->diffForHumans() }}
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
                                     class="w-full max-h-96 object-cover rounded-lg border border-gray-200 cursor-pointer"
                                     onclick="openImageModal('{{ asset('storage/' . $postagem->imagem) }}')">
                            </div>
                        @endif
                        
                        <div class="flex flex-col gap-2 pt-3 border-t border-gray-200">
                            <div class="flex items-center space-x-6 mb-2">
                                @auth
                                    @php $curtiu = $postagem->likes->contains('user_id', auth()->id()); @endphp
                                    <button type="button"
                                        class="flex items-center text-gray-500 hover:text-blue-500 text-sm like-btn"
                                        data-postagem-id="{{ $postagem->id }}"
                                        data-curtiu="{{ $curtiu ? '1' : '0' }}"
                                        id="like-btn-{{ $postagem->id }}"
                                        >
                                        <i id="like-icon-{{ $postagem->id }}" class="{{ $curtiu ? 'fas' : 'far' }} fa-thumbs-up mr-2"></i>
                                        <span id="like-text-{{ $postagem->id }}">{{ $curtiu ? 'Descurtir' : 'Curtir' }}</span>
                                        (<span id="like-count-{{ $postagem->id }}">{{ $postagem->likes->count() }}</span>)
                                    </button>
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.like-btn').forEach(function(btn) {
        let isLoading = false;
        btn.addEventListener('click', async function(e) {
            e.preventDefault();
            if (isLoading) return;
            isLoading = true;
            btn.disabled = true;
            const postagemId = btn.getAttribute('data-postagem-id');
            try {
                const response = await fetch(`/postagens/${postagemId}/like`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                    },
                });
                let data = null;
                let errorText = '';
                if (response.headers.get('content-type')?.includes('application/json')) {
                    data = await response.json();
                } else {
                    errorText = await response.text();
                }
                if (!response.ok) {
                    let msg = `Erro ao curtir/descurtir. Código: ${response.status}`;
                    if (data && data.message) msg += `\n${data.message}`;
                    if (errorText) msg += `\n${errorText}`;
                    throw new Error(msg);
                }
                if (data && data.status === 'ok') {
                    document.getElementById('like-count-' + postagemId).textContent = data.likes_count;
                    const curtiu = data.action === 'liked';
                    document.getElementById('like-text-' + postagemId).textContent = curtiu ? 'Descurtir' : 'Curtir';
                    const icon = document.getElementById('like-icon-' + postagemId);
                    icon.classList.toggle('fas', curtiu);
                    icon.classList.toggle('far', !curtiu);
                    btn.setAttribute('data-curtiu', curtiu ? '1' : '0');
                } else {
                    throw new Error('Resposta inesperada do servidor.');
                }
            } catch (err) {
                alert(err.message);
            } finally {
                isLoading = false;
                btn.disabled = false;
            }
        });
    });
});
</script>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const imagemInput = document.getElementById('imagem');
    const imagePreview = document.getElementById('image-preview');
    const previewImg = document.getElementById('preview-img');
    const removeImageBtn = document.getElementById('remove-image');

    if (imagemInput && imagePreview && previewImg && removeImageBtn) {
        imagemInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    imagePreview.classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            }
        });

        removeImageBtn.addEventListener('click', function() {
            imagemInput.value = '';
            imagePreview.classList.add('hidden');
            previewImg.src = '';
        });
    }
});
</script>
@endpush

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
                                @else
                                    <span class="flex items-center text-gray-400 text-sm">
                                        <i class="far fa-thumbs-up mr-2"></i> {{ $postagem->likes->count() }}
                                    </span>
                                @endauth
                                <span class="flex items-center text-gray-500 text-sm">
                                    <i class="far fa-comment mr-2"></i> {{ $postagem->comentarios->count() }} Comentário{{ $postagem->comentarios->count() == 1 ? '' : 's' }}
                                </span>
                            </div>
                            <!-- Formulário de comentário -->
                            @auth
                            <form action="{{ route('postagens.comentario', $postagem) }}" method="POST" class="flex items-center gap-2 mb-2 comentario-form" data-postagem-id="{{ $postagem->id }}">
                                @csrf
                                <input type="text" name="comentario" class="flex-1 border border-gray-300 rounded px-3 py-1 text-sm focus:outline-none comentario-input" placeholder="Escreva um comentário..." required>
                                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm">Comentar</button>
                            </form>
                            @endauth
                            <!-- Lista de comentários -->
                            <div class="space-y-1 mt-1" id="comentarios-list-{{ $postagem->id }}">
                                @foreach($postagem->comentarios->sortByDesc('created_at')->take(3) as $comentario)
                                    @include('components.comentario-item', ['comentario' => $comentario])
                                @endforeach
                                @if($postagem->comentarios->count() > 3)
                                    <div class="text-xs text-blue-500">Exibindo os 3 comentários mais recentes...</div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="bg-white rounded-lg shadow p-6 text-center">
                    <i class="fas fa-newspaper text-gray-400 text-4xl mb-4"></i>
                    <h3 class="text-lg font-medium text-gray-600 mb-2">Nenhuma postagem ainda</h3>
                    <p class="text-gray-500">Seja o primeiro a compartilhar uma atualização!</p>
                </div>
            @endif

            <!-- Job Postings -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="p-4 border-b border-gray-200 bg-blue-500 text-white">
                    <h2 class="font-semibold flex items-center">
                        <i class="fas fa-briefcase mr-2"></i> Vagas em Destaque
                    </h2>
                </div>

                @if($vagas && $vagas->count() > 0)
                    @foreach($vagas as $vaga)
                        <div class="job-card p-6 {{ !$loop->last ? 'border-b border-gray-200' : '' }} hover:shadow-md transition duration-300">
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
                                    {{ $vaga->total_candidatos }} candidato{{ $vaga->total_candidatos == 1 ? '' : 's' }}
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
                    
                    <!-- Link para ver todas as vagas -->
                    <div class="p-4 text-center border-t border-gray-200">
                        <a href="{{ route('vagas.publicIndex') }}" class="text-blue-500 hover:text-blue-700 font-medium">
                            Ver todas as vagas disponíveis
                        </a>
                    </div>
                @else
                    <div class="p-6 text-center">
                        <i class="fas fa-briefcase text-gray-400 text-4xl mb-4"></i>
                        <h3 class="text-lg font-medium text-gray-600 mb-2">Nenhuma vaga disponível</h3>
                        <p class="text-gray-500 mb-4">Ainda não há vagas publicadas no momento.</p>
                        @if(auth()->check() && auth()->user()->cliente && auth()->user()->cliente->contratante)
                            <a href="{{ route('vagas.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded-lg transition duration-200">
                                <i class="fas fa-plus mr-2"></i> Publicar primeira vaga
                            </a>
                        @endif
                    </div>
                @endif
            </div>
        </section>

        <!-- Right Sidebar -->
        <aside class="w-full md:w-1/4 space-y-6">
            
        </aside>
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
@endsection
