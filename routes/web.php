<?php
// ...existing code...
use App\Http\Controllers\Auth\RegisterCandidatoController;
use App\Http\Controllers\RegisterTypeController;

// Cadastro: escolha tipo
Route::get('/register', [RegisterTypeController::class, 'showTypeForm'])->name('register');
Route::get('/register/candidato', [RegisterCandidatoController::class, 'showForm'])->name('register.candidato');
Route::post('/register/candidato', [RegisterCandidatoController::class, 'store'])->name('register.candidato.store');

use App\Http\Controllers\Auth\RegisterContratanteController;
Route::get('/register/contratante', [RegisterContratanteController::class, 'showForm'])->name('register.contratante');
Route::post('/register/contratante', [RegisterContratanteController::class, 'store'])->name('register.contratante.submit');

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardContratanteController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\VagaController;
use App\Http\Controllers\PostagemController;

use App\Http\Controllers\ProfileController;
// Perfil público de qualquer usuário
Route::get('/perfil/{user}', [ProfileController::class, 'publicProfile'])->name('perfil.public');

// Marcar candidato como contratado
Route::post('/perfil/{user}/contratar', [ProfileController::class, 'marcarComoContratado'])->name('perfil.marcar_contratado');
// Desmarcar candidato como contratado
Route::post('/perfil/{user}/desmarcar-contratado', [ProfileController::class, 'desmarcarComoContratado'])->name('perfil.desmarcar_contratado');

Route::get('/', [IndexController::class, 'index'])->name('index');
// Nova rota para a view analy
use App\Http\Controllers\AnalyController;
Route::get('/analy', [AnalyController::class, 'index'])->name('analy');

// Autenticação
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Password Reset Routes
Route::get('/password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');

// Removido para evitar conflito de rota de registro

// Home após login
use Illuminate\Support\Facades\Auth;
use App\Models\Profile;
use App\Models\Cliente;
use Illuminate\Http\Request;
Route::get('/home', function () {
    $user = Auth::user();
    $cliente = $user ? $user->cliente : null;
    $profile = $cliente ? $cliente->profile : null;
    
    // Buscar todas as postagens para exibir na home
    $postagens = \App\Models\Postagem::with('user.cliente.profile')
        ->orderBy('created_at', 'desc')
        ->limit(10)
        ->get();
    
    // Buscar vagas ativas para exibir na home
    $vagas = \App\Models\Vaga::with(['user', 'user.cliente', 'user.cliente.contratante'])
        ->where('status', 'ativa')
        ->orderBy('created_at', 'desc')
        ->limit(6)
        ->get();
    
    // Estatísticas do usuário
    $stats = [];
    if ($user && $cliente) {
        if ($cliente->candidato) {
            // Estatísticas para candidatos
            $amizadesEnviadas = \App\Models\Amizade::where('user_id', $user->id)->where('status', 'aceito')->count();
            $amizadesRecebidas = \App\Models\Amizade::where('amigo_id', $user->id)->where('status', 'aceito')->count();
            $stats['conexoes'] = $amizadesEnviadas + $amizadesRecebidas;
            $stats['vagas_aplicadas'] = \App\Models\Candidatura::where('candidato_id', $cliente->candidato->id)->count();
            $stats['postagens'] = \App\Models\Postagem::where('user_id', $user->id)->count();
        } elseif ($cliente->contratante) {
            // Estatísticas para contratantes
            $stats['vagas_postadas'] = \App\Models\Vaga::where('user_id', $user->id)->count();
            $stats['candidatos_aplicados'] = \App\Models\Candidatura::whereHas('vaga', function($query) use ($user) {
                $query->where('user_id', $user->id);
            })->count();
            $stats['postagens'] = \App\Models\Postagem::where('user_id', $user->id)->count();
        }
    }
    
    return view('home', compact('user', 'cliente', 'profile', 'postagens', 'vagas', 'stats'));
})->name('home');

