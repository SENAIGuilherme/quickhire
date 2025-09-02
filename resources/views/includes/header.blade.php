<header class="bg-white shadow-sm sticky top-0 z-50">
    <div class="container mx-auto px-4 py-4 flex justify-between items-center header-container">
        <!-- Logo -->
        <a href="{{ route('index') }}" class="flex items-center group header-logo">
            <i class="fas fa-bolt text-2xl mr-2 gradient-text group-hover:text-purple-600 transition-colors"></i>
            <h1 class="text-2xl font-bold gradient-text group-hover:text-purple-600 transition-colors">QuickHire</h1>
        </a>
        
        <!-- Menu de navegação desktop -->
        <nav class="hidden md:flex items-center space-x-6">
            <a href="{{ route('index') }}" class="text-gray-600 hover:text-purple-600 transition-colors">Início</a>
            <a href="#" class="text-gray-600 hover:text-purple-600 transition-colors">Serviços</a>
            <a href="#" class="text-gray-600 hover:text-purple-600 transition-colors">Sobre Nós</a>
            <a href="#" class="text-gray-600 hover:text-purple-600 transition-colors">Contato</a>
            <div class="flex items-center space-x-4 ml-4 header-actions">
                <a href="{{ route('login') }}"
                    class="px-4 py-2 text-gray-700 hover:text-purple-600 transition-colors">Login</a>
                <a href="{{ route('register') }}"
                    class="px-4 py-2 bg-purple-600 text-white rounded-lg btn-hover hover:bg-purple-700 transition-colors">Cadastre-se</a>
                <button id="darkModeToggle"
                    class="ml-2 text-gray-600 hover:text-purple-600 transition-colors focus:outline-none">
                    <i class="fas fa-moon text-xl"></i>
                </button>
            </div>
        </nav>
        
        <!-- Botão do menu hambúrguer -->
        <button id="indexMenuToggle" class="md:hidden text-gray-600 focus:outline-none">
            <i class="fas fa-bars text-xl"></i>
        </button>
    </div>
    
    <!-- Menu hambúrguer mobile -->
    <div id="indexHamburgerMenu" class="index-hamburger-menu fixed top-0 left-0 h-full w-64 bg-white shadow-lg z-50 transform -translate-x-full transition-transform duration-300 ease-in-out">
        <!-- Cabeçalho do menu -->
        <div class="flex items-center justify-between p-4 border-b border-gray-200">
            <div class="flex items-center">
                <i class="fas fa-bolt text-xl mr-2 gradient-text"></i>
                <h2 class="text-lg font-bold gradient-text">QuickHire</h2>
            </div>
            <button id="indexMenuClose" class="text-gray-600 hover:text-gray-800 focus:outline-none">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        
        <!-- Links de navegação -->
        <nav class="p-4">
            <ul class="space-y-4">
                <li>
                    <a href="{{ route('index') }}" class="flex items-center text-gray-700 hover:text-purple-600 transition-colors">
                        <i class="fas fa-home mr-3"></i>
                        Início
                    </a>
                </li>
                <li>
                    <a href="#" class="flex items-center text-gray-700 hover:text-purple-600 transition-colors">
                        <i class="fas fa-cogs mr-3"></i>
                        Serviços
                    </a>
                </li>
                <li>
                    <a href="#" class="flex items-center text-gray-700 hover:text-purple-600 transition-colors">
                        <i class="fas fa-info-circle mr-3"></i>
                        Sobre Nós
                    </a>
                </li>
                <li>
                    <a href="#" class="flex items-center text-gray-700 hover:text-purple-600 transition-colors">
                        <i class="fas fa-envelope mr-3"></i>
                        Contato
                    </a>
                </li>
                <li class="border-t border-gray-200 pt-4">
                    <a href="{{ route('login') }}" class="flex items-center text-gray-700 hover:text-purple-600 transition-colors">
                        <i class="fas fa-sign-in-alt mr-3"></i>
                        Login
                    </a>
                </li>
                <li>
                    <a href="{{ route('register') }}" class="flex items-center bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition-colors">
                        <i class="fas fa-user-plus mr-3"></i>
                        Cadastre-se
                    </a>
                </li>
                <li class="border-t border-gray-200 pt-4">
                    <button id="darkModeToggleMobile" class="flex items-center w-full text-gray-700 hover:text-purple-600 transition-colors focus:outline-none">
                        <i class="fas fa-moon mr-3"></i>
                        <span id="darkModeTextMobile">Modo Escuro</span>
                    </button>
                </li>
            </ul>
        </nav>
    </div>
    
    <!-- Overlay -->
    <div id="indexMenuOverlay" class="index-menu-overlay fixed inset-0 bg-black bg-opacity-50 z-40 hidden"></div>
</header>
