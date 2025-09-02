@extends('layouts.app-home')
@section('title', 'QuickHire - Dashboard')
@section('content')
    <div class="max-w-full mx-auto px-4 py-6">
        <h1 class="text-3xl font-bold mb-6 text-gray-800">Dashboard</h1>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-4 gap-6 mb-6 justify-items-center">
            <div class="bg-white rounded-xl shadow p-5 flex flex-col items-center card-dashboard">
                <i class="fas fa-users text-3xl text-blue-500 mb-2"></i>
                <span class="text-lg text-gray-500">Usuários</span>
                <span class="text-2xl font-bold text-gray-800">{{ $dados['usuarios'] }}</span>
            </div>
            <div class="bg-white rounded-xl shadow p-5 flex flex-col items-center card-dashboard">
                <i class="fas fa-user-check text-3xl text-green-500 mb-2"></i>
                <span class="text-lg text-gray-500">Usuários Contratados</span>
                <span class="text-2xl font-bold text-gray-800">{{ $dados['usuarios_contratados'] ?? 0 }}</span>
            </div>
            <div class="bg-white rounded-xl shadow p-5 flex flex-col items-center card-dashboard">
                <i class="fas fa-user-friends text-3xl text-indigo-400 mb-2"></i>
                <span class="text-lg text-gray-500">Clientes</span>
                <span class="text-2xl font-bold text-gray-800">{{ $dados['clientes'] }}</span>
            </div>
            <div class="bg-white rounded-xl shadow p-5 flex flex-col items-center card-dashboard">
                <i class="fas fa-user-graduate text-3xl text-pink-500 mb-2"></i>
                <span class="text-lg text-gray-500">Candidatos</span>
                <span class="text-2xl font-bold text-gray-800">{{ $dados['candidatos'] }}</span>
            </div>
            <div class="bg-white rounded-xl shadow p-5 flex flex-col items-center card-dashboard">
                <i class="fas fa-user-tie text-3xl text-purple-500 mb-2"></i>
                <span class="text-lg text-gray-500">Contratantes</span>
                <span class="text-2xl font-bold text-gray-800">{{ $dados['contratantes'] }}</span>
            </div>
            <div class="bg-white rounded-xl shadow p-5 flex flex-col items-center card-dashboard">
                <i class="fas fa-briefcase text-3xl text-yellow-500 mb-2"></i>
                <span class="text-lg text-gray-500">Vagas</span>
                <span class="text-2xl font-bold text-gray-800">{{ $dados['vagas'] }}</span>
            </div>
            <div class="bg-white rounded-xl shadow p-5 flex flex-col items-center card-dashboard">
                <i class="fas fa-robot text-3xl text-orange-500 mb-2"></i>
                <span class="text-lg text-gray-500">Sucesso IA Match</span>
                <span class="text-2xl font-bold text-gray-800">{{ $dados['taxa_sucesso_ia'] ?? '0%' }}</span>
            </div>
            <div class="bg-white rounded-xl shadow p-5 flex flex-col items-center card-dashboard">
                <i class="fas fa-chart-line text-3xl text-cyan-500 mb-2"></i>
                <span class="text-lg text-gray-500">Acessos ao Sistema</span>
                <span class="text-2xl font-bold text-gray-800">{{ $dados['acessos'] ?? 1523 }}</span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div class="bg-white rounded-xl shadow p-5">
                <h2 class="text-lg font-semibold mb-2 text-gray-700">Evolução de Matches</h2>
                <canvas id="matchesChart"></canvas>
            </div>
            <div class="bg-white rounded-xl shadow p-5">
                <h2 class="text-lg font-semibold mb-2 text-gray-700">Taxa de Sucesso da IA</h2>
                <canvas id="sucessoIaChart"></canvas>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <div class="bg-white rounded-xl shadow p-5">
                <h2 class="text-lg font-semibold mb-2 text-gray-700">Crescimento de Usuários</h2>
                <canvas id="usuariosChart"></canvas>
            </div>
            <div class="bg-white rounded-xl shadow p-5">
                <h2 class="text-lg font-semibold mb-2 text-gray-700">Crescimento de Empresas</h2>
                <canvas id="empresasChart"></canvas>
            </div>
            <div class="bg-white rounded-xl shadow p-5">
                <h2 class="text-lg font-semibold mb-2 text-gray-700">Crescimento de Vagas</h2>
                <canvas id="vagasChart"></canvas>
            </div>
        </div>

        <div class="flex justify-end">
            <a href="{{ route('dashboard.export') }}"
                class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded shadow">Exportar para
                Excel</a>
        </div>
    </div>
