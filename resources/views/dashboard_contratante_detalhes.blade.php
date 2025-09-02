@extends('layouts.app-home')
@section('title', 'Detalhes do Dashboard do Contratante')
@section('content')
<div class="max-w-4xl mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold mb-6 text-gray-800">Detalhes do Dashboard</h1>
    <div class="bg-white rounded-xl shadow p-6 mb-6">
        <h2 class="text-xl font-semibold mb-4 text-blue-600">{{ $detalhe_titulo ?? '' }}</h2>
        <div class="prose">{!! $detalhe_conteudo ?? '' !!}</div>
    </div>
    <a href="{{ route('dashboard.contratante') }}" class="text-blue-500 hover:underline">&larr; Voltar ao Dashboard</a>
</div>
@endsection
