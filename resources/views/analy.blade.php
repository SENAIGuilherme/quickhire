@extends('layouts.app')

@section('content')
    <!DOCTYPE html>
    <html lang="pt-BR">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Sistema de Análise Comportamental em Entrevistas - IA Interview Analyzer</title>
        <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.0/css/all.min.css">
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <style>
            .gaze-point {
                position: absolute;
                width: 8px;
                height: 8px;
                background: #ff4444;
                border-radius: 50%;
                transform: translate(-50%, -50%);
                animation: pulse 1s infinite;
            }

            @keyframes pulse {
                0% {
                    opacity: 1;
                    transform: translate(-50%, -50%) scale(1);
                }

                50% {
                    opacity: 0.7;
                    transform: translate(-50%, -50%) scale(1.2);
                }

                100% {
                    opacity: 1;
                    transform: translate(-50%, -50%) scale(1);
                }
            }

            .emotion-indicator {
                transition: all 0.3s ease;
            }

            .video-container {
                position: relative;
                border: 2px solid #4f46e5;
                border-radius: 8px;
                overflow: hidden;
            }

            .alert-flash {
                animation: flash 0.5s ease-in-out;
            }

            @keyframes flash {

                0%,
                100% {
                    background-color: transparent;
                }

                50% {
                    background-color: rgba(239, 68, 68, 0.2);
                }
            }

            .calibration-point {
                position: absolute;
                width: 20px;
                height: 20px;
                background: #10b981;
                border-radius: 50%;
                transform: translate(-50%, -50%);
                cursor: pointer;
                animation: calibration-pulse 1.5s infinite;
            }

            @keyframes calibration-pulse {

                0%,
                100% {
                    transform: translate(-50%, -50%) scale(1);
                    opacity: 1;
                }

                50% {
                    transform: translate(-50%, -50%) scale(1.3);
                    opacity: 0.7;
                }
            }
        </style>
    </head>

    <body class="bg-gray-50 p-4">
        <div class="container">
            <div class="max-w-7xl mx-auto">
                <!-- Header -->
                <header class="bg-white rounded-lg shadow-sm p-6 mb-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-3xl font-bold text-gray-900">
                                <i class="fas fa-eye text-blue-600 mr-3"></i>
                                IA Interview Analyzer
                            </h1>
                            <p class="text-gray-600 mt-2">Sistema de Análise Comportamental em Entrevistas com IA</p>
                        </div>
                        <div class="flex items-center space-x-4">
                            <div class="text-center">
                                <div id="sessionTimer" class="text-2xl font-bold text-blue-600">00:00</div>
                                <div class="text-sm text-gray-500">Tempo de Sessão</div>
                            </div>
                            <div class="text-center">
                                <div id="alertCount" class="text-2xl font-bold text-red-600">0</div>
                                <div class="text-sm text-gray-500">Alertas</div>
                            </div>
                        </div>
                    </div>
                </header>
                <!-- Privacy Notice -->
                <div id="privacyNotice" class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-exclamation-triangle text-yellow-400"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-yellow-700">
                                <strong>Aviso de Privacidade:</strong> Esta entrevista está sendo monitorada por
                                Inteligência
                                Artificial para análise comportamental.
                                Seus movimentos oculares e expressões faciais serão analisados para fins de avaliação.
                                Clique em
                                "Aceitar e Continuar" para prosseguir.
                            </p>
                            <button id="acceptPrivacy"
                                class="mt-3 bg-yellow-400 hover:bg-yellow-500 text-yellow-800 font-medium py-2 px-4 rounded">
                                Aceitar e Continuar
                            </button>
                        </div>
                    </div>
                </div>
                <!-- Main Content -->
                <div id="mainContent" class="hidden">
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <!-- Video Analysis Panel -->
                        <div class="lg:col-span-2">
                            <div class="bg-white rounded-lg shadow-sm p-6">
                                <h2 class="text-xl font-semibold mb-4">
                                    <i class="fas fa-video text-blue-600 mr-2"></i>
                                    Análise em Tempo Real
                                </h2>
                                <!-- Calibration Phase -->
                                <div id="calibrationPanel" class="mb-6">
                                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4">
                                        <h3 class="font-medium text-blue-800 mb-2">Calibração do Sistema</h3>
                                        <p class="text-blue-700 text-sm mb-3">
                                            Clique nos pontos verdes na ordem indicada para calibrar o rastreamento ocular.
                                        </p>
                                        <div class="flex items-center justify-between">
                                            <span class="text-sm text-blue-600">Ponto <span id="calibrationStep">1</span> de
                                                5</span>
                                            <button id="startCalibration"
                                                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm">
                                                Iniciar Calibração
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <!-- Video Container -->
                                <div class="video-container relative mb-4" style="height: 400px;">
                                    <video id="videoElement" width="100%" height="100%" autoplay muted
                                        style="object-fit: cover;"></video>
                                    <canvas id="overlayCanvas" width="640" height="400"
                                        class="absolute top-0 left-0 w-full h-full pointer-events-none"></canvas>
                                    <div id="gazePoint" class="gaze-point hidden"></div>
                                    <div id="calibrationPoints" class="absolute inset-0 hidden">
                                        <div class="calibration-point" style="top: 20%; left: 20%;" data-point="1"></div>
                                        <div class="calibration-point" style="top: 20%; left: 80%;" data-point="2"></div>
                                        <div class="calibration-point" style="top: 50%; left: 50%;" data-point="3"></div>
                                        <div class="calibration-point" style="top: 80%; left: 20%;" data-point="4"></div>
                                        <div class="calibration-point" style="top: 80%; left: 80%;" data-point="5"></div>
                                    </div>
                                </div>
                                <!-- Controls -->
                                <div class="flex items-center justify-between">
                                    <div class="flex space-x-3">
                                        <button id="startAnalysis"
                                            class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded disabled:opacity-50"
                                            disabled>
                                            <i class="fas fa-play mr-2"></i>Iniciar Análise
                                        </button>
                                        <button id="stopAnalysis"
                                            class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded hidden">
                                            <i class="fas fa-stop mr-2"></i>Parar Análise
                                        </button>
                                        <button id="pauseAnalysis"
                                            class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded hidden">
                                            <i class="fas fa-pause mr-2"></i>Pausar
                                        </button>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <span class="text-sm text-gray-500">Status:</span>
                                        <span id="systemStatus"
                                            class="px-2 py-1 rounded text-xs bg-gray-200 text-gray-700">Aguardando</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Real-time Metrics Panel -->
                        <div class="space-y-6">
                            <!-- Current Emotion -->
                            <div class="bg-white rounded-lg shadow-sm p-6">
                                <h3 class="text-lg font-semibold mb-4">
                                    <i class="fas fa-smile text-yellow-500 mr-2"></i>
                                    Emoção Atual
                                </h3>
                                <div id="currentEmotion" class="text-center">
                                    <div class="text-4xl mb-2">😐</div>
                                    <div class="text-lg font-medium text-gray-700">Neutro</div>
                                    <div class="text-sm text-gray-500 mt-1">Confiança: 0%</div>
                                </div>
                            </div>
                            <!-- Gaze Status -->
                            <div class="bg-white rounded-lg shadow-sm p-6">
                                <h3 class="text-lg font-semibold mb-4">
                                    <i class="fas fa-crosshairs text-blue-500 mr-2"></i>
                                    Status do Olhar
                                </h3>
                                <div class="space-y-3">
                                    <div class="flex justify-between items-center">
                                        <span class="text-sm text-gray-600">Direção:</span>
                                        <span id="gazeDirection" class="font-medium">Centro</span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-sm text-gray-600">Tempo fora do centro:</span>
                                        <span id="offCenterTime" class="font-medium">0s</span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-sm text-gray-600">Desvios totais:</span>
                                        <span id="totalDeviations" class="font-medium">0</span>
                                    </div>
                                </div>
                            </div>
                            <!-- Alerts -->
                            <div class="bg-white rounded-lg shadow-sm p-6">
                                <h3 class="text-lg font-semibold mb-4">
                                    <i class="fas fa-bell text-red-500 mr-2"></i>
                                    Alertas Recentes
                                </h3>
                                <div id="alertsList" class="space-y-2 max-h-40 overflow-y-auto">
                                    <div class="text-sm text-gray-500 italic">Nenhum alerta ainda</div>
                                </div>
                            </div>
                            <!-- Behavioral Indicators -->
                            <div class="bg-white rounded-lg shadow-sm p-6">
                                <h3 class="text-lg font-semibold mb-4">
                                    <i class="fas fa-brain text-purple-500 mr-2"></i>
                                    Indicadores Comportamentais
                                </h3>
                                <div class="space-y-3">
                                    <div>
                                        <div class="flex justify-between text-sm mb-1">
                                            <span>Nervosismo</span>
                                            <span id="nervousnessLevel">0%</span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2">
                                            <div id="nervousnessBar" class="bg-orange-500 h-2 rounded-full"
                                                style="width: 0%"></div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="flex justify-between text-sm mb-1">
                                            <span>Confiança</span>
                                            <span id="confidenceLevel">50%</span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2">
                                            <div id="confidenceBar" class="bg-green-500 h-2 rounded-full"
                                                style="width: 50%">
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="flex justify-between text-sm mb-1">
                                            <span>Atenção</span>
                                            <span id="attentionLevel">70%</span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2">
                                            <div id="attentionBar" class="bg-blue-500 h-2 rounded-full"
                                                style="width: 70%">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Analytics Dashboard -->
                    <div class="mt-8">
                        <div class="bg-white rounded-lg shadow-sm p-6">
                            <h2 class="text-xl font-semibold mb-6">
                                <i class="fas fa-chart-line text-green-600 mr-2"></i>
                                Dashboard Analítico
                            </h2>
                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                                <!-- Emotion Timeline -->
                                <div>
                                    <h3 class="text-lg font-medium mb-4">Linha do Tempo das Emoções</h3>
                                    <div style="height: 300px;">
                                        <canvas id="emotionChart"></canvas>
                                    </div>
                                </div>
                                <!-- Gaze Pattern -->
                                <div>
                                    <h3 class="text-lg font-medium mb-4">Padrão de Movimentação Ocular</h3>
                                    <div style="height: 300px;">
                                        <canvas id="gazeChart"></canvas>
                                    </div>
                                </div>
                                <!-- Attention Metrics -->
                                <div>
                                    <h3 class="text-lg font-medium mb-4">Métricas de Atenção</h3>
                                    <div style="height: 300px;">
                                        <canvas id="attentionChart"></canvas>
                                    </div>
                                </div>
                                <!-- Behavioral Score -->
                                <div>
                                    <h3 class="text-lg font-medium mb-4">Score Comportamental</h3>
                                    <div style="height: 300px;">
                                        <canvas id="behaviorChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Final Report -->
                    <div class="mt-8">
                        <div class="bg-white rounded-lg shadow-sm p-6">
                            <h2 class="text-xl font-semibold mb-6">
                                <i class="fas fa-file-alt text-indigo-600 mr-2"></i>
                                Relatório Final da Entrevista
                            </h2>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                                <!-- Summary Stats -->
                                <div class="bg-blue-50 rounded-lg p-4">
                                    <h4 class="font-medium text-blue-800 mb-2">Resumo da Sessão</h4>
                                    <div class="space-y-2 text-sm">
                                        <div class="flex justify-between">
                                            <span>Duração:</span>
                                            <span id="finalDuration" class="font-medium">--</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span>Total de Alertas:</span>
                                            <span id="finalAlerts" class="font-medium">--</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span>Tempo de Atenção:</span>
                                            <span id="finalAttentionTime" class="font-medium">--</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="bg-green-50 rounded-lg p-4">
                                    <h4 class="font-medium text-green-800 mb-2">Pontos Positivos</h4>
                                    <ul id="positivePoints" class="text-sm space-y-1 text-green-700">
                                        <li>• Manteve contato visual adequado</li>
                                        <li>• Demonstrou confiança</li>
                                        <li>• Expressões faciais apropriadas</li>
                                    </ul>
                                </div>
                                <div class="bg-yellow-50 rounded-lg p-4">
                                    <h4 class="font-medium text-yellow-800 mb-2">Áreas de Atenção</h4>
                                    <ul id="attentionAreas" class="text-sm space-y-1 text-yellow-700">
                                        <li>• Momentos de nervosismo detectados</li>
                                        <li>• Alguns desvios de olhar</li>
                                        <li>• Variações na atenção</li>
                                    </ul>
                                </div>
                            </div>
                            <!-- Detailed Analysis -->
                            <div class="prose max-w-none">
                                <h3 class="text-lg font-medium mb-4">Análise Detalhada</h3>
                                <div id="detailedAnalysis" class="space-y-4 text-gray-700">
                                    <p><strong>Comportamento Geral:</strong> O candidato apresentou um comportamento dentro
                                        dos
                                        padrões esperados para uma entrevista, com momentos de naturalidade e alguns
                                        indicadores
                                        de nervosismo típicos da situação.</p>
                                    <p><strong>Movimentação Ocular:</strong> O padrão de movimentação ocular mostrou
                                        predominantemente foco na região central da tela, indicando atenção ao
                                        entrevistador.
                                        Foram detectados alguns desvios laterais, típicos de processos de reflexão.</p>
                                    <p><strong>Expressões Faciais:</strong> As expressões faciais variaram entre neutro e
                                        leve
                                        tensão, com momentos de sorriso genuíno. Não foram detectados sinais significativos
                                        de
                                        estresse excessivo ou comportamento suspeito.</p>
                                    <p><strong>Recomendações:</strong> O candidato demonstrou comportamento adequado para o
                                        contexto da entrevista. Recomenda-se considerar os aspectos técnicos e de
                                        competências
                                        em conjunto com esta análise comportamental para uma avaliação completa.</p>
                                </div>
                            </div>
                            <!-- Action Buttons -->
                            <div class="mt-8 flex space-x-4">
                                <button id="generateReport"
                                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded">
                                    <i class="fas fa-download mr-2"></i>Gerar Relatório Completo
                                </button>
                                <button id="newSession"
                                    class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-2 rounded">
                                    <i class="fas fa-plus mr-2"></i>Nova Sessão
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script>
            // Global variables
            let videoStream = null;
            let analysisActive = false;
            let calibrationComplete = false;
            let sessionStartTime = null;
            let sessionTimer = null;
            let alertCounter = 0;
            let currentCalibrationStep = 1;

            // Data storage
            let emotionData = [];
            let gazeData = [];
            let attentionData = [];
            let behaviorData = [];

            // DOM elements
            const privacyNotice = document.getElementById('privacyNotice');
            const mainContent = document.getElementById('mainContent');
            const videoElement = document.getElementById('videoElement');
            const acceptPrivacyBtn = document.getElementById('acceptPrivacy');
            const startCalibrationBtn = document.getElementById('startCalibration');
            const startAnalysisBtn = document.getElementById('startAnalysis');
            const stopAnalysisBtn = document.getElementById('stopAnalysis');
            const pauseAnalysisBtn = document.getElementById('pauseAnalysis');

            // Initialize application
            document.addEventListener('DOMContentLoaded', function() {
                setupEventListeners();
                initializeCharts();
            });

            function setupEventListeners() {
                acceptPrivacyBtn.addEventListener('click', acceptPrivacyAndStartCamera);
                startCalibrationBtn.addEventListener('click', startCalibration);
                startAnalysisBtn.addEventListener('click', startAnalysis);
                stopAnalysisBtn.addEventListener('click', stopAnalysis);
                pauseAnalysisBtn.addEventListener('click', pauseAnalysis);

                // Calibration points
                document.querySelectorAll('.calibration-point').forEach(point => {
                    point.addEventListener('click', handleCalibrationClick);
                });

                document.getElementById('generateReport').addEventListener('click', generateReport);
                document.getElementById('newSession').addEventListener('click', newSession);
            }

            async function acceptPrivacyAndStartCamera() {
                try {
                    videoStream = await navigator.mediaDevices.getUserMedia({
                        video: {
                            width: 640,
                            height: 480
                        },
                        audio: false
                    });
                    videoElement.srcObject = videoStream;

                    privacyNotice.classList.add('hidden');
                    mainContent.classList.remove('hidden');

                    updateSystemStatus('Câmera Conectada');
                } catch (error) {
                    console.error('Erro ao acessar câmera:', error);
                    alert('Não foi possível acessar a câmera. Verifique as permissões.');
                }
            }

            function startCalibration() {
                document.getElementById('calibrationPoints').classList.remove('hidden');
                startCalibrationBtn.textContent = 'Calibrando...';
                startCalibrationBtn.disabled = true;
                updateSystemStatus('Calibrando');

                // Highlight first calibration point
                highlightCalibrationPoint(1);
            }

            function highlightCalibrationPoint(pointNumber) {
                document.querySelectorAll('.calibration-point').forEach(point => {
                    point.style.background = '#10b981';
                });

                const currentPoint = document.querySelector(`[data-point="${pointNumber}"]`);
                if (currentPoint) {
                    currentPoint.style.background = '#f59e0b';
                    currentPoint.style.transform = 'translate(-50%, -50%) scale(1.3)';
                }
            }

            function handleCalibrationClick(event) {
                const pointNumber = parseInt(event.target.dataset.point);

                if (pointNumber === currentCalibrationStep) {
                    event.target.style.background = '#22c55e';
                    event.target.style.transform = 'translate(-50%, -50%) scale(1)';

                    currentCalibrationStep++;
                    document.getElementById('calibrationStep').textContent = currentCalibrationStep;

                    if (currentCalibrationStep <= 5) {
                        setTimeout(() => {
                            highlightCalibrationPoint(currentCalibrationStep);
                        }, 500);
                    } else {
                        // Calibration complete
                        setTimeout(() => {
                            document.getElementById('calibrationPoints').classList.add('hidden');
                            document.getElementById('calibrationPanel').classList.add('hidden');
                            startAnalysisBtn.disabled = false;
                            calibrationComplete = true;
                            updateSystemStatus('Calibração Completa');
                            showNotification('Calibração concluída com sucesso!', 'success');
                        }, 1000);
                    }
                }
            }

            function startAnalysis() {
                if (!calibrationComplete) {
                    alert('Por favor, complete a calibração primeiro.');
                    return;
                }

                analysisActive = true;
                sessionStartTime = Date.now();

                startAnalysisBtn.classList.add('hidden');
                stopAnalysisBtn.classList.remove('hidden');
                pauseAnalysisBtn.classList.remove('hidden');

                updateSystemStatus('Analisando');
                startSessionTimer();
                startRealTimeAnalysis();

                showNotification('Análise iniciada', 'info');
            }

            function stopAnalysis() {
                analysisActive = false;

                stopAnalysisBtn.classList.add('hidden');
                pauseAnalysisBtn.classList.add('hidden');
                startAnalysisBtn.classList.remove('hidden');
                startAnalysisBtn.textContent = 'Reiniciar Análise';

                updateSystemStatus('Análise Finalizada');
                clearInterval(sessionTimer);

                generateFinalReport();
                showNotification('Análise finalizada', 'success');
            }

            function pauseAnalysis() {
                analysisActive = !analysisActive;

                if (analysisActive) {
                    pauseAnalysisBtn.innerHTML = '<i class="fas fa-pause mr-2"></i>Pausar';
                    updateSystemStatus('Analisando');
                    startRealTimeAnalysis();
                } else {
                    pauseAnalysisBtn.innerHTML = '<i class="fas fa-play mr-2"></i>Retomar';
                    updateSystemStatus('Pausado');
                }
            }

            function startSessionTimer() {
                sessionTimer = setInterval(() => {
                    if (sessionStartTime) {
                        const elapsed = Math.floor((Date.now() - sessionStartTime) / 1000);
                        const minutes = Math.floor(elapsed / 60);
                        const seconds = elapsed % 60;
                        document.getElementById('sessionTimer').textContent =
                            `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
                    }
                }, 1000);
            }

            function startRealTimeAnalysis() {
                if (!analysisActive) return;

                // Simulate real-time analysis
                const analysisInterval = setInterval(() => {
                    if (!analysisActive) {
                        clearInterval(analysisInterval);
                        return;
                    }

                    performEmotionAnalysis();
                    performGazeAnalysis();
                    updateBehavioralIndicators();
                    updateCharts();

                }, 1000);
            }

            function performEmotionAnalysis() {
                const emotions = ['Neutro', 'Confiante', 'Nervoso', 'Pensativo', 'Sorrindo', 'Tenso'];
                const emotionEmojis = ['😐', '😊', '😰', '🤔', '😄', '😬'];
                const confidenceLevels = [65, 75, 45, 80, 90, 55];

                const randomIndex = Math.floor(Math.random() * emotions.length);
                const emotion = emotions[randomIndex];
                const emoji = emotionEmojis[randomIndex];
                const confidence = confidenceLevels[randomIndex] + Math.floor(Math.random() * 20) - 10;

                document.getElementById('currentEmotion').innerHTML = `
                <div class="text-4xl mb-2">${emoji}</div>
                <div class="text-lg font-medium text-gray-700">${emotion}</div>
                <div class="text-sm text-gray-500 mt-1">Confiança: ${Math.max(0, Math.min(100, confidence))}%</div>
            `;

                // Store data for charts
                emotionData.push({
                    time: Date.now() - sessionStartTime,
                    emotion: emotion,
                    confidence: confidence
                });

                // Limit data points
                if (emotionData.length > 60) emotionData.shift();
            }

            function performGazeAnalysis() {
                const directions = ['Centro', 'Esquerda', 'Direita', 'Cima', 'Baixo'];
                const weights = [70, 10, 10, 5, 5]; // Centro tem maior probabilidade

                const direction = weightedRandom(directions, weights);
                document.getElementById('gazeDirection').textContent = direction;

                // Update gaze point visualization
                const gazePoint = document.getElementById('gazePoint');
                const videoRect = videoElement.getBoundingClientRect();

                let x = videoRect.width * 0.5; // center
                let y = videoRect.height * 0.5; // center

                if (direction === 'Esquerda') x = videoRect.width * 0.2;
                if (direction === 'Direita') x = videoRect.width * 0.8;
                if (direction === 'Cima') y = videoRect.height * 0.2;
                if (direction === 'Baixo') y = videoRect.height * 0.8;

                gazePoint.style.left = x + 'px';
                gazePoint.style.top = y + 'px';
                gazePoint.classList.remove('hidden');

                // Check for alerts
                if (direction !== 'Centro') {
                    const offCenterTimeEl = document.getElementById('offCenterTime');
                    let currentTime = parseInt(offCenterTimeEl.textContent) + 1;
                    offCenterTimeEl.textContent = currentTime + 's';

                    if (currentTime > 5 && Math.random() > 0.7) {
                        triggerAlert('Desvio de olhar prolongado detectado');
                    }
                }

                // Store gaze data
                gazeData.push({
                    time: Date.now() - sessionStartTime,
                    direction: direction,
                    x: x / videoRect.width,
                    y: y / videoRect.height
                });

                if (gazeData.length > 120) gazeData.shift();
            }

            function updateBehavioralIndicators() {
                // Simulate behavioral metrics
                const nervousness = Math.max(0, Math.min(100,
                    30 + Math.sin(Date.now() / 10000) * 20 + Math.random() * 10));
                const confidence = Math.max(0, Math.min(100,
                    60 + Math.cos(Date.now() / 8000) * 15 + Math.random() * 10));
                const attention = Math.max(0, Math.min(100,
                    75 + Math.sin(Date.now() / 12000) * 20 + Math.random() * 5));

                document.getElementById('nervousnessLevel').textContent = Math.round(nervousness) + '%';
                document.getElementById('confidenceLevel').textContent = Math.round(confidence) + '%';
                document.getElementById('attentionLevel').textContent = Math.round(attention) + '%';

                document.getElementById('nervousnessBar').style.width = nervousness + '%';
                document.getElementById('confidenceBar').style.width = confidence + '%';
                document.getElementById('attentionBar').style.width = attention + '%';

                // Store behavioral data
                behaviorData.push({
                    time: Date.now() - sessionStartTime,
                    nervousness: nervousness,
                    confidence: confidence,
                    attention: attention
                });

                if (behaviorData.length > 120) behaviorData.shift();
            }

            function triggerAlert(message) {
                alertCounter++;
                document.getElementById('alertCount').textContent = alertCounter;
                document.getElementById('totalDeviations').textContent = alertCounter;

                // Add to alerts list
                const alertsList = document.getElementById('alertsList');
                const alertTime = new Date().toLocaleTimeString();

                const alertElement = document.createElement('div');
                alertElement.className = 'text-sm p-2 bg-red-50 border-l-4 border-red-400 text-red-700 rounded';
                alertElement.innerHTML = `<strong>${alertTime}</strong>: ${message}`;

                alertsList.insertBefore(alertElement, alertsList.firstChild);

                // Keep only last 5 alerts visible
                while (alertsList.children.length > 5) {
                    alertsList.removeChild(alertsList.lastChild);
                }

                // Visual alert effect
                document.body.classList.add('alert-flash');
                setTimeout(() => document.body.classList.remove('alert-flash'), 500);
            }

            function weightedRandom(items, weights) {
                let totalWeight = weights.reduce((sum, weight) => sum + weight, 0);
                let random = Math.random() * totalWeight;

                for (let i = 0; i < items.length; i++) {
                    if (random < weights[i]) {
                        return items[i];
                    }
                    random -= weights[i];
                }

                return items[0];
            }

            function updateSystemStatus(status) {
                const statusElement = document.getElementById('systemStatus');
                statusElement.textContent = status;

                // Update status color
                statusElement.className = 'px-2 py-1 rounded text-xs';
                if (status === 'Analisando') {
                    statusElement.className += ' bg-green-200 text-green-700';
                } else if (status === 'Pausado') {
                    statusElement.className += ' bg-yellow-200 text-yellow-700';
                } else if (status === 'Calibrando') {
                    statusElement.className += ' bg-blue-200 text-blue-700';
                } else {
                    statusElement.className += ' bg-gray-200 text-gray-700';
                }
            }

            function showNotification(message, type = 'info') {
                // Simple notification system (could be enhanced)
                const notification = document.createElement('div');
                notification.className = `fixed top-4 right-4 p-4 rounded-lg z-50 ${
                type === 'success' ? 'bg-green-100 text-green-800 border border-green-300' :
                type === 'error' ? 'bg-red-100 text-red-800 border border-red-300' :
                'bg-blue-100 text-blue-800 border border-blue-300'
            }`;
                notification.textContent = message;

                document.body.appendChild(notification);

                setTimeout(() => {
                    notification.remove();
                }, 3000);
            }

            // Chart initialization and updates
            let emotionChart, gazeChart, attentionChart, behaviorChart;

            function initializeCharts() {
                // Emotion Timeline Chart
                const emotionCtx = document.getElementById('emotionChart').getContext('2d');
                emotionChart = new Chart(emotionCtx, {
                    type: 'line',
                    data: {
                        labels: [],
                        datasets: [{
                            label: 'Confiança da Emoção',
                            data: [],
                            borderColor: 'rgb(99, 102, 241)',
                            backgroundColor: 'rgba(99, 102, 241, 0.1)',
                            tension: 0.4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                max: 100
                            }
                        }
                    }
                });

                // Gaze Pattern Chart
                const gazeCtx = document.getElementById('gazeChart').getContext('2d');
                gazeChart = new Chart(gazeCtx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Centro', 'Esquerda', 'Direita', 'Cima', 'Baixo'],
                        datasets: [{
                            data: [0, 0, 0, 0, 0],
                            backgroundColor: [
                                'rgb(34, 197, 94)',
                                'rgb(239, 68, 68)',
                                'rgb(245, 158, 11)',
                                'rgb(99, 102, 241)',
                                'rgb(168, 85, 247)'
                            ]
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false
                    }
                });

                // Attention Metrics Chart
                const attentionCtx = document.getElementById('attentionChart').getContext('2d');
                attentionChart = new Chart(attentionCtx, {
                    type: 'line',
                    data: {
                        labels: [],
                        datasets: [{
                            label: 'Nível de Atenção',
                            data: [],
                            borderColor: 'rgb(34, 197, 94)',
                            backgroundColor: 'rgba(34, 197, 94, 0.1)',
                            tension: 0.4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                max: 100
                            }
                        }
                    }
                });

                // Behavioral Score Chart
                const behaviorCtx = document.getElementById('behaviorChart').getContext('2d');
                behaviorChart = new Chart(behaviorCtx, {
                    type: 'radar',
                    data: {
                        labels: ['Confiança', 'Atenção', 'Estabilidade', 'Comunicação', 'Presença'],
                        datasets: [{
                            label: 'Score Comportamental',
                            data: [50, 70, 60, 65, 75],
                            backgroundColor: 'rgba(99, 102, 241, 0.2)',
                            borderColor: 'rgb(99, 102, 241)',
                            pointBackgroundColor: 'rgb(99, 102, 241)'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            r: {
                                beginAtZero: true,
                                max: 100
                            }
                        }
                    }
                });
            }

            function updateCharts() {
                if (!analysisActive) return;

                // Update emotion chart
                if (emotionData.length > 0) {
                    const latestEmotion = emotionData[emotionData.length - 1];
                    const timeLabel = Math.floor(latestEmotion.time / 1000) + 's';

                    emotionChart.data.labels.push(timeLabel);
                    emotionChart.data.datasets[0].data.push(latestEmotion.confidence);

                    if (emotionChart.data.labels.length > 30) {
                        emotionChart.data.labels.shift();
                        emotionChart.data.datasets[0].data.shift();
                    }

                    emotionChart.update('none');
                }

                // Update gaze chart
                if (gazeData.length > 0) {
                    const gazeCounts = {
                        Centro: 0,
                        Esquerda: 0,
                        Direita: 0,
                        Cima: 0,
                        Baixo: 0
                    };
                    gazeData.forEach(data => {
                        gazeCounts[data.direction]++;
                    });

                    gazeChart.data.datasets[0].data = [
                        gazeCounts.Centro,
                        gazeCounts.Esquerda,
                        gazeCounts.Direita,
                        gazeCounts.Cima,
                        gazeCounts.Baixo
                    ];

                    gazeChart.update('none');
                }

                // Update attention chart
                if (behaviorData.length > 0) {
                    const latestBehavior = behaviorData[behaviorData.length - 1];
                    const timeLabel = Math.floor(latestBehavior.time / 1000) + 's';

                    attentionChart.data.labels.push(timeLabel);
                    attentionChart.data.datasets[0].data.push(latestBehavior.attention);

                    if (attentionChart.data.labels.length > 30) {
                        attentionChart.data.labels.shift();
                        attentionChart.data.datasets[0].data.shift();
                    }

                    attentionChart.update('none');
                }

                // Update behavioral radar chart
                if (behaviorData.length > 0) {
                    const latest = behaviorData[behaviorData.length - 1];
                    const avgConfidence = behaviorData.slice(-10).reduce((sum, d) => sum + d.confidence, 0) / Math.min(10,
                        behaviorData.length);
                    const avgAttention = behaviorData.slice(-10).reduce((sum, d) => sum + d.attention, 0) / Math.min(10,
                        behaviorData.length);
                    const stability = Math.max(0, 100 - latest.nervousness);

                    behaviorChart.data.datasets[0].data = [
                        avgConfidence,
                        avgAttention,
                        stability,
                        Math.min(100, avgConfidence * 0.8 + avgAttention * 0.2),
                        Math.min(100, (avgConfidence + avgAttention + stability) / 3)
                    ];

                    behaviorChart.update('none');
                }
            }

            function generateFinalReport() {
                const duration = sessionStartTime ? Math.floor((Date.now() - sessionStartTime) / 1000) : 0;
                const minutes = Math.floor(duration / 60);
                const seconds = duration % 60;

                document.getElementById('finalDuration').textContent =
                    `${minutes}:${seconds.toString().padStart(2, '0')}`;
                document.getElementById('finalAlerts').textContent = alertCounter;

                // Calculate attention time percentage
                const attentionPercentage = gazeData.length > 0 ?
                    Math.round((gazeData.filter(d => d.direction === 'Centro').length / gazeData.length) * 100) : 0;
                document.getElementById('finalAttentionTime').textContent = attentionPercentage + '%';
            }

            function generateReport() {
                showNotification('Gerando relatório completo...', 'info');

                setTimeout(() => {
                    showNotification('Relatório gerado com sucesso!', 'success');
                }, 2000);
            }

            function newSession() {
                if (confirm('Iniciar uma nova sessão? Todos os dados atuais serão perdidos.')) {
                    location.reload();
                }
            }

            // Cleanup when page is closed
            window.addEventListener('beforeunload', () => {
                if (videoStream) {
                    videoStream.getTracks().forEach(track => track.stop());
                }
            });
        </script>
    </body>

    </html>
@endsection