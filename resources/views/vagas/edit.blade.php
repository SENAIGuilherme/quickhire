@extends('layouts.app-home')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="flex items-center mb-8">
        <a href="{{ route('vagas.index') }}" 
           class="text-blue-600 hover:text-blue-800 mr-4">
            <i class="fas fa-arrow-left text-xl"></i>
        </a>
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Editar Vaga</h1>
            <p class="text-gray-600 mt-2">{{ $vaga->titulo }}</p>
        </div>
    </div>

    <!-- Formulário -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-8">
        <form action="{{ route('vagas.update', $vaga) }}" method="POST">
            @csrf
            @method('PUT')
            
            <!-- Informações Básicas -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Informações Básicas</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label for="titulo" class="block text-sm font-medium text-gray-700 mb-2">
                            Título da Vaga *
                        </label>
                        <input type="text" id="titulo" name="titulo" value="{{ old('titulo', $vaga->titulo) }}" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Ex: Desenvolvedor Full Stack">
                        @error('titulo')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="localizacao" class="block text-sm font-medium text-gray-700 mb-2">
                            Localização *
                        </label>
                        <input type="text" id="localizacao" name="localizacao" value="{{ old('localizacao', $vaga->localizacao) }}" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Ex: São Paulo, SP">
                        @error('localizacao')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="nivel" class="block text-sm font-medium text-gray-700 mb-2">
                            Nível *
                        </label>
                        <select id="nivel" name="nivel" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Selecione o nível</option>
                            <option value="Júnior" {{ old('nivel', $vaga->nivel) === 'Júnior' ? 'selected' : '' }}>Júnior</option>
                            <option value="Pleno" {{ old('nivel', $vaga->nivel) === 'Pleno' ? 'selected' : '' }}>Pleno</option>
                            <option value="Sênior" {{ old('nivel', $vaga->nivel) === 'Sênior' ? 'selected' : '' }}>Sênior</option>
                            <option value="Especialista" {{ old('nivel', $vaga->nivel) === 'Especialista' ? 'selected' : '' }}>Especialista</option>
                        </select>
                        @error('nivel')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="tipo_contrato" class="block text-sm font-medium text-gray-700 mb-2">
                            Tipo de Contrato *
                        </label>
                        <select id="tipo_contrato" name="tipo_contrato" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Selecione o tipo</option>
                            <option value="CLT" {{ old('tipo_contrato', $vaga->tipo_contrato) === 'CLT' ? 'selected' : '' }}>CLT</option>
                            <option value="PJ" {{ old('tipo_contrato', $vaga->tipo_contrato) === 'PJ' ? 'selected' : '' }}>PJ</option>
                            <option value="Estágio" {{ old('tipo_contrato', $vaga->tipo_contrato) === 'Estágio' ? 'selected' : '' }}>Estágio</option>
                            <option value="Freelancer" {{ old('tipo_contrato', $vaga->tipo_contrato) === 'Freelancer' ? 'selected' : '' }}>Freelancer</option>
                            <option value="Temporário" {{ old('tipo_contrato', $vaga->tipo_contrato) === 'Temporário' ? 'selected' : '' }}>Temporário</option>
                        </select>
                        @error('tipo_contrato')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="regime_trabalho" class="block text-sm font-medium text-gray-700 mb-2">
                            Regime de Trabalho *
                        </label>
                        <select id="regime_trabalho" name="regime_trabalho" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Selecione o regime</option>
                            <option value="Presencial" {{ old('regime_trabalho', $vaga->regime_trabalho) === 'Presencial' ? 'selected' : '' }}>Presencial</option>
                            <option value="Remoto" {{ old('regime_trabalho', $vaga->regime_trabalho) === 'Remoto' ? 'selected' : '' }}>Remoto</option>
                            <option value="Híbrido" {{ old('regime_trabalho', $vaga->regime_trabalho) === 'Híbrido' ? 'selected' : '' }}>Híbrido</option>
                        </select>
                        @error('regime_trabalho')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Salário -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Remuneração</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="salario_min" class="block text-sm font-medium text-gray-700 mb-2">
                            Salário Mínimo (R$)
                        </label>
                        <input type="number" id="salario_min" name="salario_min" value="{{ old('salario_min', $vaga->salario_min) }}" 
                               step="0.01" min="0"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Ex: 3000.00">
                        @error('salario_min')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="salario_max" class="block text-sm font-medium text-gray-700 mb-2">
                            Salário Máximo (R$)
                        </label>
                        <input type="number" id="salario_max" name="salario_max" value="{{ old('salario_max', $vaga->salario_max) }}" 
                               step="0.01" min="0"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Ex: 5000.00">
                        @error('salario_max')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Descrição e Detalhes -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Descrição e Detalhes</h3>
                <div class="space-y-6">
                    <div>
                        <label for="descricao" class="block text-sm font-medium text-gray-700 mb-2">
                            Descrição da Vaga *
                        </label>
                        <textarea id="descricao" name="descricao" rows="6" required
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                  placeholder="Descreva as responsabilidades, atividades e o que a empresa oferece...">{{ old('descricao', $vaga->descricao) }}</textarea>
                        @error('descricao')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="requisitos" class="block text-sm font-medium text-gray-700 mb-2">
                            Requisitos
                        </label>
                        <textarea id="requisitos" name="requisitos" rows="4"
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                  placeholder="Liste os requisitos necessários para a vaga...">{{ old('requisitos', $vaga->requisitos) }}</textarea>
                        @error('requisitos')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="beneficios" class="block text-sm font-medium text-gray-700 mb-2">
                            Benefícios
                        </label>
                        <textarea id="beneficios" name="beneficios" rows="4"
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                  placeholder="Descreva os benefícios oferecidos...">{{ old('beneficios', $vaga->beneficios) }}</textarea>
                        @error('beneficios')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="skills" class="block text-sm font-medium text-gray-700 mb-2">
                            Habilidades (separadas por vírgula)
                        </label>
                        <input type="text" id="skills" name="skills" value="{{ old('skills', is_array($vaga->skills) ? implode(', ', $vaga->skills) : $vaga->skills) }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Ex: PHP, Laravel, JavaScript, MySQL">
                        @error('skills')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                        <p class="text-sm text-gray-500 mt-1">Separe as habilidades por vírgula</p>
                    </div>

                    <div>
                        <label for="data_limite" class="block text-sm font-medium text-gray-700 mb-2">
                            Data Limite para Candidaturas
                        </label>
                        <input type="date" id="data_limite" name="data_limite" 
                               value="{{ old('data_limite', $vaga->data_limite ? $vaga->data_limite->format('Y-m-d') : '') }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        @error('data_limite')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Botões -->
            <div class="flex justify-end gap-4">
                <a href="{{ route('vagas.show', $vaga) }}" 
                   class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition duration-200">
                    Cancelar
                </a>
                <button type="submit" 
                        class="px-6 py-3 bg-blue-500 hover:bg-blue-600 text-white rounded-lg transition duration-200">
                    Atualizar Vaga
                </button>
            </div>
        </form>
    </div>
</div>
@endsection