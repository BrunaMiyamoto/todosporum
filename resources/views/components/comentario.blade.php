@props(['comentario', 'nivel' => 0])

<div class="{{ $nivel > 0 ? 'ml-6 border-l-2 border-slate-200 pl-4' : '' }} mt-4">

    @if ($comentario->excluido)
        <p class="text-gray-400 italic text-sm">Comentário excluído</p>
    @else
        <p class="text-[#05668d] font-bold text-sm">{{ $comentario->usuario->nome_exibicao ?? 'Desconhecido' }}</p>
        <p class="text-[#333333] text-sm">{{ $comentario->conteudo }}</p>
        <p class="text-gray-400 text-xs">{{ $comentario->created_at->format('d/m/Y H:i') }}</p>
    @endif

    @auth
        <div class="flex gap-3 text-xs pt-1">
            <button type="button"
                onclick="document.getElementById('resposta-{{ $comentario->id }}').classList.toggle('hidden')"
                class="text-[#e9702a] font-bold">Responder</button>

            @if (
                !$comentario->excluido &&
                    ($comentario->usuario_id === auth()->id() || in_array(auth()->user()->perfil, ['moderador', 'admin'])))
                <form action="{{ route('comentario.excluir', $comentario->id) }}" method="post">
                    @method('delete')
                    @csrf
                    <button type="submit" class="text-red-500 font-bold"
                        onclick="return confirm('Deseja realmente excluir este comentário?')">Excluir</button>
                </form>
            @endif
        </div>

        <form id="resposta-{{ $comentario->id }}" action="{{ route('comentario.armazenar') }}" method="post"
            class="hidden pt-2">
            @csrf
            <input type="hidden" name="postagem_id" value="{{ $comentario->postagem_id }}">
            <input type="hidden" name="comentario_pai_id" value="{{ $comentario->id }}">
            <textarea name="conteudo" rows="2" placeholder="Escreva sua resposta..."
                class="bg-[#ebf2fa] border-none rounded-md text-[#333333] text-sm w-full"></textarea>
            <button type="submit" class="bg-[#629643] text-white rounded-md px-3 py-1 text-xs mt-1">Responder</button>
        </form>
    @endauth

    @foreach ($comentario->respostas as $resposta)
        <x-comentario :comentario="$resposta" :nivel="$nivel + 1" />
    @endforeach
</div>
