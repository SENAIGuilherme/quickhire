@extends('layouts.app-home')
@section('title', 'QuickHire - Perfil')
@section('content')
    <!-- Hamburger Menu -->
    <div id="hamburgerMenu"
        class="hamburger-menu fixed top-0 left-0 h-full w-64 bg-white shadow-lg z-50 transform -translate-x-full">
        <div class="p-4 border-b border-gray-200 flex justify-between items-center bg-blue-500 text-white">
            <h2 class="text-xl font-semibold">Menu QuickHire</h2>
            <button id="closeMenu" class="focus:outline-none">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <nav class="p-4">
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
                        <button id="darkModeToggleMobile"
                            class="flex items-center p-2 rounded hover:bg-blue-50 text-gray-700 hover:text-blue-600 w-full text-left">
                            <i class="fas fa-moon mr-3 text-blue-400"></i>
                            <span id="darkModeTextMobile">Modo Escuro</span>
                        </button>
                    </li>
                    <li>
                        <a href="#"
                            class="flex items-center p-2 rounded hover:bg-blue-50 text-gray-700 hover:text-blue-600">
                            <i class="fas fa-sign-out-alt mr-3 text-blue-400"></i>
                            Sair
                        </a>
                    </li>
                </ul>
            </div>
        </nav>
    </div>

    <!-- Profile Content -->
    <main class="container mx-auto px-4 py-6">
        <!-- Mensagens de sucesso/erro -->
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4" role="alert">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white rounded-lg shadow overflow-hidden">
            <!-- Profile Header -->
            <div class="relative">
                <!-- Cover Photo -->
                <div class="h-48 bg-gradient-to-r from-blue-500 to-purple-600"></div>

                <!-- Profile Picture and Basic Info -->
                <div class="px-4 md:px-6 pb-6 relative">
                    <!-- Mobile Layout -->
                    <div class="md:hidden">
                        <!-- Profile Picture - Centralized on mobile -->
                        <div class="flex justify-center -mt-16 mb-4">
                            <div
                                class="w-32 h-32 rounded-full border-4 border-white bg-white shadow-md overflow-hidden flex items-center justify-center">
                                @if ($profile && $profile->photo)
                                    <img src="{{ asset('storage/' . $profile->photo) }}" alt="Foto de perfil"
                                        class="w-32 h-32 object-cover rounded-full">
                                @else
                                    <span class="text-4xl text-blue-500 font-bold">
                                        {{ strtoupper(collect(explode(' ', $user->name))->map(fn($n) => $n[0])->implode('')) }}
                                    </span>
                                @endif
                            </div>
                        </div>
                        
                        <!-- User Info - Centralized on mobile -->
                        <div class="text-center mb-4">
                            <h1 class="text-xl md:text-2xl font-bold text-gray-800">{{ $user->name }}</h1>
                            <p class="text-sm md:text-base text-gray-600 px-2">{{ $user->role ?? 'Cargo não informado' }} na
                                {{ $user->company ?? 'Empresa não informada' }}</p>
                            <div class="flex items-center justify-center mt-2 text-sm text-gray-500">
                                <i class="fas fa-map-marker-alt mr-1"></i>
                                {{ $user->cliente->city ?? 'Cidade não informada' }}
                            </div>
                        </div>
                        
                        <!-- Action Buttons - Stacked on mobile -->
                        <div class="flex flex-col space-y-2">
                            @if (isset($cliente->candidato))
                                <form
                                    action="{{ $cliente->candidato->is_contratado ? route('perfil.desmarcar_contratado', $user->id) : route('perfil.marcar_contratado', $user->id) }}"
                                    method="POST">
                                    @csrf
                                    @if (!$cliente->candidato->is_contratado)
                                        <button type="submit"
                                            class="w-full bg-green-500 hover:bg-green-600 text-white px-4 py-3 rounded-lg flex items-center justify-center text-sm">
                                            <i class="fas fa-check mr-2"></i> Marcar como Contratado
                                        </button>
                                    @else
                                        <button type="submit"
                                            class="w-full px-4 py-3 rounded-lg bg-green-100 text-green-800 font-semibold flex items-center justify-center border border-green-400 hover:bg-green-200 text-sm">
                                            <i class="fas fa-briefcase mr-2"></i> Candidato Contratado
                                        </button>
                                    @endif
                                </form>
                            @endif
                            <a href="{{ route('profile.edit', ['redirect_to' => url()->current()]) }}"
                                class="w-full bg-blue-500 hover:bg-blue-600 text-white px-4 py-3 rounded-lg flex items-center justify-center text-sm">
                                <i class="fas fa-pencil-alt mr-2"></i> Editar Perfil
                            </a>
                        </div>
                    </div>

                    <!-- Desktop Layout -->
                    <div class="hidden md:flex items-end -mt-16">
                        <div
                            class="w-32 h-32 rounded-full border-4 border-white bg-white shadow-md overflow-hidden flex items-center justify-center">
                            @if ($profile && $profile->photo)
                                <img src="{{ asset('storage/' . $profile->photo) }}" alt="Foto de perfil"
                                    class="w-32 h-32 object-cover rounded-full">
                            @else
                                <span class="text-4xl text-blue-500 font-bold">
                                    {{ strtoupper(collect(explode(' ', $user->name))->map(fn($n) => $n[0])->implode('')) }}
                                </span>
                            @endif
                        </div>
                        <div class="ml-6 mb-4">
                            <h1 class="text-2xl font-bold text-gray-800">{{ $user->name }}</h1>
                            <p class="text-gray-600">{{ $user->role ?? 'Cargo não informado' }} na
                                {{ $user->company ?? 'Empresa não informada' }}</p>
                            <div class="flex items-center mt-2 text-sm text-gray-500">
                                <i class="fas fa-map-marker-alt mr-1"></i>
                                {{ $user->cliente->city ?? 'Cidade não informada' }}
                            </div>
                        </div>
                        <div class="ml-auto flex items-center gap-2">
                            @if (isset($cliente->candidato))
                                <form
                                    action="{{ $cliente->candidato->is_contratado ? route('perfil.desmarcar_contratado', $user->id) : route('perfil.marcar_contratado', $user->id) }}"
                                    method="POST" style="display:inline-block;">
                                    @csrf
                                    @if (!$cliente->candidato->is_contratado)
                                        <button type="submit"
                                            class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg flex items-center">
                                            <i class="fas fa-check mr-2"></i> Marcar como Contratado
                                        </button>
                                    @else
                                        <button type="submit"
                                            class="px-4 py-2 rounded-lg bg-green-100 text-green-800 font-semibold flex items-center border border-green-400 hover:bg-green-200">
                                            <i class="fas fa-briefcase mr-2"></i> Candidato Contratado
                                        </button>
                                    @endif
                                </form>
                            @endif
                            <a href="{{ route('profile.edit', ['redirect_to' => url()->current()]) }}"
                                class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg flex items-center">
                                <i class="fas fa-pencil-alt mr-2"></i> Editar Perfil
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Profile Details -->
            <div class="px-4 md:px-6 pb-6 grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Left Column - About -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-lg shadow-sm p-4 md:p-6 mb-6">
                        <div class="flex justify-between items-center mb-4">
                            <h2 class="text-lg md:text-xl font-semibold text-gray-800">Sobre</h2>
                            <button class="text-blue-500 hover:text-blue-700">
                                <i class="fas fa-pencil-alt"></i>
                            </button>
                        </div>
                        <p class="text-gray-700 mb-4 text-sm md:text-base">
                            {{ $profile->about ?? 'Nenhuma informação sobre você cadastrada.' }}
                        </p>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">Email</h3>
                                <p class="text-gray-800 text-sm md:text-base break-words">{{ $user->email }}</p>
                            </div>
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">Telefone</h3>
                                <p class="text-gray-800 text-sm md:text-base">{{ $cliente->phone ?? 'Não informado' }}</p>
                            </div>
                            @if ($cliente && $cliente->contratante)
                                <!-- Campos específicos para contratantes -->
                                <div>
                                    <h3 class="text-sm font-medium text-gray-500">Departamento</h3>
                                    <p class="text-gray-800 text-sm md:text-base">
                                        {{ $cliente->contratante->department ?? 'Não informado' }}
                                    </p>
                                </div>
                                <div>
                                    <h3 class="text-sm font-medium text-gray-500">Cargo</h3>
                                    <p class="text-gray-800 text-sm md:text-base">
                                        {{ $cliente->contratante->role ?? 'Não informado' }}
                                    </p>
                                </div>
                                <div class="col-span-1 md:col-span-2">
                                    <h3 class="text-sm font-medium text-gray-500">Empresa</h3>
                                    <p class="text-gray-800 text-sm md:text-base break-words">
                                        {{ $cliente->contratante->company ?? 'Não informado' }}
                                    </p>
                                </div>
                                <div class="col-span-1 md:col-span-2">
                                    <h3 class="text-sm font-medium text-gray-500">CNPJ</h3>
                                    <p class="text-gray-800 text-sm md:text-base">
                                        {{ $cliente->contratante->cnpj ?? 'Não informado' }}
                                    </p>
                                </div>
                            @elseif($cliente && $cliente->candidato)
                                <!-- Campos específicos para candidatos -->
                                <div class="col-span-1 md:col-span-2">
                                    <h3 class="text-sm font-medium text-gray-500">Status</h3>
                                    <p class="text-gray-800">
                                        @if ($cliente->candidato->is_contratado)
                                            <span
                                                class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                <i class="fas fa-briefcase mr-1"></i> Contratado
                                            </span>
                                        @else
                                            <span
                                                class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                <i class="fas fa-search mr-1"></i> Procurando oportunidades
                                            </span>
                                        @endif
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Create Post -->
                    <div class="bg-white rounded-lg shadow-sm p-4 md:p-6 mb-6">
                        <form action="{{ route('postagens.store') }}" method="POST">
                            @csrf
                            <div class="flex items-start space-x-3 mb-4">
                                <div
                                    class="w-10 h-10 rounded-full bg-blue-400 flex items-center justify-center text-white font-bold overflow-hidden flex-shrink-0">
                                    @if ($profile && $profile->photo)
                                        <img src="{{ asset('storage/' . $profile->photo) }}" alt="Foto de perfil"
                                            class="w-10 h-10 object-cover rounded-full">
                                    @else
                                        {{ strtoupper(collect(explode(' ', $user->name))->map(fn($n) => $n[0])->implode('')) }}
                                    @endif
                                </div>
                                <div class="flex-grow min-w-0">
                                    <input type="text" name="titulo" placeholder="Título da postagem..."
                                        class="w-full border border-gray-300 rounded-lg p-3 mb-3 focus:outline-none focus:ring-2 focus:ring-blue-300 focus:border-transparent text-sm md:text-base"
                                        required>
                                    <textarea name="descricao" placeholder="Compartilhe uma atualização..."
                                        class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-300 focus:border-transparent text-sm md:text-base"
                                        rows="3" required></textarea>
                                </div>
                            </div>
                            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center pt-3 border-t border-gray-200 space-y-3 sm:space-y-0">
                                <div class="flex space-x-4">
                                    <button type="button"
                                        class="flex items-center text-gray-500 hover:text-blue-500 text-sm">
                                        <i class="fas fa-image mr-2 text-green-400"></i> Foto
                                    </button>
                                </div>
                                <button type="submit"
                                    class="w-full sm:w-auto bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg text-sm font-medium">
                                    Publicar
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Posts Feed -->
                    <div class="bg-white rounded-lg shadow-sm p-4 md:p-6 mb-6">
                        <h2 class="text-lg md:text-xl font-semibold text-gray-800 mb-4">Publicações</h2>

                        @if ($postagens && $postagens->count() > 0)
                            @foreach ($postagens as $postagem)
                                <div class="border-b border-gray-200 pb-4 mb-4 last:border-b-0 last:mb-0">
                                    <div class="flex items-start space-x-3">
                                        <div
                                            class="w-10 h-10 rounded-full bg-blue-400 flex items-center justify-center text-white font-bold overflow-hidden flex-shrink-0">
                                            @if ($postagem->autor_foto)
                                                <img src="{{ $postagem->autor_foto }}" alt="Foto de perfil"
                                                    class="w-10 h-10 object-cover rounded-full">
                                            @else
                                                {{ $postagem->autor_iniciais }}
                                            @endif
                                        </div>
                                        <div class="flex-grow min-w-0">
                                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-2">
                                                <div class="mb-2 sm:mb-0">
                                                    <h3 class="font-medium text-gray-800 text-sm md:text-base">{{ $postagem->autor_nome }}</h3>
                                                    <p class="text-xs text-gray-500">{{ $postagem->data_formatada }}</p>
                                                </div>
                                                @if ($postagem->user_id === auth()->id())
                                                    <div class="flex space-x-2">
                                                        <form action="{{ route('postagens.destroy', $postagem) }}"
                                                            method="POST" class="inline"
                                                            onsubmit="return confirm('Tem certeza que deseja excluir esta postagem?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit"
                                                                class="text-gray-400 hover:text-red-500">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                @endif
                                            </div>
                                            <h4 class="font-semibold text-gray-900 mt-2 text-sm md:text-base break-words">{{ $postagem->titulo }}</h4>
                                            <p class="text-gray-700 mt-1 text-sm md:text-base break-words">{{ $postagem->descricao }}</p>
                                            @if ($postagem->imagem)
                                                <div class="mt-3">
                                                    <img src="{{ asset('storage/' . $postagem->imagem) }}"
                                                        alt="Imagem da postagem"
                                                        class="w-full max-h-48 object-cover rounded-lg border border-gray-200 cursor-pointer"
                                                        onclick="openImageModal('{{ asset('storage/' . $postagem->imagem) }}')">
                                                </div>
                                            @endif
                                            <div class="flex flex-wrap gap-4 mt-3 text-sm text-gray-500">
                                                <button class="hover:text-blue-500 flex items-center">
                                                    <i class="far fa-heart mr-1"></i> Curtir
                                                </button>
                                                <button class="hover:text-blue-500 flex items-center">
                                                    <i class="far fa-comment mr-1"></i> Comentar
                                                </button>
                                                <button class="hover:text-blue-500 flex items-center">
                                                    <i class="fas fa-share mr-1"></i> Compartilhar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="text-center py-8">
                                <i class="fas fa-comments text-gray-300 text-4xl mb-4"></i>
                                <p class="text-gray-500">Nenhuma postagem ainda. Seja o primeiro a compartilhar algo!</p>
                            </div>
                        @endif
                    </div>

                </div>

                <!-- Right Column - Connections -->
                <div class="order-first lg:order-last">
                    <div class="bg-white rounded-lg shadow-sm p-4 md:p-6 mb-6">
                        <div class="flex justify-between items-center mb-4">
                            <h2 class="text-lg md:text-xl font-semibold text-gray-800">Conexões</h2>
                            <span
                                class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">{{ auth()->user()->allAmigos()->count() }}</span>
                        </div>
                        <div class="space-y-4">
                            @forelse(auth()->user()->allAmigos() as $conexao)
                                <a href="{{ route('perfil.public', $conexao->id) }}"
                                    class="flex items-center hover:bg-gray-100 rounded transition-colors p-1">
                                    <div
                                        class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-500 mr-3 overflow-hidden flex-shrink-0">
                                        @php
                                            $iniciais = collect(explode(' ', $conexao->name))
                                                ->map(fn($n) => $n[0])
                                                ->implode('');
                                            $foto =
                                                $conexao->cliente &&
                                                $conexao->cliente->profile &&
                                                $conexao->cliente->profile->photo
                                                    ? asset('storage/' . $conexao->cliente->profile->photo)
                                                    : null;
                                        @endphp
                                        @if ($foto)
                                            <img src="{{ $foto }}" alt="Foto de perfil"
                                                class="w-10 h-10 object-cover rounded-full">
                                        @else
                                            <span class="text-sm">{{ strtoupper($iniciais) }}</span>
                                        @endif
                                    </div>
                                    <div class="min-w-0 flex-grow">
                                        <h3 class="font-medium text-gray-800 underline text-sm md:text-base truncate">{{ $conexao->name }}</h3>
                                        <p class="text-xs text-gray-500 truncate">{{ $conexao->email }}</p>
                                    </div>
                                </a>
                            @empty
                                <div class="text-center py-4 text-gray-500 text-sm">Nenhuma conexão ainda.</div>
                            @endforelse
                        </div>
                        <a href="{{ route('amizade.todas') }}"
                            class="w-full mt-4 text-blue-500 hover:text-blue-700 text-sm font-medium text-center block">
                            Ver todas as conexões
                        </a>
                    </div>

                    @if ($cliente && $cliente->candidato)
                        <!-- Skills (apenas para candidatos) -->
                        <div class="bg-white rounded-lg shadow-sm p-4 md:p-6">
                            <div class="flex justify-between items-center mb-4">
                                <h2 class="text-lg md:text-xl font-semibold text-gray-800">Competências</h2>
                                <button id="editSkillsBtn" type="button"
                                    class="text-blue-500 hover:text-blue-700 focus:outline-none">
                                    <i class="fas fa-pencil-alt"></i>
                                </button>
                            </div>
                            <form method="POST" action="{{ route('profile.skills.update') }}"
                                class="mb-2 flex flex-wrap gap-2 items-center">
                                @csrf
                                @php
                                    $candidatoSkills = $cliente->candidato->skills ?? [];
                                @endphp
                                @if (is_array($candidatoSkills) && count($candidatoSkills) > 0)
                                    @foreach ($candidatoSkills as $i => $skill)
                                        <span
                                            class="bg-blue-50 text-blue-600 px-3 py-1 rounded-full text-xs font-medium flex items-center">
                                            <span class="break-words">{{ $skill }}</span>
                                            <button type="submit" name="skills[]" value="{{ $i }}"
                                                class="ml-2 text-red-500 hover:text-red-700 text-xs font-bold"
                                                title="Remover"
                                                onclick="event.preventDefault(); this.closest('form').removeSkill({{ $i }});">&times;</button>
                                        </span>
                                    @endforeach
                                @else
                                    <span class="text-gray-400 text-xs">Nenhuma competência cadastrada.</span>
                                @endif
                                <input type="hidden" name="skills" id="skillsInput"
                                    value="{{ is_array($candidatoSkills) ? implode(',', $candidatoSkills) : '' }}">
                            </form>
                            <form id="addSkillForm" method="POST" action="{{ route('profile.skills.update') }}"
                                class="flex flex-col sm:flex-row gap-2 mt-2" style="display:none;">
                                @csrf
                                <input type="text" name="new_skill" class="border rounded px-2 py-1 text-xs flex-grow"
                                    placeholder="Adicionar nova competência">
                                <input type="hidden" name="skills" id="skillsInputAdd"
                                    value="{{ is_array($candidatoSkills) ? implode(',', $candidatoSkills) : '' }}">
                                <button type="submit"
                                    class="bg-blue-500 text-white px-3 py-1 rounded text-xs font-medium hover:bg-blue-600 w-full sm:w-auto">Adicionar</button>
                            </form>
                            <script>
                                // Função JS para remover skill do array e submeter o form
                                HTMLFormElement.prototype.removeSkill = function(idx) {
                                    let skills = this.querySelector('#skillsInput').value.split(',').filter(Boolean);
                                    skills.splice(idx, 1);
                                    this.querySelector('#skillsInput').value = skills.join(',');
                                    this.submit();
                                }
                                // Mostrar/ocultar formulário de adicionar skill
                                document.addEventListener('DOMContentLoaded', function() {
                                    const btn = document.getElementById('editSkillsBtn');
                                    const form = document.getElementById('addSkillForm');
                                    if (btn && form) {
                                        btn.addEventListener('click', function() {
                                            form.style.display = form.style.display === 'none' ? 'flex' : 'none';
                                            if (form.style.display === 'flex') {
                                                form.querySelector('input[name=new_skill]').focus();
                                            }
                                        });
                                    }
                                });
                            </script>
                        </div>
                    @endif
                </div>

                <!-- Vagas Candidatadas (apenas para candidatos) -->
                @if ($cliente && $cliente->candidato)
                    <div class="bg-white rounded-lg shadow-sm p-4 md:p-6 mb-6 lg:col-span-3">
                        <h2 class="text-lg md:text-xl font-semibold text-gray-800 mb-4">Vagas que me candidatei</h2>
                        @if (isset($vagasCandidatadas) && $vagasCandidatadas->count() > 0)
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                @foreach ($vagasCandidatadas as $vaga)
                                    <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                                        <div class="mb-3">
                                            <h3 class="font-semibold text-gray-900 text-base md:text-lg break-words mb-2">{{ $vaga->titulo }}</h3>
                                            <div class="space-y-1 text-sm text-gray-600">
                                                @if ($vaga->empresa)
                                                    <div class="flex items-start">
                                                        <i class="fas fa-building mr-2 mt-0.5 flex-shrink-0"></i>
                                                        <span class="break-words">{{ $vaga->empresa }}</span>
                                                    </div>
                                                @endif
                                                @if ($vaga->localizacao)
                                                    <div class="flex items-start">
                                                        <i class="fas fa-map-marker-alt mr-2 mt-0.5 flex-shrink-0"></i>
                                                        <span class="break-words">{{ $vaga->localizacao }}</span>
                                                    </div>
                                                @endif
                                                @if ($vaga->nivel)
                                                    <div class="flex items-start">
                                                        <i class="fas fa-layer-group mr-2 mt-0.5 flex-shrink-0"></i>
                                                        <span class="break-words">{{ $vaga->nivel }}</span>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                        <a href="{{ route('vagas.show', $vaga) }}"
                                            class="inline-block w-full text-center bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded text-sm font-medium transition-colors">
                                            Ver detalhes
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8">
                                <i class="fas fa-briefcase text-gray-300 text-4xl mb-4"></i>
                                <p class="text-gray-500 text-sm md:text-base">Você ainda não se candidatou a nenhuma vaga.</p>
                            </div>
                        @endif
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
