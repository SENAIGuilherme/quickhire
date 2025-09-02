@section('title', 'QuickHire - Esqueci a Senha')
@include('includes.head')
@include('includes.header')
<div class="flex flex-col items-center justify-center min-h-[80vh] py-8">
    <div class="max-w-2xl w-full mx-auto">
        <!-- Card de Reset de Senha -->
        <div class="bg-white rounded-xl shadow-2xl overflow-hidden slide-up">
            <!-- Cabeçalho com gradiente -->
            <div class="gradient-bg py-8 px-8 text-center relative">
                <div class="absolute top-0 left-0 w-full h-full opacity-10">
                    <div class="absolute top-10 left-20 w-16 h-16 rounded-full bg-white"></div>
                    <div class="absolute bottom-5 right-10 w-24 h-24 rounded-full bg-white"></div>
                    <div class="absolute top-1/3 right-1/4 w-12 h-12 rounded-full bg-white"></div>
                </div>
                <div class="relative z-10">
                    <div class="flex justify-center mb-4">
                        <div class="bg-white p-3 rounded-full shadow-lg floating">
                            <i class="fas fa-key text-3xl text-purple-600"></i>
                        </div>
                    </div>
                    <h1 class="text-2xl font-bold text-white">Esqueceu sua senha?</h1>
                    <p class="text-purple-200 mt-1">Digite seu e-mail para receber um link de redefinição</p>
                </div>
            </div>

            <!-- Formulário -->
            <div class="px-8 py-6">
                @if (session('status'))
                    <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                        {!! session('status') !!}
                    </div>
                @endif

                <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
                    @csrf
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">E-mail</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-envelope text-gray-400"></i>
                            </div>
                            <input type="email" id="email" name="email"
                                class="pl-10 w-full px-4 py-3 rounded-lg input-effect border border-gray-300 focus:border-purple-500 focus:outline-none @error('email') border-red-500 @enderror"
                                placeholder="seu@email.com" required value="{{ old('email') }}">
                        </div>
                        @error('email')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                        class="w-full gradient-bg text-white py-3 px-4 rounded-lg font-semibold btn-hover focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 flex items-center justify-center">
                        <i class="fas fa-paper-plane mr-2"></i>
                        Enviar Link de Redefinição
                    </button>
                </form>

                <!-- Links de navegação -->
                <div class="mt-6 text-center">
                    <p class="text-sm text-gray-600">
                        Lembrou da senha?
                        <a href="{{ route('login') }}" class="font-medium text-purple-600 hover:text-purple-800">
                            Voltar ao Login
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

@include('includes.footer')
<script src="{{ asset('js/register-form.js') }}"></script>
<script src="{{ asset('js/dark-mode-toggle.js') }}"></script>