@endsection

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Exemplo de como inserir dados reais para os gráficos
        window.quickhireDashboardData = {
            matchesData: {labels: ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun'], data: [12, 28, 35, 45, 60, 80]},
            sucessoIaData: {labels: ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun'], data: [55, 68, 77, 82, 91, 97]},
            usuariosData: {labels: ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun'], data: [120, 180, 250, 320, 400, 500]},
            empresasData: {labels: ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun'], data: [8, 14, 20, 27, 35, 42]},
            vagasData: {labels: ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun'], data: [25, 38, 50, 48, 65, 75]}
        };

        document.addEventListener('DOMContentLoaded', function() {
            let matchesData = {labels: ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun'], data: [10, 25, 40, 30, 50, 60]};
            let sucessoIaData = {labels: ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun'], data: [60, 70, 80, 75, 90, 95]};
            let usuariosData = {labels: ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun'], data: [100, 150, 200, 250, 300, 400]};
            let empresasData = {labels: ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun'], data: [5, 10, 15, 20, 25, 30]};
            let vagasData = {labels: ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun'], data: [20, 30, 40, 35, 50, 60]};

            // Permite sobrescrever os dados fictícios com dados reais, se definidos em window.quickhireDashboardData
            if (window.quickhireDashboardData) {
                if (window.quickhireDashboardData.matchesData) matchesData = window.quickhireDashboardData.matchesData;
                if (window.quickhireDashboardData.sucessoIaData) sucessoIaData = window.quickhireDashboardData.sucessoIaData;
                if (window.quickhireDashboardData.usuariosData) usuariosData = window.quickhireDashboardData.usuariosData;
                if (window.quickhireDashboardData.empresasData) empresasData = window.quickhireDashboardData.empresasData;
                if (window.quickhireDashboardData.vagasData) vagasData = window.quickhireDashboardData.vagasData;
            }

            if(document.getElementById('matchesChart')) {
                new Chart(document.getElementById('matchesChart'), {
                    type: 'line',
                    data: {
                        labels: matchesData.labels || [],
                        datasets: [{
                            label: 'Matches realizados',
                            data: matchesData.data || [],
                            borderColor: '#6366f1',
                            backgroundColor: 'rgba(99,102,241,0.1)',
                            fill: true
                        }]
                    },
                    options: {responsive: true}
                });
            }
            if(document.getElementById('sucessoIaChart')) {
                new Chart(document.getElementById('sucessoIaChart'), {
                    type: 'bar',
                    data: {
                        labels: sucessoIaData.labels || [],
                        datasets: [{
                            label: 'Taxa de Sucesso (%)',
                            data: sucessoIaData.data || [],
                            backgroundColor: '#f59e42'
                        }]
                    },
                    options: {responsive: true}
                });
            }
            if(document.getElementById('usuariosChart')) {
                new Chart(document.getElementById('usuariosChart'), {
                    type: 'line',
                    data: {
                        labels: usuariosData.labels || [],
                        datasets: [{
                            label: 'Usuários',
                            data: usuariosData.data || [],
                            borderColor: '#2563eb',
                            backgroundColor: 'rgba(37,99,235,0.1)',
                            fill: true
                        }]
                    },
                    options: {responsive: true}
                });
            }
            if(document.getElementById('empresasChart')) {
                new Chart(document.getElementById('empresasChart'), {
                    type: 'line',
                    data: {
                        labels: empresasData.labels || [],
                        datasets: [{
                            label: 'Empresas',
                            data: empresasData.data || [],
                            borderColor: '#10b981',
                            backgroundColor: 'rgba(16,185,129,0.1)',
                            fill: true
                        }]
                    },
                    options: {responsive: true}
                });
            }
            if(document.getElementById('vagasChart')) {
                new Chart(document.getElementById('vagasChart'), {
                    type: 'line',
                    data: {
                        labels: vagasData.labels || [],
                        datasets: [{
                            label: 'Vagas',
                            data: vagasData.data || [],
                            borderColor: '#fbbf24',
                            backgroundColor: 'rgba(251,191,36,0.1)',
                            fill: true
                        }]
                    },
                    options: {responsive: true}
                });
            }
        });
    </script>
