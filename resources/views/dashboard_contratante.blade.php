@extends('layouts.app-home')
@section('title', 'Dashboard do Contratante')
@section('content')
    <div class="max-w-full mx-auto px-4 py-6">
        <h1 class="text-3xl font-bold mb-6 text-gray-800">Dashboard do Contratante</h1>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-4 gap-6 mb-6 justify-items-center">
            <a href="{{ route('dashboard.contratante.detalhes', ['tipo' => 'colaboradores']) }}" class="bg-white rounded-xl shadow p-5 flex flex-col items-center card-dashboard hover:bg-blue-50 transition">
                <i class="fas fa-users text-3xl text-blue-500 mb-2"></i>
                <span class="text-lg text-gray-500">Colaboradores Ativos</span>
                <span class="text-2xl font-bold text-gray-800">{{ $dados['colaboradores_ativos'] ?? 0 }}</span>
            </a>
            <a href="{{ route('dashboard.contratante.detalhes', ['tipo' => 'vagas']) }}" class="bg-white rounded-xl shadow p-5 flex flex-col items-center card-dashboard hover:bg-blue-50 transition">
                <i class="fas fa-briefcase text-3xl text-yellow-500 mb-2"></i>
                <span class="text-lg text-gray-500">Vagas Abertas</span>
                <span class="text-2xl font-bold text-gray-800">{{ $dados['vagas_abertas'] ?? 0 }}</span>
            </a>
            <a href="{{ route('dashboard.contratante.detalhes', ['tipo' => 'candidatos']) }}" class="bg-white rounded-xl shadow p-5 flex flex-col items-center card-dashboard hover:bg-blue-50 transition">
                <i class="fas fa-user-tie text-3xl text-purple-500 mb-2"></i>
                <span class="text-lg text-gray-500">Candidatos em Processo</span>
                <span class="text-2xl font-bold text-gray-800">{{ $dados['candidatos_em_processo'] ?? 0 }}</span>
            </a>
            <a href="{{ route('dashboard.contratante.detalhes', ['tipo' => 'tempo']) }}" class="bg-white rounded-xl shadow p-5 flex flex-col items-center card-dashboard hover:bg-blue-50 transition">
                <i class="fas fa-tasks text-3xl text-cyan-500 mb-2"></i>
                <span class="text-lg text-gray-500">Tempo Médio p/ Preencher Vaga</span>
                <span class="text-2xl font-bold text-gray-800">{{ $dados['tempo_medio_preencher'] ?? '0 dias' }}</span>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <a href="{{ route('dashboard.contratante.detalhes', ['tipo' => 'status_vagas']) }}" class="bg-white rounded-xl shadow p-5 block hover:bg-blue-50 transition">
                <h2 class="text-lg font-semibold mb-2 text-gray-700 flex items-center"><i class="fas fa-tasks mr-2 text-cyan-500"></i>Status das Vagas</h2>
                <div class="w-full flex justify-center items-center">
                    <canvas id="statusVagasChart" class="max-w-[260px] max-h-[180px] w-full h-auto"></canvas>
                </div>
                <ul class="mt-4 text-sm text-gray-600">
                    <li>Abertas: {{ $dados['vagas_abertas'] ?? 0 }}</li>
                    <li>Em análise: {{ $dados['vagas_em_analise'] ?? 0 }}</li>
                    <li>Fechadas: {{ $dados['vagas_fechadas'] ?? 0 }}</li>
                </ul>
            </a>
            <a href="{{ route('dashboard.contratante.detalhes', ['tipo' => 'candidatos_por_vaga']) }}" class="bg-white rounded-xl shadow p-5 block hover:bg-blue-50 transition">
                <h2 class="text-lg font-semibold mb-2 text-gray-700 flex items-center"><i class="fas fa-users mr-2 text-indigo-500"></i>Candidatos por Vaga</h2>
                <div class="w-full flex justify-center items-center">
                    <canvas id="candidatosPorVagaChart" class="max-w-[320px] max-h-[180px] w-full h-auto"></canvas>
                </div>
                <ul class="mt-4 text-sm text-gray-600">
                    @foreach(($dados['vagas_labels'] ?? []) as $i => $vaga)
                        <li>{{ $vaga }}: {{ $dados['candidatos_por_vaga'][$i] ?? 0 }} candidatos</li>
                    @endforeach
                </ul>
            </a>
        </div>

        <a href="{{ route('dashboard.contratante.detalhes', ['tipo' => 'etapas_processo']) }}" class="bg-white rounded-xl shadow p-5 mb-6 block hover:bg-blue-50 transition">
            <h2 class="text-lg font-semibold mb-2 text-gray-700 flex items-center"><i class="fas fa-layer-group mr-2 text-green-500"></i>Etapas do Processo Seletivo</h2>
            <div class="w-full flex justify-center items-center">
                <canvas id="etapasProcessoChart" class="max-w-[320px] max-h-[180px] w-full h-auto"></canvas>
            </div>
            <ul class="mt-4 text-sm text-gray-600">
                @foreach(($dados['etapas_labels'] ?? []) as $i => $etapa)
                    <li>{{ $etapa }}: {{ $dados['etapas_qtd'][$i] ?? 0 }} candidatos</li>
                @endforeach
            </ul>
        </a>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Exemplo de dados para os gráficos (substitua por dados reais do backend)
    const statusVagasData = {
        labels: ['Abertas', 'Em análise', 'Fechadas'],
        datasets: [{
            label: 'Status das Vagas',
            data: [{{ $dados['vagas_abertas'] ?? 0 }}, {{ $dados['vagas_em_analise'] ?? 0 }}, {{ $dados['vagas_fechadas'] ?? 0 }}],
            backgroundColor: ['#38bdf8', '#facc15', '#f87171'],
        }]
    };
    const candidatosPorVagaData = {
        labels: {!! json_encode($dados['vagas_labels'] ?? []) !!},
        datasets: [{
            label: 'Candidatos por Vaga',
            data: {!! json_encode($dados['candidatos_por_vaga'] ?? []) !!},
            backgroundColor: '#6366f1',
        }]
    };
    const etapasProcessoData = {
        labels: {!! json_encode($dados['etapas_labels'] ?? ['Triagem', 'Entrevista', 'Aprovação']) !!},
        datasets: [{
            label: 'Candidatos por Etapa',
            data: {!! json_encode($dados['etapas_qtd'] ?? [0,0,0]) !!},
            backgroundColor: ['#38bdf8', '#facc15', '#34d399'],
        }]
    };
    new Chart(document.getElementById('statusVagasChart'), {type: 'doughnut', data: statusVagasData});
    new Chart(document.getElementById('candidatosPorVagaChart'), {type: 'bar', data: candidatosPorVagaData});
    new Chart(document.getElementById('etapasProcessoChart'), {type: 'bar', data: etapasProcessoData});
</script>
@endpush
