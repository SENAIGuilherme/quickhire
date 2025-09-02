@extends('layouts.app-home')

@section('content')
<div class="max-w-4xl mx-auto py-8">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-blue-600 flex items-center">
            <i class="fas fa-bell mr-2"></i> Notificações
        </h2>
        @if($totalNaoLidas > 0)
            <button id="marcarTodasLidas" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition">
                <i class="fas fa-check-double mr-1"></i> Marcar todas como lidas
            </button>
        @endif
    </div>
    
    <!-- Mensagens de sucesso/erro -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6" role="alert">
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif

    <!-- Solicitações de Conexão -->
    @if($solicitacoesConexao->count() > 0)
        <div class="bg-white rounded-lg shadow mb-6">
            <div class="p-4 border-b border-gray-200 bg-blue-50">
                <h3 class="font-semibold text-blue-700 flex items-center">
                    <i class="fas fa-users mr-2"></i> Solicitações de Conexão ({{ $solicitacoesConexao->count() }})
                </h3>
            </div>
            <div class="divide-y divide-gray-200">
                @foreach($solicitacoesConexao as $solicitacao)
                    @php
                        $user = $solicitacao->user;
                        $profile = $user->cliente && $user->cliente->profile ? $user->cliente->profile : null;
                        $foto = $profile && $profile->photo ? asset('storage/' . $profile->photo) : null;
                    @endphp
                    <div class="p-4 flex items-center justify-between hover:bg-gray-50">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center text-blue-500 font-bold overflow-hidden">
                                @if($foto)
                                    <img src="{{ $foto }}" alt="Foto de perfil" class="w-12 h-12 object-cover rounded-full">
                                @else
                                    {{ strtoupper(collect(explode(' ', $user->name))->map(fn($n) => $n[0])->implode('')) }}
                                @endif
                            </div>
                            <div>
                                <div class="font-semibold text-gray-800">{{ $user->name }}</div>
                                <div class="text-sm text-gray-500">Quer se conectar com você</div>
                                <div class="text-xs text-gray-400">{{ $solicitacao->created_at->diffForHumans() }}</div>
                            </div>
                        </div>
                        <div class="flex gap-2">
                            <form action="{{ route('amizade.aceitar', $user->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="px-3 py-1 rounded bg-green-500 text-white text-sm hover:bg-green-600 transition">
                                    <i class="fas fa-check mr-1"></i> Aceitar
                                </button>
                            </form>
                            <form action="{{ route('amizade.recusar', $user->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="px-3 py-1 rounded bg-red-500 text-white text-sm hover:bg-red-600 transition">
                                    <i class="fas fa-times mr-1"></i> Recusar
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Outras Notificações -->
    @if($notificacoes->count() > 0)
        <div class="bg-white rounded-lg shadow">
            <div class="p-4 border-b border-gray-200 bg-gray-50">
                <h3 class="font-semibold text-gray-700 flex items-center">
                    <i class="fas fa-bell mr-2"></i> Outras Notificações ({{ $notificacoes->count() }})
                </h3>
            </div>
            <div class="divide-y divide-gray-200">
                @foreach($notificacoes as $notificacao)
                    <div class="p-4 notificacao-item {{ !$notificacao->lida ? 'bg-blue-50 border-l-4 border-l-blue-400' : '' }}" data-id="{{ $notificacao->id }}">
                        <div class="flex items-start justify-between">
                            <div class="flex items-start gap-3 flex-1">
                                <div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center text-gray-600 text-sm font-bold overflow-hidden mt-1">
                                    @if($notificacao->remetente)
                                        @php
                                            $remetenteProfile = $notificacao->remetente->cliente && $notificacao->remetente->cliente->profile ? $notificacao->remetente->cliente->profile : null;
                                            $remetenteFoto = $remetenteProfile && $remetenteProfile->photo ? asset('storage/' . $remetenteProfile->photo) : null;
                                        @endphp
                                        @if($remetenteFoto)
                                            <img src="{{ $remetenteFoto }}" alt="Foto" class="w-10 h-10 object-cover rounded-full">
                                        @else
                                            {{ strtoupper(collect(explode(' ', $notificacao->remetente->name))->map(fn($n) => $n[0])->implode('')) }}
                                        @endif
                                    @else
                                        <i class="fas fa-bell"></i>
                                    @endif
                                </div>
                                <div class="flex-1">
                                    <div class="font-medium text-gray-800">{{ $notificacao->titulo }}</div>
                                    <div class="text-sm text-gray-600 mt-1">{{ $notificacao->mensagem }}</div>
                                    <div class="text-xs text-gray-400 mt-2 flex items-center gap-2">
                                        <i class="fas fa-clock"></i>
                                        {{ $notificacao->created_at->diffForHumans() }}
                                        @if($notificacao->lida)
                                            <span class="text-green-500">• Lida {{ $notificacao->lida_em->diffForHumans() }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 ml-4">
                                @if(!$notificacao->lida)
                                    <button class="marcar-lida-btn text-blue-500 hover:text-blue-700 text-sm" data-id="{{ $notificacao->id }}">
                                        <i class="fas fa-check"></i>
                                    </button>
                                @endif
                                <button class="deletar-notificacao-btn text-red-500 hover:text-red-700 text-sm" data-id="{{ $notificacao->id }}">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @else
        @if($solicitacoesConexao->count() == 0)
            <div class="bg-white rounded-lg shadow p-6 text-center text-gray-500">
                <i class="fas fa-bell text-4xl mb-4 text-gray-300"></i>
                <p>Você não possui notificações no momento.</p>
            </div>
        @endif
    @endif
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Marcar notificação individual como lida
    document.querySelectorAll('.marcar-lida-btn').forEach(function(btn) {
        btn.addEventListener('click', async function() {
            const notificacaoId = btn.getAttribute('data-id');
            try {
                const response = await fetch(`/notificacoes/${notificacaoId}/marcar-lida`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                    },
                });
                
                if (response.ok) {
                    const notificacaoItem = btn.closest('.notificacao-item');
                    notificacaoItem.classList.remove('bg-blue-50', 'border-l-4', 'border-l-blue-400');
                    btn.remove();
                    location.reload(); // Recarregar para atualizar contador
                }
            } catch (err) {
                console.error('Erro ao marcar como lida:', err);
            }
        });
    });

    // Marcar todas as notificações como lidas
    const marcarTodasBtn = document.getElementById('marcarTodasLidas');
    if (marcarTodasBtn) {
        marcarTodasBtn.addEventListener('click', async function() {
            try {
                const response = await fetch('/notificacoes/marcar-todas-lidas', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                    },
                });
                
                if (response.ok) {
                    location.reload();
                }
            } catch (err) {
                console.error('Erro ao marcar todas como lidas:', err);
            }
        });
    }

    // Deletar notificação
    document.querySelectorAll('.deletar-notificacao-btn').forEach(function(btn) {
        btn.addEventListener('click', async function() {
            if (!confirm('Tem certeza que deseja deletar esta notificação?')) return;
            
            const notificacaoId = btn.getAttribute('data-id');
            try {
                const response = await fetch(`/notificacoes/${notificacaoId}/deletar`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                    },
                });
                
                if (response.ok) {
                    const notificacaoItem = btn.closest('.notificacao-item');
                    notificacaoItem.remove();
                }
            } catch (err) {
                console.error('Erro ao deletar notificação:', err);
            }
        });
    });
});
</script>
@endpush
@endsection