// Dashboard com gráficos e exportação
use App\Http\Controllers\DashboardController;
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/dashboard/export', [DashboardController::class, 'export'])->name('dashboard.export');
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard-contratante', function() {
        $user = Auth::user();
        $cliente = $user ? $user->cliente : null;
        if (!$cliente || !$cliente->contratante) {
            abort(403, 'Acesso restrito a contratantes.');
        }
        return app(\App\Http\Controllers\DashboardContratanteController::class)->index();
    })->name('dashboard.contratante');

    Route::get('/dashboard-contratante/detalhes/{tipo}', function($tipo) {
        $user = Auth::user();
        $cliente = $user ? $user->cliente : null;
        if (!$cliente || !$cliente->contratante) {
            abort(403, 'Acesso restrito a contratantes.');
        }
        // Exemplo de dados mock para cada tipo
        $titulos = [
            'colaboradores' => 'Colaboradores Ativos',
            'vagas' => 'Vagas Abertas',
            'candidatos' => 'Candidatos em Processo',
            'tempo' => 'Tempo Médio para Preencher Vaga',
            'status_vagas' => 'Status das Vagas',
            'candidatos_por_vaga' => 'Candidatos por Vaga',
            'etapas_processo' => 'Etapas do Processo Seletivo',
        ];
        $conteudos = [
            'colaboradores' => '<ul><li>João Silva</li><li>Maria Souza</li><li>Pedro Oliveira</li></ul>',
            'vagas' => '<ul><li>Desenvolvedor PHP</li><li>Analista de Dados</li></ul>',
            'candidatos' => '<ul><li>Lucas Lima</li><li>Fernanda Costa</li></ul>',
            'tempo' => '<p>Tempo médio: 14 dias</p>',
            'status_vagas' => '<ul><li>Abertas: 3</li><li>Em análise: 2</li><li>Fechadas: 5</li></ul>',
            'candidatos_por_vaga' => '<ul><li>Desenvolvedor PHP: 15 candidatos</li><li>Analista de Dados: 8 candidatos</li></ul>',
            'etapas_processo' => '<ul><li>Triagem: 10 candidatos</li><li>Entrevista: 5 candidatos</li><li>Aprovação: 3 candidatos</li></ul>',
        ];
        $titulo = $titulos[$tipo] ?? 'Detalhes';
        $conteudo = $conteudos[$tipo] ?? '<p>Sem dados detalhados.</p>';
        return view('dashboard_contratante_detalhes')->with([
            'detalhe_titulo' => $titulo,
            'detalhe_conteudo' => $conteudo,
        ]);
    })->name('dashboard.contratante.detalhes');
});

// Busca global (vagas e postagens)
use App\Http\Controllers\SearchController;
Route::get('/search', [SearchController::class, 'index'])->name('search');
// PERFIL ATUALIZADO
Route::middleware(['auth'])->group(function () {
    // Perfil do usuário autenticado (com skills reais)
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'myProfile'])->name('profile');
    // Atualizar skills do candidato
    Route::post('/profile/skills', [\App\Http\Controllers\ProfileController::class, 'updateSkills'])->name('profile.skills.update');

    Route::get('/profile/edit', function() {
        $user = Auth::user();
        return app(UserController::class)->edit($user);
    })->name('profile.edit');
    Route::put('/profile/update', function(Request $request) {
        $user = Auth::user();
        return app(UserController::class)->update($request, $user);
    })->name('profile.update');
});

// CRUD de usuários (apenas admin)
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/export', [DashboardController::class, 'export'])->name('dashboard.export');
});

// Rotas de Vagas
Route::get('/vagas-publicas', [VagaController::class, 'publicIndex'])->name('vagas.publicIndex');
Route::resource('vagas', VagaController::class)->middleware('auth');
Route::patch('/vagas/{vaga}/toggle-status', [VagaController::class, 'toggleStatus'])->name('vagas.toggleStatus')->middleware('auth');
use App\Http\Controllers\CandidaturaController;
Route::post('/vagas/{vaga}/aplicar', [CandidaturaController::class, 'store'])->name('vagas.aplicar')->middleware('auth');
Route::delete('/vagas/{vaga}/descandidatar', [CandidaturaController::class, 'destroy'])->name('vagas.descandidatar')->middleware('auth');
Route::get('/minhas-vagas', [VagaController::class, 'minhasVagas'])->name('vagas.minhas')->middleware('auth');


