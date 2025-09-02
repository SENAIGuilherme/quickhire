<div class="flex items-start gap-2 text-sm comentario-item" data-comentario-id="{{ $comentario->id }}">
    @if($comentario->user)
        @if(auth()->check() && auth()->id() === $comentario->user->id)
            <a href="{{ route('profile') }}" class="font-semibold text-blue-600 hover:underline">
                {{ $comentario->user->name }}
            </a>
        @else
            <a href="{{ route('perfil.public', $comentario->user->id) }}" class="font-semibold text-blue-600 hover:underline">
                {{ $comentario->user->name }}
            </a>
        @endif
    @else
        <span class="font-semibold text-blue-600">Usuário</span>
    @endif
    <span class="text-gray-700">{{ $comentario->comentario }}</span>
    <span class="text-gray-400 text-xs">{{ $comentario->created_at->diffForHumans() }}</span>
    @if(auth()->check() && auth()->id() === $comentario->user_id)
        <button class="text-red-500 hover:text-red-700 ml-2 btn-excluir-comentario" data-comentario-id="{{ $comentario->id }}" title="Excluir comentário">
            <i class="fas fa-trash-alt"></i>
        </button>
    @endif
</div>
