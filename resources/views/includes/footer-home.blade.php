<footer class="bg-white border-t border-gray-200 py-6">
    <div class="container mx-auto px-4">
        <div class="flex flex-col md:flex-row justify-between items-center">
            <div class="mb-4 md:mb-0">
                <h2 class="text-xl font-bold text-blue-500">
                    <span class="text-blue-400">Quick</span>Hire
                </h2>
                <p class="text-gray-500 text-sm mt-1">Gestão Inteligente de Talentos com IA</p>
            </div>
            <div class="flex space-x-6">
                <a href="#" class="text-gray-500 hover:text-blue-500">Sobre</a>
                <a href="#" class="text-gray-500 hover:text-blue-500">Privacidade</a>
                <a href="#" class="text-gray-500 hover:text-blue-500">Termos</a>
                <a href="#" class="text-gray-500 hover:text-blue-500">Ajuda</a>
                @if(auth()->check() && auth()->user()->type === 'admin')
                    <a href="{{ route('users.index') }}" class="text-blue-500 font-bold">Usuários</a>
                    <a href="{{ route('dashboard') }}" class="text-blue-500 font-bold">Dashboard</a>
                @endif
            </div>
        </div>
        <div class="mt-6 pt-6 border-t border-gray-200 text-center text-gray-500 text-sm">
            <p>© 2025 QuickHire. Todos os direitos reservados.</p>
        </div>
    </div>
</footer>
