@extends('layouts.app-home')
@section('title', 'Detalhes do Usuário')
@section('content')
    <section class="flex flex-col items-center justify-center min-h-[70vh] py-8 px-4">
        <div class="w-full max-w-4xl bg-white rounded-xl shadow-xl p-6">
            <h2 class="text-3xl font-bold gradient-text mb-6">Detalhes do Usuário</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Informações do Usuário -->
                <div class="bg-gray-50 p-4 rounded-lg">
                    <h3 class="text-xl font-semibold mb-4 text-blue-600">Informações Básicas</h3>
                    <div class="space-y-3">
                        <p><span class="font-bold">ID:</span> {{ $user->id }}</p>
                        <p><span class="font-bold">Nome:</span> {{ $user->name ?? 'Não informado' }}</p>
                        <p><span class="font-bold">Email:</span> {{ $user->email ?? 'Não informado' }}</p>
                        <p><span class="font-bold">Tipo:</span> {{ $user->type ?? 'Não informado' }}</p>
                        <p><span class="font-bold">Criado em:</span> {{ $user->created_at ? $user->created_at->format('d/m/Y H:i') : 'Não informado' }}</p>
                    </div>
                </div>

                <!-- Informações do Cliente (se existir) -->
                @if($user->cliente)
                <div class="bg-gray-50 p-4 rounded-lg">
                    <h3 class="text-xl font-semibold mb-4 text-green-600">Informações do Cliente</h3>
                    <div class="space-y-3">
                        <p><span class="font-bold">CPF:</span> {{ $user->cliente->cpf ?? 'Não informado' }}</p>
                        <p><span class="font-bold">Telefone:</span> {{ $user->cliente->phone ?? 'Não informado' }}</p>
                        <p><span class="font-bold">CEP:</span> {{ $user->cliente->cep ?? 'Não informado' }}</p>
                        <p><span class="font-bold">Estado:</span> {{ $user->cliente->state ?? 'Não informado' }}</p>
                        <p><span class="font-bold">Cidade:</span> {{ $user->cliente->city ?? 'Não informado' }}</p>
                        <p><span class="font-bold">Rua:</span> {{ $user->cliente->street ?? 'Não informado' }}</p>
                        <p><span class="font-bold">Número:</span> {{ $user->cliente->number ?? 'Não informado' }}</p>
                        <p><span class="font-bold">Complemento:</span> {{ $user->cliente->complement ?? 'Não informado' }}</p>
                    </div>
                </div>

                <!-- Informações do Perfil (se existir) -->
                @if($user->cliente && $user->cliente->profile)
                <div class="bg-gray-50 p-4 rounded-lg mt-4">
                    <h3 class="text-xl font-semibold mb-4 text-blue-600">Perfil</h3>
                    <div class="space-y-3">
                        @if($user->cliente->profile->photo)
                            <div class="mb-4">
                                <img src="{{ asset('storage/' . $user->cliente->profile->photo) }}" 
                                     alt="Foto do perfil"
                                     class="w-32 h-32 rounded-full object-cover">
                            </div>
                        @endif
                        <p><span class="font-bold">Gênero:</span> {{ $user->cliente->profile->gender ?? 'Não informado' }}</p>
                        <p><span class="font-bold">Data de Nascimento:</span> {{ $user->cliente->profile->birthDate ? date('d/m/Y', strtotime($user->cliente->profile->birthDate)) : 'Não informado' }}</p>
                        <p><span class="font-bold">Sobre:</span> {{ $user->cliente->profile->about ?? 'Não informado' }}</p>
                    </div>
                </div>
                @endif

                <!-- Informações do Candidato (se existir) -->
                @if($user->cliente->candidato)
                <div class="bg-gray-50 p-4 rounded-lg mt-4">
                    <h3 class="text-xl font-semibold mb-4 text-purple-600">Informações do Candidato</h3>
                    <div class="space-y-3">
                        <p><span class="font-bold">Tipo de Conta:</span> Candidato</p>
                        <p><span class="font-bold">ID do Candidato:</span> {{ $user->cliente->candidato->id }}</p>
                        <!-- Adicione outros campos específicos do candidato aqui -->
                    </div>
                </div>
                @endif

                <!-- Informações do Contratante (se existir) -->
                @if($user->cliente->contratante)
                <div class="bg-gray-50 p-4 rounded-lg mt-4">
                    <h3 class="text-xl font-semibold mb-4 text-indigo-600">Informações do Contratante</h3>
                    <div class="space-y-3">
                        <p><span class="font-bold">Empresa:</span> {{ $user->cliente->contratante->company ?? 'Não informado' }}</p>
                        <p><span class="font-bold">CNPJ:</span> {{ $user->cliente->contratante->cnpj ?? 'Não informado' }}</p>
                        <p><span class="font-bold">Cargo:</span> {{ $user->cliente->contratante->role ?? 'Não informado' }}</p>
                        <p><span class="font-bold">Departamento:</span> {{ $user->cliente->contratante->department ?? 'Não informado' }}</p>
                    </div>
                </div>
                @endif
                @endif
            </div>

            <!-- Botões de Ação -->
            <div class="mt-8 flex justify-center gap-4">
                <a href="{{ route('users.index') }}" 
                   class="px-6 py-2 rounded bg-gray-500 text-white font-bold btn-hover shadow hover:bg-gray-600 transition-colors">
                    Voltar
                </a>
            </div>
        </div>
    </section>
@endsection
