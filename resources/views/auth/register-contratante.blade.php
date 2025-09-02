@extends('layouts.app')
@section('title', 'QuickHire - Cadastro')
@section('content')
    <div class="flex flex-col items-center justify-center min-h-[80vh] py-8">
        <div class="max-w-2xl w-full mx-auto">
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
                                <i class="fas fa-building text-3xl text-purple-600"></i>
                            </div>
                        </div>
                        <h1 class="text-2xl font-bold text-white">Crie sua conta de Contratante</h1>
                        <p class="text-purple-100 mt-1">Preencha os campos abaixo para cadastrar sua empresa</p>
                    </div>
                </div>
                <div class="px-8 py-6">
                    @include('auth.register-form-contratante')
                </div>
            </div>
        </div>
    </div>
@endsection
