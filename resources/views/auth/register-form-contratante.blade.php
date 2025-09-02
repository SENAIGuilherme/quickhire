@section('title', 'QuickHire - Cadastro')
<script src="{{ asset('js/register-form.js') }}" defer></script>
<form id="registerForm" class="space-y-5" method="POST" action="{{ route('register.contratante.submit') }}">
    @csrf
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div class="md:col-span-2">
            <label for="company" class="block text-sm font-medium text-gray-700 mb-1">Nome da Empresa</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-building text-gray-400"></i>
                </div>
                <input type="text" id="company" name="company"
                    class="pl-10 w-full px-4 py-3 rounded-lg input-effect border border-gray-300 focus:border-purple-500 focus:outline-none @error('company') border-red-500 @enderror"
                    placeholder="Nome da empresa" required value="{{ old('company') }}">
            </div>
            <p id="companyError" class="text-red-500 text-xs mt-1 @error('company') '' @else hidden @enderror">
                @error('company')
                    {{ $message }}
                @enderror
            </p>
        </div>
        <div>
            <label for="cnpj" class="block text-sm font-medium text-gray-700 mb-1">CNPJ</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-id-card text-gray-400"></i>
                </div>
                <input type="text" id="cnpj" name="cnpj"
                    class="pl-10 w-full px-4 py-3 rounded-lg input-effect border border-gray-300 focus:border-purple-500 focus:outline-none @error('cnpj') border-red-500 @enderror"
                    placeholder="00.000.000/0000-00" required value="{{ old('cnpj') }}">
            </div>
            <p id="cnpjError" class="text-red-500 text-xs mt-1 @error('cnpj') '' @else hidden @enderror">
                @error('cnpj')
                    {{ $message }}
                @enderror
            </p>
        </div>
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">E-mail</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-envelope text-gray-400"></i>
                </div>
                <input type="email" id="email" name="email"
                    class="pl-10 w-full px-4 py-3 rounded-lg input-effect border border-gray-300 focus:border-purple-500 focus:outline-none @error('email') border-red-500 @enderror"
                    placeholder="empresa@email.com" required value="{{ old('email') }}">
            </div>
            <p id="emailError" class="text-red-500 text-xs mt-1 @error('email') '' @else hidden @enderror">
                @error('email')
                    {{ $message }}
                @enderror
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
                    placeholder="••••••••" required minlength="8">
                <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                    <button type="button" id="togglePassword"
                        class="text-gray-400 hover:text-gray-600 focus:outline-none">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>
            <div class="mt-2">
                <div class="flex space-x-1">
                    <div id="strength1" class="password-strength w-full bg-gray-200 rounded"></div>
                    <div id="strength2" class="password-strength w-full bg-gray-200 rounded"></div>
                    <div id="strength3" class="password-strength w-full bg-gray-200 rounded"></div>
                    <div id="strength4" class="password-strength w-full bg-gray-200 rounded"></div>
                </div>
                <p id="passwordError" class="text-red-500 text-xs mt-1 @error('password') '' @else hidden @enderror">
                    @error('password')
                        {{ $message }}
                    @enderror
                </p>
                <p id="passwordHint" class=" text-xs mt-1 hidden"></p>
            </div>
        </div>
        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Confirmar
                Senha</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-lock text-gray-400"></i>
                </div>
                <input type="password" id="password_confirmation" name="password_confirmation"
                    class="pl-10 w-full px-4 py-3 rounded-lg input-effect border border-gray-300 focus:border-purple-500 focus:outline-none @error('password_confirmation') border-red-500 @enderror"
                    placeholder="••••••••" required minlength="8">
                <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                    <button type="button" id="toggleConfirmPassword"
                        class="text-gray-400 hover:text-gray-600 focus:outline-none">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>
            <p id="confirmPasswordError"
                class="text-red-500 text-xs mt-1 @error('password_confirmation') '' @else hidden @enderror">
                @error('password_confirmation')
                    {{ $message }}
                @enderror
            </p>
        </div>
    </div>
    <div class="pt-3">
        <div class="flex items-start">
            <div class="flex items-center h-5">
                <input id="terms" name="terms" type="checkbox" class="checkbox-custom">
            </div>
            <div class="ml-3 text-sm">
                <label for="terms" class="font-medium text-gray-700">Eu concordo com os <a href="#"
                        class="text-purple-600 hover:text-purple-800">Termos de Serviço</a> e <a href="#"
                        class="text-purple-600 hover:text-purple-800">Política de Privacidade</a></label>
            </div>
        </div>
        <p id="termsError" class="text-red-500 text-xs mt-1 hidden">Você deve aceitar os termos e condições</p>
    </div>
    <button type="submit" id="submitBtn"
        class="w-full gradient-bg text-white py-3 px-4 rounded-lg font-semibold btn-hover focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 flex items-center justify-center">
        <span id="btnText">Cadastrar</span>
        <i id="btnSpinner" class="fas fa-spinner fa-spin ml-2 hidden"></i>
    </button>
    <div class="mt-6 text-center">
        <p class="text-sm text-gray-600">
            Já tem uma conta?
            <a href="{{ route('login') }}" class="text-purple-600 hover:text-purple-800 font-medium">Faça login</a>
        </p>
    </div>
</form>
