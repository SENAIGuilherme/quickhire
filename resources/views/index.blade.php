@section('title', 'QuickHire Conexão Perfeita')
@include('includes.head')
<!-- Cabeçalho -->
    @include('includes.header')

    <!-- Conteúdo principal -->
    <main>
        <!-- Carrossel -->
        <section class="relative overflow-hidden h-96 md:h-screen max-h-[600px] bg-gray-100">
            <div class="relative h-full">
                <!-- Item 1 -->
                <div class="carousel-item active h-full w-full flex items-center justify-center absolute inset-0">
                    <div class="absolute inset-0 bg-black opacity-40"></div>
                    <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80"
                        alt="Profissionais reunidos" class="w-full h-full object-cover">
                    <div class="absolute inset-0 flex items-center justify-center text-center px-4">
                        <div class="max-w-2xl mx-auto text-white slide-up relative z-10">
                            <h2 class="text-4xl md:text-5xl font-bold mb-4">Testes inteligentes e oportunidades reais
                            </h2>
                            <p class="text-xl mb-8">A plataforma avalia suas habilidades com IA e conecta você às vagas
                                que mais combinam com seu perfil</p>
                            <a href="{{ route('register') }}"
                                class="inline-block px-8 py-3 bg-purple-600 text-white rounded-lg font-semibold btn-hover hover:bg-purple-700 transition-colors relative z-20">
                                Comece agora <i class="fas fa-arrow-right ml-2"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Item 2 -->
                <div class="carousel-item h-full w-full flex items-center justify-center absolute inset-0">
                    <div class="absolute inset-0 bg-black opacity-40"></div>
                    <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80"
                        alt="Profissional trabalhando" class="w-full h-full object-cover">
                    <div class="absolute inset-0 flex items-center justify-center text-center px-4">
                        <div class="max-w-2xl mx-auto text-white">
                            <h2 class="text-4xl md:text-5xl font-bold mb-4">Serviços de qualidade</h2>
                            <p class="text-xl mb-8">Todos os usuários aprovam nosso serviço, garantindo seguraça por
                                meio de avaliações.</p>
                            <a href="#"
                                class="inline-block px-8 py-3 bg-purple-600 text-white rounded-lg font-semibold btn-hover hover:bg-purple-700 transition-colors">
                                Encontrar profissionais <i class="fas fa-search ml-2"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Item 3 -->
                <div class="carousel-item h-full w-full flex items-center justify-center absolute inset-0">
                    <div class="absolute inset-0 bg-black opacity-40"></div>
                    <img src="https://images.unsplash.com/photo-1521791055366-0d553872125f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1469&q=80"
                        alt="Pessoas se cumprimentando" class="w-full h-full object-cover">
                    <div class="absolute inset-0 flex items-center justify-center text-center px-4">
                        <div class="max-w-2xl mx-auto text-white">
                            <h2 class="text-4xl md:text-5xl font-bold mb-4">Contrate com inteligência artificial</h2>
                            <p class="text-xl mb-8">Nossa IA garante testes justos e encontra as melhores vagas para
                                cada perfil</p>
                            <a href="#"
                                class="inline-block px-8 py-3 bg-purple-600 text-white rounded-lg font-semibold btn-hover hover:bg-purple-700 transition-colors">
                                Como funciona <i class="fas fa-info-circle ml-2"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Controles do carrossel -->
            <button id="prevBtn"
                class="absolute left-4 top-1/2 transform -translate-y-1/2 bg-white bg-opacity-30 text-white p-2 rounded-full hover:bg-opacity-50 transition-all">
                <i class="fas fa-chevron-left"></i>
            </button>
            <button id="nextBtn"
                class="absolute right-4 top-1/2 transform -translate-y-1/2 bg-white bg-opacity-30 text-white p-2 rounded-full hover:bg-opacity-50 transition-all">
                <i class="fas fa-chevron-right"></i>
            </button>

            <!-- Indicadores -->
            <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex space-x-2">
                <button
                    class="carousel-indicator w-3 h-3 rounded-full bg-white bg-opacity-50 hover:bg-opacity-100 transition-all active"></button>
                <button
                    class="carousel-indicator w-3 h-3 rounded-full bg-white bg-opacity-50 hover:bg-opacity-100 transition-all"></button>
                <button
                    class="carousel-indicator w-3 h-3 rounded-full bg-white bg-opacity-50 hover:bg-opacity-100 transition-all"></button>
            </div>
        </section>

        <!-- Seção de serviços -->
        <section class="py-16 bg-white">
            <div class="container mx-auto px-4">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Nossos Serviços</h2>
                    <p class="text-lg text-gray-600 max-w-2xl mx-auto">Conectamos você com profissionais qualificados em
                        diversas áreas para resolver suas necessidades</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 grid-responsive-3">
                    <!-- Serviço 1 -->
                    <div class="bg-gray-50 rounded-xl p-6 hover:shadow-lg transition-shadow">
                        <div
                            class="w-16 h-16 gradient-bg rounded-full flex items-center justify-center text-white text-2xl mb-4 mx-auto">
                            <i class="fas fa-home"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-center mb-3">Dimuição do processo de contratação.</h3>
                        <p class="text-gray-600 text-center">Seja contratado mais rápido, com etapas on-line, sendo
                            presencialmente apenas as finais.</p>
                    </div>

                    <!-- Serviço 2 -->
                    <div class="bg-gray-50 rounded-xl p-6 hover:shadow-lg transition-shadow">
                        <div
                            class="w-16 h-16 gradient-bg rounded-full flex items-center justify-center text-white text-2xl mb-4 mx-auto">
                            <i class="fas fa-laptop-code"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-center mb-3">IA</h3>
                        <p class="text-gray-600 text-center">Tenha o perfil analisado por IA para encontrar sua melhor
                            empresa.</p>
                    </div>

                    <!-- Serviço 3 -->
                    <div class="bg-gray-50 rounded-xl p-6 hover:shadow-lg transition-shadow">
                        <div
                            class="w-16 h-16 gradient-bg rounded-full flex items-center justify-center text-white text-2xl mb-4 mx-auto">
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-center mb-3">Testes Automatizados</h3>
                        <p class="text-gray-600 text-center">Faça testes on-lines com segurança total, monitoridos por
                            IA.</p>
                    </div>
                </div>

                <div class="text-center mt-12">
                    <a href="#"
                        class="inline-block px-6 py-3 border-2 border-purple-600 text-purple-600 rounded-lg font-semibold btn-hover hover:bg-purple-600 hover:text-white transition-colors">
                        Ver todos os serviços <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            </div>
        </section>

        <!-- Seção Como Funciona -->
        <section class="py-16 bg-gray-50">
            <div class="container mx-auto px-4">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Como Funciona</h2>
                    <p class="text-lg text-gray-600 max-w-2xl mx-auto">Achar uma vaga nunca foi tão fácil e seguro.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 grid-responsive-3">
                    <!-- Passo 1 -->
                    <div class="flex flex-col items-center text-center">
                        <div
                            class="w-20 h-20 rounded-full flex items-center justify-center gradient-bg text-white text-3xl font-bold mb-4 shadow-md">
                            1
                        </div>
                        <h3 class="text-xl font-semibold mb-3">Crie seu perfil ou sua vaga</h3>
                        <p class="text-gray-600">Candidatos detalham suas experiências e habilidades. Empresas cadastram
                            vagas e requisitos.</p>
                    </div>

                    <!-- Passo 2 -->
                    <div class="flex flex-col items-center text-center">
                        <div
                            class="w-20 h-20 rounded-full flex items-center justify-center gradient-bg text-white text-3xl font-bold mb-4 shadow-md">
                            2
                        </div>
                        <h3 class="text-xl font-semibold mb-3">Deixe a IA trabalhar</h3>
                        <p class="text-gray-600">Nossa inteligência artificial analisa perfis e vagas, sugerindo os
                            melhores matches para ambos os lados.</p>
                    </div>

                    <!-- Passo 3 -->
                    <div class="flex flex-col items-center text-center">
                        <div
                            class="w-20 h-20 rounded-full flex items-center justify-center gradient-bg text-white text-3xl font-bold mb-4 shadow-md">
                            3
                        </div>
                        <h3 class="text-xl font-semibold mb-3">Conexão e contratação</h3>
                        <p class="text-gray-600">Candidatos e empresas interagem, agendam entrevistas e fecham
                            contratações de forma rápida e segura.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Seção de Vagas em Destaque -->
        <section class="py-16 bg-white">
            <div class="container mx-auto px-4">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Vagas em Destaque</h2>
                    <p class="text-lg text-gray-600 max-w-2xl mx-auto">Confira as oportunidades mais recentes disponíveis na plataforma</p>
                </div>

                @if($vagas->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8 grid-responsive-2-3">
                        @foreach($vagas as $vaga)
                            <div class="bg-gray-50 rounded-xl p-6 hover:shadow-lg transition-shadow border border-gray-200">
                                <!-- Cabeçalho da vaga -->
                                <div class="flex justify-between items-start mb-4">
                                    <div class="flex-1">
                                        <h3 class="text-xl font-semibold text-gray-800 mb-2">{{ $vaga->titulo }}</h3>
                                        <p class="text-gray-600 text-sm">{{ $vaga->empresa ?? ($vaga->contratante->nome ?? 'Empresa não informada') }}</p>
                                    </div>
                                    <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded-full">
                                        {{ ucfirst($vaga->status) }}
                                    </span>
                                </div>

                                <!-- Informações da vaga -->
                                <div class="space-y-2 mb-4">
                                    @if($vaga->localizacao)
                                        <div class="flex items-center text-gray-600 text-sm">
                                            <i class="fas fa-map-marker-alt mr-2"></i>
                                            <span>{{ $vaga->localizacao }}</span>
                                        </div>
                                    @endif
                                    
                                    @if($vaga->nivel)
                                        <div class="flex items-center text-gray-600 text-sm">
                                            <i class="fas fa-layer-group mr-2"></i>
                                            <span>{{ ucfirst($vaga->nivel) }}</span>
                                        </div>
                                    @endif
                                    
                                    @if($vaga->tipo_contrato)
                                        <div class="flex items-center text-gray-600 text-sm">
                                            <i class="fas fa-briefcase mr-2"></i>
                                            <span>{{ ucfirst($vaga->tipo_contrato) }}</span>
                                        </div>
                                    @endif
                                    
                                    @if($vaga->salario_min || $vaga->salario_max)
                                        <div class="flex items-center text-gray-600 text-sm">
                                            <i class="fas fa-dollar-sign mr-2"></i>
                                            <span>{{ $vaga->salario_formatado }}</span>
                                        </div>
                                    @endif
                                </div>

                                <!-- Descrição resumida -->
                                @if($vaga->descricao)
                                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                                        {{ Str::limit($vaga->descricao, 120) }}
                                    </p>
                                @endif

                                <!-- Skills -->
                                @if($vaga->skills && count($vaga->skills) > 0)
                                    <div class="mb-4">
                                        <div class="flex flex-wrap gap-1">
                                            @foreach(array_slice($vaga->skills, 0, 3) as $skill)
                                                <span class="bg-purple-100 text-purple-800 text-xs font-medium px-2 py-1 rounded">
                                                    {{ $skill }}
                                                </span>
                                            @endforeach
                                            @if(count($vaga->skills) > 3)
                                                <span class="text-gray-500 text-xs px-2 py-1">
                                                    +{{ count($vaga->skills) - 3 }} mais
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                @endif

                                <!-- Data de publicação -->
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-500 text-xs">
                                        Publicada {{ $vaga->data_formatada }}
                                    </span>
                                    <a href="{{ route('vagas.show', $vaga) }}" 
                                       class="inline-flex items-center px-3 py-1.5 bg-purple-600 text-white text-sm font-medium rounded-lg hover:bg-purple-700 transition-colors">
                                        Ver detalhes
                                        <i class="fas fa-arrow-right ml-1"></i>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Link para ver todas as vagas -->
                    <div class="text-center">
                        <a href="{{ route('vagas.publicIndex') }}" 
                           class="inline-block px-6 py-3 border-2 border-purple-600 text-purple-600 rounded-lg font-semibold btn-hover hover:bg-purple-600 hover:text-white transition-colors">
                            Ver todas as vagas <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                @else
                    <div class="text-center py-12">
                        <div class="w-24 h-24 mx-auto mb-4 bg-gray-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-briefcase text-3xl text-gray-400"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-600 mb-2">Nenhuma vaga disponível</h3>
                        <p class="text-gray-500">Novas oportunidades serão publicadas em breve!</p>
                    </div>
                @endif
            </div>
        </section>

        <!-- Seção de depoimentos -->
        <section class="py-16 bg-white">
            <div class="container mx-auto px-4">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">O que dizem nossos clientes</h2>
                    <p class="text-lg text-gray-600 max-w-2xl mx-auto">Avaliações reais de pessoas que usaram nossos
                        serviços</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-5xl mx-auto">
                    <!-- Depoimento 1 -->
                    <div class="bg-gray-50 p-6 rounded-xl">
                        <div class="flex items-center mb-4">
                            <div
                                class="w-12 h-12 rounded-full bg-purple-100 flex items-center justify-center text-purple-600 mr-4">
                                <i class="fas fa-user text-xl"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold">Carlos Silva</h4>
                                <div class="flex text-yellow-400">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                            </div>
                        </div>
                        <p class="text-gray-600">“O QuickHire revolucionou nosso processo seletivo. Encontramos
                            profissionais alinhados à nossa cultura em tempo recorde!”
                        </p>
                    </div>

                    <!-- Depoimento 2 -->
                    <div class="bg-gray-50 p-6 rounded-xl">
                        <div class="flex items-center mb-4">
                            <div
                                class="w-12 h-12 rounded-full bg-purple-100 flex items-center justify-center text-purple-600 mr-4">
                                <i class="fas fa-user text-xl"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold">Ana Paula</h4>
                                <div class="flex text-yellow-400">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star-half-alt"></i>
                                </div>
                            </div>
                        </div>
                        <p class="text-gray-600">“Consegui minha vaga dos sonhos graças ao match inteligente da
                            plataforma. Recomendo para todos que buscam oportunidades!”
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA -->
        <section class="py-16 gradient-bg text-white">
            <div class="container mx-auto px-4 text-center">
                <h2 class="text-3xl md:text-4xl font-bold mb-6">Pronto para achar sua vaga ideal?</h2>
                <p class="text-xl mb-8 max-w-2xl mx-auto">Cadastre-se agora</p>
                <div class="flex flex-col sm:flex-row justify-center space-y-4 sm:space-y-0 sm:space-x-4">
                    <a href="{{ route('register') }}"
                        class="px-8 py-3 bg-white text-purple-600 rounded-lg font-semibold btn-hover hover:bg-gray-100 transition-colors">
                        Cadastre-se <i class="fas fa-user-plus ml-2"></i>
                    </a>
                    <a href="#"
                        class="px-8 py-3 border-2 border-white text-white rounded-lg font-semibold btn-hover hover:bg-white hover:bg-opacity-10 transition-colors">
                        Saiba mais <i class="fas fa-info-circle ml-2"></i>
                    </a>
                </div>
            </div>
        </section>
    </main>

    <!-- Rodapé -->
    <footer class="bg-gray-900 text-white pt-12 pb-6">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8 footer-responsive">
                <!-- Coluna 1 -->
                <div>
                    <div class="flex items-center mb-4">
                        <i class="fas fa-bolt text-2xl mr-2 gradient-text"></i>
                        <h3 class="text-2xl font-bold gradient-text">QuickHire</h3>
                    </div>
                    <p class="text-gray-400 mb-4">Conectando você aos melhores profissionais desde 2025.</p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <i class="fab fa-twitter"></i>
                        </a>
                    </div>
                </div>

                <!-- Coluna 2 -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Links Úteis</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Início</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Serviços</a>
                        </li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Sobre Nós</a>
                        </li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Depoimentos</a>
                        </li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Contato</a>
                        </li>
                    </ul>
                </div>

                <!-- Coluna 3 -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Serviços</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Serviços
                                Domésticos</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Tecnologia</a>
                        </li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Aulas
                                Particulares</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Saúde e
                                Bem-estar</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Eventos</a>
                        </li>
                    </ul>
                </div>

                <!-- Coluna 4 -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Contato</h4>
                    <ul class="space-y-3">
                        <li class="flex items-start">
                            <i class="fas fa-map-marker-alt text-gray-400 mt-1 mr-3"></i>
                            <span class="text-gray-400">Rua Rio de Janeiro, 471<br>Belo Horizonte - MG</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-phone-alt text-gray-400 mr-3"></i>
                            <span class="text-gray-400">(31) 9999-9999</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-envelope text-gray-400 mr-3"></i>
                            <span class="text-gray-400">contato@quickhire.com</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-gray-800 pt-6">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <p class="text-gray-400 text-sm mb-4 md:mb-0">© 2025 QuickHire. Todos os direitos reservados.</p>
                    <div class="flex space-x-6">
                        <a href="#" class="text-gray-400 hover:text-white text-sm transition-colors">Termos de
                            Serviço</a>
                        <a href="#" class="text-gray-400 hover:text-white text-sm transition-colors">Política de
                            Privacidade</a>
                        <a href="#" class="text-gray-400 hover:text-white text-sm transition-colors">Cookies</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Carrossel
            const carouselItems = document.querySelectorAll('.carousel-item');
            const indicators = document.querySelectorAll('.carousel-indicator');
            const prevBtn = document.getElementById('prevBtn');
            const nextBtn = document.getElementById('nextBtn');
            let currentIndex = 0;

            // Função para atualizar o carrossel
            function updateCarousel() {
                carouselItems.forEach((item, index) => {
                    if (index === currentIndex) {
                        item.classList.add('active');
                    } else {
                        item.classList.remove('active');
                    }
                });

                indicators.forEach((indicator, index) => {
                    if (index === currentIndex) {
                        indicator.classList.add('active');
                        indicator.classList.remove('bg-opacity-50');
                        indicator.classList.add('bg-opacity-100');
                    } else {
                        indicator.classList.remove('active');
                        indicator.classList.add('bg-opacity-50');
                        indicator.classList.remove('bg-opacity-100');
                    }
                });
            }

            // Event listeners para os botões
            nextBtn.addEventListener('click', function() {
                currentIndex = (currentIndex + 1) % carouselItems.length;
                updateCarousel();
            });

            prevBtn.addEventListener('click', function() {
                currentIndex = (currentIndex - 1 + carouselItems.length) % carouselItems.length;
                updateCarousel();
            });

            // Event listeners para os indicadores
            indicators.forEach((indicator, index) => {
                indicator.addEventListener('click', function() {
                    currentIndex = index;
                    updateCarousel();
                });
            });

            // Auto-avançar o carrossel
            let carouselInterval = setInterval(function() {
                currentIndex = (currentIndex + 1) % carouselItems.length;
                updateCarousel();
            }, 5000);

            // Pausar o auto-avanço quando o mouse estiver sobre o carrossel
            const carouselSection = document.querySelector('section.relative');
            carouselSection.addEventListener('mouseenter', function() {
                clearInterval(carouselInterval);
            });

            carouselSection.addEventListener('mouseleave', function() {
                carouselInterval = setInterval(function() {
                    currentIndex = (currentIndex + 1) % carouselItems.length;
                    updateCarousel();
                }, 5000);
            });

            // Animação de scroll suave para links internos
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();

                    const targetId = this.getAttribute('href');
                    if (targetId === '#') return;

                    const targetElement = document.querySelector(targetId);
                    if (targetElement) {
                        window.scrollTo({
                            top: targetElement.offsetTop - 80,
                            behavior: 'smooth'
                        });
                    }
                });
            });
        });
    </script>
    <script src="{{ asset('js/dark-mode-toggle.js') }}"></script>
    <script src="{{ asset('js/index-menu-toggle.js') }}"></script>