@section('title', 'QuickHire - Login')
@include('includes.head')
@include('includes.header')
<div class="flex flex-col items-center justify-center min-h-[80vh] py-8">
    <div class="max-w-2xl w-full mx-auto">
        <!-- Card de Login -->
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
                            <i class="fas fa-user-shield text-3xl text-purple-600"></i>
                        </div>
                    </div>
                    <h1 class="text-2xl font-bold text-white">Bem-vindo de volta</h1>
                    <p class="text-purple-200 mt-1">Faça login para acessar sua conta</p>
                </div>
            </div>

            <!-- Formulário -->
            <div class="px-8 py-6">
                <form id="loginForm" class="space-y-5" method="POST" action="{{ route('login') }}">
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
                        <p id="emailError"
                            class="text-red-500 text-xs mt-1 {{ $errors->has('email') ? '' : 'hidden' }}">
                            {{ $errors->first('email') }}
                        </p>
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Senha</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-gray-400"></i>
                            </div>
                            <input type="password" id="password" name="password"
                                class="pl-10 w-full px-4 py-3 rounded-lg input-effect border border-gray-300 focus:border-purple-500 focus:outline-none @error('password') border-red-500 @enderror"
                                placeholder="••••••••" required minlength="6">
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                <button type="button" id="togglePassword"
                                    class="text-gray-400 hover:text-gray-600 focus:outline-none">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="mt-2">
                            <p id="passwordError"
                                class="text-red-500 text-xs mt-1 {{ $errors->has('password') ? '' : 'hidden' }}">
                                {{ $errors->first('password') }}
                            </p>
                            <!-- <p id="passwordHint" class="text-gray-500 text-xs mt-1 hidden"></p> -->
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <input id="remember" name="remember" type="checkbox"
                                class="h-4 w-4 text-purple-600 focus:ring-purple-500 border-gray-300 rounded"
                                {{ old('remember') ? 'checked' : '' }}>
                            <label for="remember" class="ml-2 block text-sm text-gray-700">Lembrar-me</label>
                        </div>
                        <div>
                            <a href="{{ route('password.request') }}"
                                class="text-sm text-purple-600 hover:text-purple-800 font-medium">Esqueceu a
                                senha?</a>
                        </div>
                    </div>

                    <button type="submit" id="submitBtn"
                        class="w-full gradient-bg text-white py-3 px-4 rounded-lg font-semibold btn-hover focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 flex items-center justify-center">
                        <span id="btnText">Entrar</span>
                        <i id="btnSpinner" class="fas fa-spinner fa-spin ml-2 hidden"></i>
                    </button>
                </form>

                <div class="mt-6 text-center">
                    <p class="text-sm text-gray-600">
                        Não tem uma conta?
                        <a href="{{ route('register') }}"
                            class="text-purple-600 hover:text-purple-800 font-medium">Cadastre-se</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@include('includes.footer')

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const loginForm = document.getElementById('loginForm');
        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');
        const emailError = document.getElementById('emailError');
        const passwordError = document.getElementById('passwordError');
        const passwordHint = document.getElementById('passwordHint');
        const togglePassword = document.getElementById('togglePassword');
        const submitBtn = document.getElementById('submitBtn');
        const btnText = document.getElementById('btnText');
        const btnSpinner = document.getElementById('btnSpinner');

        // Elementos de força da senha removidos na tela de login

        // Alternar visibilidade da senha
        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' :
                '<i class="fas fa-eye-slash"></i>';
        });

        // Validação de e-mail
        emailInput.addEventListener('input', function() {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(this.value)) {
                emailError.classList.remove('hidden');
                this.classList.add('border-red-500');
                this.classList.remove('border-gray-300');
            } else {
                emailError.classList.add('hidden');
                this.classList.remove('border-red-500');
                this.classList.add('border-gray-300');
            }
        });

        // Validação de força da senha removida na tela de login

        // Envio do formulário
        loginForm.addEventListener('submit', function(e) {
            // Permitir envio real do formulário se validações frontend estiverem ok
            const emailValid = !emailError.classList.contains('hidden') ? false : true;
            const passwordValid = !passwordError.classList.contains('hidden') ? false : true;
            if (!emailValid || !passwordValid) {
                e.preventDefault();
                loginForm.classList.add('shake');
                setTimeout(() => {
                    loginForm.classList.remove('shake');
                }, 500);
                return;
            }
            // Não previne o envio, deixa o Laravel processar
        });
    });
</script>
<script src="{{ asset('js/dark-mode-toggle.js') }}"></script>
