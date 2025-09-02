@section('title', 'QuickHire - Cadastro')
@push('head')
    <script src="{{ asset('js/register-form.js') }}"></script>
@endpush
<!-- Formulário -->
<div class="px-8 py-6">
    <form id="registerForm" class="space-y-5" method="POST" action="{{ route('register.candidato.store') }}">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <!-- Nome Completo -->
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nome Completo</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-user text-gray-400"></i>
                    </div>
                    <input type="text" id="name" name="name"
                        class="pl-10 w-full px-4 py-3 rounded-lg input-effect border border-gray-300 focus:border-purple-500 focus:outline-none @error('name') border-red-500 @enderror"
                        placeholder="Seu nome completo" required value="{{ old('name') }}">
                </div>
                <p id="fullNameError" class="text-red-500 text-xs mt-1 @error('name') '' @else hidden @enderror">
                    @error('name')
                        {{ $message }}
                    @enderror
                </p>
            </div>

            <!-- E-mail -->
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
                <p id="emailError" class="text-red-500 text-xs mt-1 @error('email') '' @else hidden @enderror">
                    @error('email')
                        {{ $message }}
                    @enderror
                </p>
            </div>

            <!-- Data de Nascimento -->
            <div>
                <label for="birthDate" class="block text-sm font-medium text-gray-700 mb-1">Data de Nascimento</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-calendar-alt text-gray-400"></i>
                    </div>
                    <input type="date" id="birthDate" name="birthDate"
                        class="pl-10 w-full px-4 py-3 rounded-lg input-effect border border-gray-300 focus:border-purple-500 focus:outline-none @error('birthDate') border-red-500 @enderror"
                        required value="{{ old('birthDate') }}">
                </div>
                <p id="birthDateError" class="text-red-500 text-xs mt-1 @error('birthDate') '' @else hidden @enderror">
                    @error('birthDate')
                        {{ $message }}
                    @enderror
                </p>
            </div>

            <!-- Gênero -->
            <div>
                <label for="gender" class="block text-sm font-medium text-gray-700 mb-1">Gênero</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-venus-mars text-gray-400"></i>
                    </div>
                    <select id="gender" name="gender"
                        class="pl-10 w-full px-4 py-3 rounded-lg input-effect border border-gray-300 focus:border-purple-500 focus:outline-none @error('gender') border-red-500 @enderror"
                        required>
                        <option value="" disabled selected>Selecione seu gênero</option>
                        <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Masculino</option>
                        <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Feminino</option>
                        <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Outro</option>
                        <option value="prefer_not_to_say" {{ old('gender') == 'prefer_not_to_say' ? 'selected' : '' }}>
                            Prefiro não dizer</option>
                    </select>
                </div>
                <p id="genderError" class="text-red-500 text-xs mt-1 @error('gender') '' @else hidden @enderror">
                    @error('gender')
                        {{ $message }}
                    @enderror
                </p>
            </div>

            <!-- Senha -->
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
                    <p id="passwordError"
                        class="text-red-500 text-xs mt-1 @error('password') '' @else hidden @enderror">
                        @error('password')
                            {{ $message }}
                        @enderror
                    </p>
                    <p id="passwordHint" class=" text-xs mt-1 hidden"></p>
                </div>
            </div>

            <!-- Confirmar Senha -->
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

        <!-- Botão de Cadastro -->
        <button type="submit" id="submitBtn"
            class="w-full gradient-bg text-white py-3 px-4 rounded-lg font-semibold btn-hover focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 flex items-center justify-center">
            <span id="btnText">Cadastrar</span>
            <i id="btnSpinner" class="fas fa-spinner fa-spin ml-2 hidden"></i>
        </button>
    </form>

    <div class="mt-6 text-center">
        <p class="text-sm text-gray-600">
            Já tem uma conta?
            <a href="{{ route('login') }}" class="text-purple-600 hover:text-purple-800 font-medium">Faça login</a>
        </p>
    </div>
</div>
