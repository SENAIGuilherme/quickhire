@section('title', 'QuickHire - Editar Perfil')
@include('includes.head')
<script>
    // Apply dark mode immediately if enabled
    if (localStorage.getItem("darkMode") === "enabled") {
        document.body.classList.add("dark-mode");
    }
</script>
<div class="absolute top-6 left-6">
    <h1 class="text-3xl logo-text">
        <i class="fas fa-bolt mr-1"></i> QuickHire
    </h1>
</div>
<div class="absolute top-6 right-6">
    <a href="{{ request()->get('redirect_to', url()->previous()) }}"
        class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg flex items-center transition-colors">
        <i class="fas fa-arrow-left mr-2"></i> Voltar
    </a>
</div>
<div class="max-w-2xl w-full mx-auto">
    <!-- Card de Edição -->
    <div class="bg-white rounded-xl shadow-2xl overflow-hidden slide-up">
        <div class="gradient-bg py-8 px-8 text-center relative">
            <div class="absolute top-0 left-0 w-full h-full opacity-10">
                <div class="absolute top-10 left-20 w-16 h-16 rounded-full bg-white"></div>
                <div class="absolute bottom-5 right-10 w-24 h-24 rounded-full bg-white"></div>
                <div class="absolute top-1/3 right-1/4 w-12 h-12 rounded-full bg-white"></div>
            </div>
            <div class="relative z-10">
                <div class="flex justify-center mb-4">
                    <div class="bg-white p-3 rounded-full shadow-lg floating">
                        <i class="fas fa-user-edit text-3xl text-purple-600"></i>
                    </div>
                </div>
                <h1 class="text-2xl font-bold text-white">Editar Perfil</h1>
                <p class="text-purple-200 mt-1">Atualize seus dados abaixo</p>
            </div>
        </div>
        <div class="px-8 py-6">
            <form id="editProfileForm" class="space-y-5" method="POST" action="{{ route('profile.update') }}"
                enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="hidden" name="redirect_to" value="{{ request()->get('redirect_to', url()->previous()) }}">
                <!-- Foto de Perfil -->
                <div class="col-span-1 md:col-span-2 flex flex-col items-center mb-4">
                    <label for="photo" class="block text-sm font-medium text-gray-700 mb-2">Foto de
                        Perfil</label>
                    <div class="relative mb-2">
                        @if (isset($profile) && $profile && $profile->photo)
                            <img src="{{ asset('storage/' . $profile->photo) }}" alt="Foto de perfil"
                                class="w-24 h-24 rounded-full object-cover border-4 border-purple-300 shadow">
                        @else
                            <div
                                class="w-24 h-24 rounded-full bg-gray-200 flex items-center justify-center text-4xl text-gray-400 border-4 border-gray-300">
                                <i class="fas fa-user"></i>
                            </div>
                        @endif
                    </div>
                    <input type="file" id="photo" name="photo" accept="image/*"
                        class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100" />
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            const photoInput = document.getElementById('photo');
                            const previewImg = document.querySelector('input#photo').parentElement.querySelector('img');
                            photoInput.addEventListener('change', function(e) {
                                const file = e.target.files[0];
                                if (file && file.type.startsWith('image/')) {
                                    const reader = new FileReader();
                                    reader.onload = function(ev) {
                                        if (previewImg) {
                                            previewImg.src = ev.target.result;
                                        }
                                    };
                                    reader.readAsDataURL(file);
                                }
                            });
                        });
                    </script>
                    @error('photo')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    @if ($cliente && $cliente->contratante)
                        <!-- Campos específicos para CONTRATANTES -->
                        <!-- Cargo -->
                        <div>
                            <label for="role" class="block text-sm font-medium text-gray-700 mb-1">Cargo</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-briefcase text-gray-400"></i>
                                </div>
                                <input type="text" id="role" name="role"
                                    class="pl-10 w-full px-4 py-3 rounded-lg input-effect border border-gray-300 focus:border-purple-500 focus:outline-none @error('role') border-red-500 @enderror"
                                    placeholder="Seu cargo"
                                    value="{{ old('role', $cliente->contratante->role ?? '') }}">
                            </div>
                            <p class="text-red-500 text-xs mt-1 @error('role') '' @else hidden @enderror">
                                @error('role')
                                    {{ $message }}
                                @enderror
                            </p>
                        </div>
                        <!-- Empresa -->
                        <div>
                            <label for="company" class="block text-sm font-medium text-gray-700 mb-1">Empresa</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-building text-gray-400"></i>
                                </div>
                                <input type="text" id="company" name="company"
                                    class="pl-10 w-full px-4 py-3 rounded-lg input-effect border border-gray-300 focus:border-purple-500 focus:outline-none @error('company') border-red-500 @enderror"
                                    placeholder="Nome da empresa"
                                    value="{{ old('company', $cliente->contratante->company ?? '') }}">
                            </div>
                            <p class="text-red-500 text-xs mt-1 @error('company') '' @else hidden @enderror">
                                @error('company')
                                    {{ $message }}
                                @enderror
                            </p>
                        </div>
                        <!-- Departamento -->
                        <div>
                            <label for="department"
                                class="block text-sm font-medium text-gray-700 mb-1">Departamento</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-sitemap text-gray-400"></i>
                                </div>
                                <input type="text" id="department" name="department"
                                    class="pl-10 w-full px-4 py-3 rounded-lg input-effect border border-gray-300 focus:border-purple-500 focus:outline-none @error('department') border-red-500 @enderror"
                                    placeholder="Departamento"
                                    value="{{ old('department', $cliente->contratante->department ?? '') }}">
                            </div>
                            <p class="text-red-500 text-xs mt-1 @error('department') '' @else hidden @enderror">
                                @error('department')
                                    {{ $message }}
                                @enderror
                            </p>
                        </div>
                        <!-- CNPJ -->
                        <div>
                            <label for="cnpj" class="block text-sm font-medium text-gray-700 mb-1">CNPJ</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-id-card-alt text-gray-400"></i>
                                </div>
                                <input type="text" id="cnpj" name="cnpj"
                                    class="pl-10 w-full px-4 py-3 rounded-lg input-effect border border-gray-300 focus:border-purple-500 focus:outline-none @error('cnpj') border-red-500 @enderror"
                                    placeholder="00.000.000/0000-00"
                                    value="{{ old('cnpj', $cliente->contratante->cnpj ?? '') }}">
                            </div>
                            <p class="text-red-500 text-xs mt-1 @error('cnpj') '' @else hidden @enderror">
                                @error('cnpj')
                                    {{ $message }}
                                @enderror
                            </p>
                        </div>
                    @elseif($cliente && $cliente->candidato)
                        <!-- Campos específicos para CANDIDATOS -->
                        <!-- Skills -->
                        <div class="md:col-span-2">
                            <label for="skills"
                                class="block text-sm font-medium text-gray-700 mb-1">Competências</label>
                            <div class="relative">
                                <div class="absolute top-3 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-tools text-gray-400"></i>
                                </div>
                                <input type="text" id="skills" name="skills_input"
                                    class="pl-10 w-full px-4 py-3 rounded-lg input-effect border border-gray-300 focus:border-purple-500 focus:outline-none"
                                    placeholder="Digite uma competência e pressione Enter (ex: PHP, JavaScript, etc.)"
                                    onkeypress="adicionarSkill(event)">
                            </div>
                            <input type="hidden" name="skills" id="skills_hidden"
                                value="{{ old('skills', json_encode($cliente->candidato->skills ?? [])) }}">
                            <div id="skills-container" class="mt-2 flex flex-wrap gap-2"></div>
                            <p class="text-gray-500 text-xs mt-1">Pressione Enter para adicionar uma competência</p>
                            @error('skills')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    @endif
                    <!-- Sobre -->
                    <div class="md:col-span-2">
                        <label for="about" class="block text-sm font-medium text-gray-700 mb-1">Sobre</label>
                        <textarea id="about" name="about" rows="4"
                            class="w-full px-4 py-3 rounded-lg input-effect border border-gray-300 focus:border-purple-500 focus:outline-none @error('about') border-red-500 @enderror"
                            placeholder="Conte um pouco sobre você...">{{ old('about', $profile->about ?? '') }}</textarea>
                        <p class="text-red-500 text-xs mt-1 @error('about') '' @else hidden @enderror">
                            @error('about')
                                {{ $message }}
                            @enderror
                        </p>
                    </div>
                    <!-- Nome Completo -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nome
                            Completo</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-user text-gray-400"></i>
                            </div>
                            <input type="text" id="name" name="name"
                                class="pl-10 w-full px-4 py-3 rounded-lg input-effect border border-gray-300 focus:border-purple-500 focus:outline-none @error('name') border-red-500 @enderror"
                                placeholder="Seu nome completo" required value="{{ old('name', $user->name) }}">
                        </div>
                        <p id="fullNameError"
                            class="text-red-500 text-xs mt-1 @error('name') '' @else hidden @enderror">
                            @error('name')
                                {{ $message }}
                            @enderror
                        </p>
                    </div>
                    <!-- CPF -->
                    <div>
                        <label for="cpf" class="block text-sm font-medium text-gray-700 mb-1">CPF</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-id-card text-gray-400"></i>
                            </div>
                            <input type="text" id="cpf" name="cliente[cpf]"
                                class="pl-10 w-full px-4 py-3 rounded-lg input-effect border border-gray-300 focus:border-purple-500 focus:outline-none @error('cliente.cpf') border-red-500 @enderror"
                                placeholder="000.000.000-00" required
                                value="{{ old('cliente.cpf', $cliente->cpf ?? '') }}">
                        </div>
                        <p id="cpfError"
                            class="text-red-500 text-xs mt-1 @error('cliente.cpf') '' @else hidden @enderror">
                            @error('cliente.cpf')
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
                                placeholder="seu@email.com" required value="{{ old('email', $user->email) }}">
                        </div>
                        <p id="emailError"
                            class="text-red-500 text-xs mt-1 @error('email') '' @else hidden @enderror">
                            @error('email')
                                {{ $message }}
                            @enderror
                        </p>
                    </div>
                    <!-- Telefone -->
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Telefone</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-phone text-gray-400"></i>
                            </div>
                            <input type="tel" id="phone" name="cliente[phone]"
                                class="pl-10 w-full px-4 py-3 rounded-lg input-effect border border-gray-300 focus:border-purple-500 focus:outline-none @error('cliente.phone') border-red-500 @enderror"
                                placeholder="(00) 00000-0000" required
                                value="{{ old('cliente.phone', $cliente->phone ?? '') }}">
                        </div>
                        <p id="phoneError"
                            class="text-red-500 text-xs mt-1 @error('cliente.phone') '' @else hidden @enderror">
                            @error('cliente.phone')
                                {{ $message }}
                            @enderror
                        </p>
                    </div>
                    <!-- Data de Nascimento -->
                    <div>
                        <label for="birthDate" class="block text-sm font-medium text-gray-700 mb-1">Data de
                            Nascimento</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-calendar-alt text-gray-400"></i>
                            </div>
                            <input type="date" id="birthDate" name="birthDate"
                                class="pl-10 w-full px-4 py-3 rounded-lg input-effect border border-gray-300 focus:border-purple-500 focus:outline-none @error('birthDate') border-red-500 @enderror"
                                required value="{{ old('birthDate', $profile->birthDate ?? '') }}">
                        </div>
                        <p id="birthDateError"
                            class="text-red-500 text-xs mt-1 @error('birthDate') '' @else hidden @enderror">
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
                                <option value="" disabled>Selecione seu gênero</option>
                                <option value="male" {{ old('gender', $user->gender) == 'male' ? 'selected' : '' }}>
                                    Masculino
                                </option>
                                <option value="female"
                                    {{ old('gender', $user->gender) == 'female' ? 'selected' : '' }}>Feminino
                                </option>
                                <option value="other"
                                    {{ old('gender', $user->gender) == 'other' ? 'selected' : '' }}>Outro</option>
                                <option value="prefer_not_to_say"
                                    {{ old('gender', $user->gender) == 'prefer_not_to_say' ? 'selected' : '' }}>
                                    Prefiro não dizer</option>
                            </select>
                        </div>
                        <p id="genderError"
                            class="text-red-500 text-xs mt-1 @error('gender') '' @else hidden @enderror">
                            @error('gender')
                                {{ $message }}
                            @enderror
                        </p>
                    </div>
                    <!-- Senha -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Nova
                            senha</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-gray-400"></i>
                            </div>
                            <input type="password" id="password" name="password"
                                class="pl-10 w-full px-4 py-3 rounded-lg input-effect border border-gray-300 focus:border-purple-500 focus:outline-none @error('password') border-red-500 @enderror"
                                placeholder="Deixe em branco para não alterar" autocomplete="new-password">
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
                            <p id="passwordHint" class="text-gray-500 text-xs mt-1 hidden"></p>
                        </div>
                    </div>
                    <!-- Confirmar Senha -->
                    <div>
                        <label for="password_confirmation"
                            class="block text-sm font-medium text-gray-700 mb-1">Confirmar nova senha</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-gray-400"></i>
                            </div>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                class="pl-10 w-full px-4 py-3 rounded-lg input-effect border border-gray-300 focus:border-purple-500 focus:outline-none @error('password_confirmation') border-red-500 @enderror"
                                placeholder="Repita a nova senha" autocomplete="new-password">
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
                <!-- Endereço -->
                <div class="border-t border-gray-200 pt-5">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-3">Endereço</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        <!-- CEP -->
                        <div>
                            <label for="cep" class="block text-sm font-medium text-gray-700 mb-1">CEP</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-map-marker-alt text-gray-400"></i>
                                </div>
                                <input type="text" id="cep" name="cliente[cep]"
                                    class="pl-10 w-full px-4 py-3 rounded-lg input-effect border border-gray-300 focus:border-purple-500 focus:outline-none @error('cliente.cep') border-red-500 @enderror"
                                    placeholder="00000-000" required
                                    value="{{ old('cliente.cep', $cliente->cep ?? '') }}">
                            </div>
                            <p id="cepError"
                                class="text-red-500 text-xs mt-1 @error('cliente.cep') '' @else hidden @enderror">
                                @error('cliente.cep')
                                    {{ $message }}
                                @enderror
                            </p>
                        </div>
                        <!-- Estado -->
                        <div>
                            <label for="state" class="block text-sm font-medium text-gray-700 mb-1">Estado</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-map text-gray-400"></i>
                                </div>
                                <select id="state" name="cliente[state]"
                                    class="pl-10 w-full px-4 py-3 rounded-lg input-effect border border-gray-300 focus:border-purple-500 focus:outline-none @error('cliente.state') border-red-500 @enderror"
                                    required>
                                    <option value="" disabled>Selecione seu estado</option>
                                    <option value="AC"
                                        {{ old('state', $cliente->state ?? '') == 'AC' ? 'selected' : '' }}>Acre
                                    </option>
                                    <option value="AL"
                                        {{ old('state', $cliente->state ?? '') == 'AL' ? 'selected' : '' }}>Alagoas
                                    </option>
                                    <option value="AP"
                                        {{ old('state', $cliente->state ?? '') == 'AP' ? 'selected' : '' }}>Amapá
                                    </option>
                                    <option value="AM"
                                        {{ old('state', $cliente->state ?? '') == 'AM' ? 'selected' : '' }}>
                                        Amazonas
                                    </option>
                                    <option value="BA"
                                        {{ old('state', $cliente->state ?? '') == 'BA' ? 'selected' : '' }}>Bahia
                                    </option>
                                    <option value="CE"
                                        {{ old('state', $cliente->state ?? '') == 'CE' ? 'selected' : '' }}>Ceará
                                    </option>
                                    <option value="DF"
                                        {{ old('state', $cliente->state ?? '') == 'DF' ? 'selected' : '' }}>
                                        Distrito Federal
                                    </option>
                                    <option value="ES"
                                        {{ old('state', $cliente->state ?? '') == 'ES' ? 'selected' : '' }}>
                                        Espírito Santo
                                    </option>
                                    <option value="GO"
                                        {{ old('state', $cliente->state ?? '') == 'GO' ? 'selected' : '' }}>Goiás
                                    </option>
                                    <option value="MA"
                                        {{ old('state', $cliente->state ?? '') == 'MA' ? 'selected' : '' }}>
                                        Maranhão
                                    </option>
                                    <option value="MT"
                                        {{ old('state', $cliente->state ?? '') == 'MT' ? 'selected' : '' }}>Mato
                                        Grosso
                                    </option>
                                    <option value="MS"
                                        {{ old('state', $cliente->state ?? '') == 'MS' ? 'selected' : '' }}>Mato
                                        Grosso do
                                        Sul</option>
                                    <option value="MG"
                                        {{ old('state', $cliente->state ?? '') == 'MG' ? 'selected' : '' }}>Minas
                                        Gerais
                                    </option>
                                    <option value="PA"
                                        {{ old('state', $cliente->state ?? '') == 'PA' ? 'selected' : '' }}>Pará
                                    </option>
                                    <option value="PB"
                                        {{ old('state', $cliente->state ?? '') == 'PB' ? 'selected' : '' }}>Paraíba
                                    </option>
                                    <option value="PR"
                                        {{ old('state', $cliente->state ?? '') == 'PR' ? 'selected' : '' }}>Paraná
                                    </option>
                                    <option value="PE"
                                        {{ old('state', $cliente->state ?? '') == 'PE' ? 'selected' : '' }}>
                                        Pernambuco
                                    </option>
                                    <option value="PI"
                                        {{ old('state', $cliente->state ?? '') == 'PI' ? 'selected' : '' }}>Piauí
                                    </option>
                                    <option value="RJ"
                                        {{ old('state', $cliente->state ?? '') == 'RJ' ? 'selected' : '' }}>Rio de
                                        Janeiro
                                    </option>
                                    <option value="RN"
                                        {{ old('state', $cliente->state ?? '') == 'RN' ? 'selected' : '' }}>Rio
                                        Grande do
                                        Norte</option>
                                    <option value="RS"
                                        {{ old('state', $cliente->state ?? '') == 'RS' ? 'selected' : '' }}>Rio
                                        Grande do
                                        Sul</option>
                                    <option value="RO"
                                        {{ old('state', $cliente->state ?? '') == 'RO' ? 'selected' : '' }}>
                                        Rondônia
                                    </option>
                                    <option value="RR"
                                        {{ old('state', $cliente->state ?? '') == 'RR' ? 'selected' : '' }}>Roraima
                                    </option>
                                    <option value="SC"
                                        {{ old('state', $cliente->state ?? '') == 'SC' ? 'selected' : '' }}>Santa
                                        Catarina
                                    </option>
                                    <option value="SP"
                                        {{ old('state', $cliente->state ?? '') == 'SP' ? 'selected' : '' }}>São
                                        Paulo
                                    </option>
                                    <option value="SE"
                                        {{ old('state', $cliente->state ?? '') == 'SE' ? 'selected' : '' }}>Sergipe
                                    </option>
                                    <option value="TO"
                                        {{ old('state', $cliente->state ?? '') == 'TO' ? 'selected' : '' }}>
                                        Tocantins
                                    </option>
                                </select>
                            </div>
                            <p id="stateError"
                                class="text-red-500 text-xs mt-1 @error('cliente.state') '' @else hidden @enderror">
                                @error('cliente.state')
                                    {{ $message }}
                                @enderror
                            </p>
                        </div>
                        <!-- Cidade -->
                        <div>
                            <label for="city" class="block text-sm font-medium text-gray-700 mb-1">Cidade</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-city text-gray-400"></i>
                                </div>
                                <input type="text" id="city" name="cliente[city]"
                                    class="pl-10 w-full px-4 py-3 rounded-lg input-effect border border-gray-300 focus:border-purple-500 focus:outline-none @error('cliente.city') border-red-500 @enderror"
                                    placeholder="Sua cidade" required
                                    value="{{ old('cliente.city', $cliente->city ?? '') }}">
                            </div>
                            <p id="cityError"
                                class="text-red-500 text-xs mt-1 @error('cliente.city') '' @else hidden @enderror">
                                @error('cliente.city')
                                    {{ $message }}
                                @enderror
                            </p>
                        </div>
                        <!-- Rua -->
                        <div class="md:col-span-2">
                            <label for="street" class="block text-sm font-medium text-gray-700 mb-1">Rua</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-road text-gray-400"></i>
                                </div>
                                <input type="text" id="street" name="cliente[street]"
                                    class="pl-10 w-full px-4 py-3 rounded-lg input-effect border border-gray-300 focus:border-purple-500 focus:outline-none @error('cliente.street') border-red-500 @enderror"
                                    placeholder="Nome da rua" required
                                    value="{{ old('cliente.street', $cliente->street ?? '') }}">
                            </div>
                            <p id="streetError"
                                class="text-red-500 text-xs mt-1 @error('cliente.street') '' @else hidden @enderror">
                                @error('cliente.street')
                                    {{ $message }}
                                @enderror
                            </p>
                        </div>
                        <!-- Número -->
                        <div>
                            <label for="number" class="block text-sm font-medium text-gray-700 mb-1">Número</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-home text-gray-400"></i>
                                </div>
                                <input type="text" id="number" name="cliente[number]"
                                    class="pl-10 w-full px-4 py-3 rounded-lg input-effect border border-gray-300 focus:border-purple-500 focus:outline-none @error('cliente.number') border-red-500 @enderror"
                                    placeholder="Nº" required
                                    value="{{ old('cliente.number', $cliente->number ?? '') }}">
                            </div>
                            <p id="numberError"
                                class="text-red-500 text-xs mt-1 @error('cliente.number') '' @else hidden @enderror">
                                @error('cliente.number')
                                    {{ $message }}
                                @enderror
                            </p>
                        </div>
                        <!-- Complemento -->
                        <div>
                            <label for="complement"
                                class="block text-sm font-medium text-gray-700 mb-1">Complemento</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-building text-gray-400"></i>
                                </div>
                                <input type="text" id="complement" name="cliente[complement]"
                                    class="pl-10 w-full px-4 py-3 rounded-lg input-effect border border-gray-300 focus:border-purple-500 focus:outline-none"
                                    placeholder="Apto, bloco, etc."
                                    value="{{ old('cliente.complement', $cliente->complement ?? '') }}">
                            </div>
                        </div>
                    </div>
                </div>
                <button type="submit" id="submitBtn"
                    class="w-full gradient-bg text-white py-3 px-4 rounded-lg font-semibold btn-hover focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 flex items-center justify-center">
                    <span id="btnText">Salvar Alterações</span>
                    <i id="btnSpinner" class="fas fa-spinner fa-spin ml-2 hidden"></i>
                </button>
            </form>
        </div>
    </div>
