@extends('layouts.app-home')
@section('title', 'Usuários')
@section('content')
    <section class="flex flex-col items-center justify-center min-h-[70vh] py-8 px-2">
        <h2 class="text-3xl font-bold gradient-text mb-6">Usuários Cadastrados</h2>
        <form method="GET" action="{{ route('users.index') }}"
            class="flex items-center gap-2 bg-white shadow-md rounded-lg px-4 py-3 mb-8 w-full max-w-md">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar usuário por nome ou e-mail"
                class="flex-1 border-none outline-none bg-gray-50 rounded-lg px-3 py-2 text-gray-700 focus:ring-2 focus:ring-blue-400 transition input-effect" />
            <button type="submit"
                class="px-4 py-2 rounded-lg bg-gradient-to-r from-blue-500 to-purple-600 text-white font-bold btn-hover shadow hover:from-blue-600 hover:to-purple-700 transition-colors">Buscar</button>
        </form>
        <div class="w-full max-w-2xl overflow-x-auto rounded-xl shadow-xl bg-white">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gradient-to-r from-blue-500 to-purple-600">
                    <tr>
                        <th class="px-4 py-3 text-left font-bold text-white uppercase tracking-wider">ID</th>
                        <th class="px-4 py-3 text-left font-bold text-white uppercase tracking-wider">Nome</th>
                        <th class="px-4 py-3 text-left font-bold text-white uppercase tracking-wider">E-mail</th>
                        <th class="px-4 py-3 text-center font-bold text-white uppercase tracking-wider">Ações</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @foreach ($users as $user)
                        <tr class="hover:bg-blue-50 {{ $loop->even ? 'bg-gray-50' : '' }} transition-colors">
                            <td class="px-4 py-3 whitespace-nowrap text-gray-700">{{ $user->id }}</td>
                            <td class="px-4 py-3 whitespace-nowrap font-semibold">{{ $user->name }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-gray-700">{{ $user->email }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-center flex gap-2 justify-center items-center">
                                <a href="{{ route('users.edit', ['user' => $user->id, 'redirect_to' => url()->current()]) }}"
                                    class="px-3 py-1 rounded bg-blue-500 text-white text-xs font-bold btn-hover shadow hover:bg-blue-600 transition-colors">Editar</a>
                                <a href="{{ route('users.show', $user->id) }}"
                                    class="px-3 py-1 rounded bg-green-500 text-white text-xs font-bold btn-hover shadow hover:bg-green-600 transition-colors">Exibir
                                    Tudo</a>
                                <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="px-3 py-1 rounded bg-red-500 text-white text-xs font-bold btn-hover shadow hover:bg-red-600 transition-colors">Excluir</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