// Rotas de Postagens
Route::post('/postagens', [PostagemController::class, 'store'])->name('postagens.store');
Route::delete('/postagens/{postagem}', [PostagemController::class, 'destroy'])->name('postagens.destroy');
// Curtir/descurtir postagem
use App\Http\Controllers\LikeController;
Route::post('/postagens/{postagem}/like', [LikeController::class, 'toggle'])->name('postagens.like')->middleware('auth');
// Comentar postagem
use App\Http\Controllers\ComentarioController;
Route::post('/postagens/{postagem}/comentario', [ComentarioController::class, 'store'])->name('postagens.comentario')->middleware('auth');
Route::delete('/comentarios/{comentario}', [ComentarioController::class, 'destroy'])->name('comentarios.destroy')->middleware('auth');

Route::get('/vaga-detalhes/{id}', function($id) {
    // MOCK: Dados estáticos para visualização
    $vagas = [
        (object)[
            'titulo' => 'Desenvolvedor PHP',
            'descricao' => 'Vaga para atuar em projetos web com Laravel.',
            'empresa' => 'Tech Solutions',
            'localizacao' => 'Remoto',
            'nivel' => 'Pleno',
            'skills' => ['PHP', 'Laravel', 'MySQL'],
            'visualizacoes' => 120,
            'aplicacoes' => 15,
            'rejeicoes' => 3,
            'qualificados' => 7,
        ],
        (object)[
            'titulo' => 'Analista de Dados',
            'descricao' => 'Responsável por análise de dados e BI.',
            'empresa' => 'DataCorp',
            'localizacao' => 'São Paulo',
            'nivel' => 'Sênior',
            'skills' => ['SQL', 'PowerBI', 'Python'],
            'visualizacoes' => 80,
            'aplicacoes' => 8,
            'rejeicoes' => 1,
            'qualificados' => 4,
        ],
    ];
    $vaga = $vagas[$id] ?? $vagas[0];
    return view('vaga_detalhes', compact('vaga'));
})->name('vaga.detalhes');

// Rotas de recuperação de senha (Laravel padrão) - Temporariamente comentadas
// Route::get('password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
// Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
// Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
// Route::post('password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');


// Rotas de conexões
use App\Http\Controllers\AmizadeController;
Route::middleware('auth')->group(function () {
    Route::post('/amizade/solicitar/{id}', [AmizadeController::class, 'solicitar'])->name('amizade.solicitar');
    Route::post('/amizade/aceitar/{id}', [AmizadeController::class, 'aceitar'])->name('amizade.aceitar');
    Route::post('/amizade/recusar/{id}', [AmizadeController::class, 'recusar'])->name('amizade.recusar');
    Route::get('/amizade/solicitacoes', [AmizadeController::class, 'solicitacoes'])->name('amizade.solicitacoes');
    Route::delete('/amizade/desfazer/{id}', [AmizadeController::class, 'desfazer'])->name('amizade.desfazer');
    Route::get('/amizade/todas', [AmizadeController::class, 'todas'])->name('amizade.todas');
    Route::get('/amizade/usuario/{id}', [AmizadeController::class, 'conexoesDoUsuario'])->name('amizade.usuario');
});

// Rotas de notificações
use App\Http\Controllers\NotificacaoController;
Route::middleware('auth')->group(function () {
    Route::get('/notificacoes', [NotificacaoController::class, 'index'])->name('notificacoes.index');
    Route::post('/notificacoes/{id}/marcar-lida', [NotificacaoController::class, 'marcarComoLida'])->name('notificacoes.marcar-lida');
    Route::post('/notificacoes/marcar-todas-lidas', [NotificacaoController::class, 'marcarTodasComoLidas'])->name('notificacoes.marcar-todas-lidas');
    Route::delete('/notificacoes/{id}/deletar', [NotificacaoController::class, 'deletar'])->name('notificacoes.deletar');
    Route::get('/notificacoes/count', [NotificacaoController::class, 'contarNaoLidas'])->name('notificacoes.count');
});
