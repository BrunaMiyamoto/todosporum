@extends('layouts.site')

@section('conteudo')
    <div class="max-w-4xl py-10 px-8 mx-auto">
        <div class="bg-white rounded-lg shadow-[0px_0px_6px_rgba(0,0,0,0.5)] p-8">

            <div class="flex justify-between pb-3">
                <ul class="flex flex-wrap gap-3">
                    @foreach ($postagem->tags as $tag)
                        <li class="bg-[#629643] text-white font-semibold rounded-lg px-2 py-1">{{ $tag->nome }}</li>
                    @endforeach
                </ul>

                @php
                    $rotaForum = match ($postagem->categorias) {
                        'duvida' => 'forumDuvidas',
                        'reclamacao' => 'forumReclamacoes',
                        default => 'forumProjetos',
                    };
                @endphp

                <a href="{{ route($rotaForum) }}" class="text-[#333333] underline">Voltar</a>
            </div>

            <h1 class="text-[#e9702a] font-bold text-xl pb-1">{{ $postagem->titulo }}</h1>
            <p class="text-gray-400 text-sm pb-3">
                Por {{ $postagem->usuario->nome_usuario ?? 'Desconhecido' }} em
                {{ $postagem->created_at->format('d/m/Y H:i') }}
            </p>
            <p><strong>Objetivo:</strong> {{ $postagem->conteudo }}</p>

            <div class="border-t border-slate-500 mt-8 pt-6">
                <h2 class="font-bold text-[#05668d] text-lg">COMENTÁRIOS ({{ $postagem->todos_comentarios_count }})</h2>

                @auth
                    <form action="{{ route('comentario.armazenar') }}" method="post" class="py-4">
                        @csrf
                        <input type="hidden" name="postagem_id" value="{{ $postagem->id }}">
                        <textarea name="conteudo" rows="3" placeholder="Escreva um comentário..."
                            class="bg-[#ebf2fa] border-none rounded-md text-[#333333] w-full">{{ old('conteudo') }}</textarea>
                        @error('conteudo')
                            <p class="text-[#e9702a] text-xs">{{ $message }}</p>
                        @enderror
                        <button type="submit" class="bg-[#629643] text-white rounded-md px-3 py-1 mt-2">Comentar</button>
                    </form>
                @else
                    <p class="py-4 text-sm">
                        <a href="{{ route('login') }}" class="underline text-[#e9702a] font-bold">Faça login</a>
                        para comentar.
                    </p>
                @endauth

                @forelse ($postagem->comentarios as $comentario)
                    <x-comentario :comentario="$comentario" />
                @empty
                    <p class="text-slate-400 text-sm">Nenhum comentário ainda.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
