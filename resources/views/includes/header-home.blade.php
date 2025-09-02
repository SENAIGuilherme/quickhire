<header class="bg-white shadow-sm">
    <div class="container mx-auto px-4 py-3 flex justify-between items-center header-container">
        <div class="flex items-center space-x-4">
            <!-- Botão hambúrguer apenas no mobile -->
            <button id="mobileMenuToggle" class="md:hidden text-blue-400 hover:text-blue-600 focus:outline-none">
                <i class="fas fa-bars text-2xl"></i>
            </button>
            <h1 class="text-2xl font-bold text-blue-500 header-logo">
                <span class="text-blue-400">Quick</span>Hire
            </h1>
        </div>

        <!-- Menu desktop (oculto no mobile) -->
        <div class="hidden md:flex items-center space-x-6">
            <a href="{{ route('home') }}"
                class="{{ request()->routeIs('home') ? 'text-blue-500 font-bold' : 'text-gray-500 hover:text-blue-500' }}">
                <i class="fas fa-home mr-1"></i> Início
            </a>
            @if (auth()->check() && auth()->user()->contratante)
                <a href="{{ route('vagas.index') }}"
                    class="{{ request()->routeIs('vagas.*') ? 'text-blue-500 font-bold' : 'text-gray-500 hover:text-blue-500' }}">
                    <i class="fas fa-briefcase mr-1"></i> Vagas
                </a>
                <a href="{{ route('dashboard.contratante') }}"
                    class="{{ request()->routeIs('dashboard.contratante') ? 'text-blue-500 font-bold' : 'text-gray-500 hover:text-blue-500' }}">
                    <i class="fas fa-chart-bar mr-1"></i> Dashboard
                </a>
            @endif
            @if (auth()->check() && auth()->user()->type === 'admin')
                <a href="{{ route('users.index') }}"
                    class="{{ request()->routeIs('users.*') ? 'text-blue-500 font-bold' : 'text-gray-500 hover:text-blue-500' }}">
                    <i class="fas fa-users mr-1"></i> Usuários
                </a>
                <a href="{{ route('dashboard') }}"
                    class="{{ request()->routeIs('dashboard') ? 'text-blue-500 font-bold' : 'text-gray-500 hover:text-blue-500' }}">
                    <i class="fas fa-chart-bar mr-1"></i> Dashboard
                </a>
            @endif
            @auth
                @php
                    // Contar notificações não lidas
                    $notificacoesNaoLidas = \App\Models\Notificacao::where('user_id', auth()->id())
                        ->where('lida', false)
                        ->count();

                    // Contar solicitações de conexão pendentes
                    $solicitacoesPendentes = \App\Models\Amizade::where('amigo_id', auth()->id())
                        ->where('status', 'pendente')
                        ->count();

                    $totalNotificacoes = $notificacoesNaoLidas + $solicitacoesPendentes;
                @endphp
                <a href="{{ route('notificacoes.index') }}"
                    class="{{ request()->routeIs('notificacoes.*') ? 'text-blue-500 font-bold' : 'text-gray-500 hover:text-blue-500' }} relative">
                    <i class="fas fa-bell mr-1"></i> Notificações
                    @if ($totalNotificacoes > 0)
                        <span
                            class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center font-bold">
                            {{ $totalNotificacoes > 9 ? '9+' : $totalNotificacoes }}
                        </span>
                    @endif
                </a>
            @endauth
            <a href="{{ route('profile') }}"
                class="{{ request()->routeIs('profile') ? 'text-blue-500 font-bold' : 'text-gray-500 hover:text-blue-500' }}">
                <i class="fas fa-user mr-1"></i> Perfil
            </a>
        </div>

        <!-- Ações do header (busca, modo escuro, perfil) -->
        <div class="flex items-center space-x-2 md:space-x-4 header-actions">
            <!-- Busca oculta no mobile -->
            <form method="GET" action="{{ route('search') }}" class="relative header-search hidden md:block">
                <input type="text" name="q" placeholder="Pesquisar..."
                    class="pl-10 pr-4 py-2 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-300 focus:border-transparent">
                <button type="submit"
                    class="absolute left-3 top-3 text-gray-400 bg-transparent border-0 p-0 m-0 cursor-pointer">
                    <i class="fas fa-search"></i>
                </button>
            </form>
            <!-- Modo escuro oculto no mobile -->
            <button id="darkModeToggle" class="hidden md:block text-gray-500 hover:text-blue-500 focus:outline-none">
                <i class="fas fa-moon text-xl"></i>
            </button>
            <!-- Perfil sempre visível -->
            <div class="relative">
                <div id="profileDropdown" class="cursor-pointer">
                    <a href="{{ route('profile') }}"
                        class="w-10 h-10 rounded-full bg-blue-400 flex items-center justify-center text-white font-bold cursor-pointer overflow-hidden">
                        @php
                            $authUser = auth()->user();
                            $authProfile =
                                $authUser && $authUser->cliente && $authUser->cliente->profile
                                    ? $authUser->cliente->profile
                                    : null;
                        @endphp
                        @if ($authProfile && $authProfile->photo)
                            <img src="{{ asset('storage/' . $authProfile->photo) }}" alt="Foto de perfil"
                                class="w-10 h-10 object-cover rounded-full">
                        @elseif($authUser)
                            {{ strtoupper(collect(explode(' ', $authUser->name))->map(fn($n) => $n[0])->implode('')) }}
                        @else
                            RH
                        @endif
                    </a>
                </div>
                <div id="dropdownMenu"
                    class="absolute right-0 mt-2 w-40 bg-white border border-gray-200 rounded shadow-lg opacity-0 pointer-events-none transition-opacity duration-200 z-50">
                    <form method="POST" action="{{ route('logout') }}" class="block">
                        @csrf
                        <button type="submit"
                            class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100 flex items-center rounded">
                            <i class="fas fa-sign-out-alt mr-2"></i> Sair
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Menu mobile (oculto por padrão) -->
    <div id="mobileMenu" class="md:hidden bg-white border-t border-gray-200 shadow-lg hidden">
        <div class="px-4 py-3 space-y-3">
            <!-- Busca mobile -->
            <form method="GET" action="{{ route('search') }}" class="relative">
                <input type="text" name="q" placeholder="Pesquisar..."
                    class="w-full pl-10 pr-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-300 focus:border-transparent">
                <button type="submit" class="absolute left-3 top-3 text-gray-400">
                    <i class="fas fa-search"></i>
                </button>
            </form>

            <!-- Links de navegação mobile -->
            <div class="space-y-2">
                <a href="{{ route('home') }}"
                    class="{{ request()->routeIs('home') ? 'bg-blue-50 text-blue-600 border-l-4 border-blue-600' : 'text-gray-700 hover:bg-gray-50' }} flex items-center px-3 py-2 rounded-r">
                    <i class="fas fa-home mr-3"></i> Início
                </a>

                @if (auth()->check() && auth()->user()->contratante)
                    <a href="{{ route('vagas.index') }}"
                        class="{{ request()->routeIs('vagas.*') ? 'bg-blue-50 text-blue-600 border-l-4 border-blue-600' : 'text-gray-700 hover:bg-gray-50' }} flex items-center px-3 py-2 rounded-r">
                        <i class="fas fa-briefcase mr-3"></i> Vagas
                    </a>
                    <a href="{{ route('dashboard.contratante') }}"
                        class="{{ request()->routeIs('dashboard.contratante') ? 'bg-blue-50 text-blue-600 border-l-4 border-blue-600' : 'text-gray-700 hover:bg-gray-50' }} flex items-center px-3 py-2 rounded-r">
                        <i class="fas fa-chart-bar mr-3"></i> Dashboard
                    </a>
                @endif

                @if (auth()->check() && auth()->user()->type === 'admin')
                    <a href="{{ route('users.index') }}"
                        class="{{ request()->routeIs('users.*') ? 'bg-blue-50 text-blue-600 border-l-4 border-blue-600' : 'text-gray-700 hover:bg-gray-50' }} flex items-center px-3 py-2 rounded-r">
                        <i class="fas fa-users mr-3"></i> Usuários
                    </a>
                    <a href="{{ route('dashboard') }}"
                        class="{{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-600 border-l-4 border-blue-600' : 'text-gray-700 hover:bg-gray-50' }} flex items-center px-3 py-2 rounded-r">
                        <i class="fas fa-chart-bar mr-3"></i> Dashboard
                    </a>
                @endif

                @auth
                    <a href="{{ route('notificacoes.index') }}"
                        class="{{ request()->routeIs('notificacoes.*') ? 'bg-blue-50 text-blue-600 border-l-4 border-blue-600' : 'text-gray-700 hover:bg-gray-50' }} flex items-center px-3 py-2 rounded-r relative">
                        <i class="fas fa-bell mr-3"></i> Notificações
                        @if ($totalNotificacoes > 0)
                            <span
                                class="ml-auto bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center font-bold">
                                {{ $totalNotificacoes > 9 ? '9+' : $totalNotificacoes }}
                            </span>
                        @endif
                    </a>
                @endauth

                <a href="{{ route('profile') }}"
                    class="{{ request()->routeIs('profile') ? 'bg-blue-50 text-blue-600 border-l-4 border-blue-600' : 'text-gray-700 hover:bg-gray-50' }} flex items-center px-3 py-2 rounded-r">
                    <i class="fas fa-user mr-3"></i> Perfil
                </a>
            </div>

            <!-- Configurações mobile -->
            <div class="border-t border-gray-200 pt-3 space-y-2">
                <button id="darkModeToggleMobile"
                    class="w-full flex items-center px-3 py-2 text-gray-700 hover:bg-gray-50 rounded">
                    <i class="fas fa-moon mr-3"></i>
                    <span id="darkModeTextMobile">Modo Escuro</span>
                </button>

                <form method="POST" action="{{ route('logout') }}" class="block">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center px-3 py-2 text-gray-700 hover:bg-gray-50 rounded">
                        <i class="fas fa-sign-out-alt mr-3"></i> Sair
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