</div>
<script src="{{ asset('js/register-form.js') }}"></script>
<script src="{{ asset('js/dark-mode-toggle.js') }}"></script>

<!-- Script para gerenciar Skills -->
<script>
    let skills = [];

    // Carrega skills existentes
    document.addEventListener('DOMContentLoaded', function() {
        const skillsHidden = document.getElementById('skills_hidden');
        if (skillsHidden && skillsHidden.value) {
            try {
                skills = JSON.parse(skillsHidden.value) || [];
                renderSkills();
            } catch (e) {
                skills = [];
            }
        }
    });

    function adicionarSkill(event) {
        if (event.key === 'Enter') {
            event.preventDefault();
            const input = event.target;
            const skill = input.value.trim();

            if (skill && !skills.includes(skill)) {
                skills.push(skill);
                input.value = '';
                renderSkills();
                updateHiddenInput();
            }
        }
    }

    function removerSkill(index) {
        skills.splice(index, 1);
        renderSkills();
        updateHiddenInput();
    }

    function renderSkills() {
        const container = document.getElementById('skills-container');
        if (!container) return;

        container.innerHTML = '';
        skills.forEach((skill, index) => {
            const skillElement = document.createElement('span');
            skillElement.className =
                'bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm flex items-center';
            skillElement.innerHTML = `
                    ${skill}
                    <button type="button" onclick="removerSkill(${index})" class="ml-2 text-blue-600 hover:text-blue-800">
                        <i class="fas fa-times"></i>
                    </button>
                `;
            container.appendChild(skillElement);
        });
    }

    function updateHiddenInput() {
        const hiddenInput = document.getElementById('skills_hidden');
        if (hiddenInput) {
            hiddenInput.value = JSON.stringify(skills);
        }
    }
</script>

<script>
    // Formatação do CNPJ
    document.addEventListener('DOMContentLoaded', function() {
        const cnpjInput = document.getElementById('cnpj');
        if (cnpjInput) {
            cnpjInput.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, '');
                value = value.replace(/^(\d{2})(\d)/, '$1.$2');
                value = value.replace(/^(\d{2})\.(\d{3})(\d)/, '$1.$2.$3');
                value = value.replace(/\.(\d{3})(\d)/, '.$1/$2');
                value = value.replace(/(\d{4})(\d)/, '$1-$2');
                e.target.value = value;
            });
        }
    });
</script>