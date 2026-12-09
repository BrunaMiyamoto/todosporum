@extends('layouts.site')

@section('conteudo')
    <div class="bg-white shadow-[0px_0px_6px_rgba(0,0,0,0.5)] max-w-80 rounded-md py-2 my-5 mx-auto">
        <ul class="flex justify-center gap-5 text-[#e9702a] font-semibold ">
            <li><a href="{{ route('forumProjetos') }}">Projetos</a></li>
            <li>
                <a href="{{ route('forumReclamacoes') }}">Reclamações</a>
            </li>
            <li>
                <a href="{{ route('forumDuvidas') }}">Dúvidas</a>
            </li>
        </ul>
    </div>

    <div class="max-w-7xl grid grid-cols-1 sm:grid-cols-[auto_minmax(0,1fr)] py-10 gap-7 px-8 mx-auto ">
        <div class="bg-white rounded-lg shadow-[0px_0px_6px_rgba(0,0,0,0.5)] p-5 h-fit">
            <h2 class="font-bold text-[#e9702a] text-xl pb-4">POPULARIDADE</h2>

            <input type="checkbox" name="maisVotados" id="maisVotados" value="1" onchange="this.form.submit()"
                form="forumFilters" {{ request('maisVotados') ? 'checked' : '' }} />
            <label for="maisVotados">Mais votados</label><br />

            <input type="checkbox" name="maisComentados" id="maisComentados" value="1" onchange="this.form.submit()"
                form="forumFilters" {{ request('maisComentados') ? 'checked' : '' }} />
            <label for="maisComentados">Mais comentados</label><br />


        </div>

        <div class="min-w-0">
            <div class="py-5">
                <form method="GET" action="{{ route('forumProjetos') }}" id="forumFilters">
                    <div class="flex flex-col sm:flex-row gap-3">
                        <input class="min-w-0 flex-1 bg-[#ebf2fa] rounded-lg text-xs px-3 py-2" type="text"
                            name="pesquisarPublicacao" id="pesquisarPublicacao"
                            placeholder="Pesquisar por uma publicação..." value="{{ request('pesquisarPublicacao') }}" />
                        <button type="submit" aria-label="Pesquisar"
                            class="bg-[#629643] text-white rounded-lg px-3 py-2 flex justify-center items-center">
                            <img src="{{ asset('assets/img/icons8-pesquisar (1).svg') }}" alt="" />
                        </button>
                        <a href="{{ route('admin.postagem.cadastrar') }}"
                            class="bg-[#629643] text-white rounded-lg px-4 py-2 flex justify-center items-center whitespace-nowrap">
                            + Criar Post</a>
                    </div>

                    <div class="mt-4 overflow-x-auto pb-2">
                        <div class="flex w-max min-w-full items-center gap-2">
                            @foreach ($tags as $tag)
                                <label for="tag{{ $tag->id }}" class="shrink-0 cursor-pointer">
                                    <input class="peer sr-only" type="checkbox" name="tags[]" id="tag{{ $tag->id }}"
                                        value="{{ $tag->id }}" onchange="this.form.submit()"
                                        @checked(is_array(request('tags')) && in_array($tag->id, request('tags'))) />
                                    <span
                                        class="inline-flex rounded-md border border-[#05668d] bg-white px-3 py-2 text-sm text-[#05668d] peer-checked:border-[#629643] peer-checked:bg-[#629643] peer-checked:text-white">
                                        {{ $tag->nome }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </form>


                {{-- <div id="modal" class="hidden">
                    <div class="conteudoModal">
                        <span id="fechaModal" class="fechaModal">x</span>
                        <h2 id="modalTitulo">FAÇA SUA PUBLICAÇÃO</h2>
                        <hr id="linha" />
                        <p>
                            <strong>Leia atentamente antes de publicar no nosso fórum.</strong><br /><br />
                            Preencha corretamente os campos solicitados e certifique-se de
                            que sua publicação esteja em conformidade com as regras da
                            plataforma Todos por Um. Lembre-se: qualquer conteúdo
                            inadequado, malicioso ou que viole nossas diretrizes será
                            removido. O usuário responsável poderá receber um strike ou
                            até perder o acesso à conta.
                        </p>
                        <hr id="linha" />
                        <form>
                            <label class="titulo">Tags</label><br />

                            <input type="checkbox" name="educacao" id="educacao" class="tagOpcao" />
                            <label>Educação</label>

                            <input type="checkbox" name="infraestrutura" id="infraestrutura" class="tagOpcao" />
                            <label>Infraestrutura</label>

                            <input type="checkbox" name="sustentabilidade" id="sustentabilidade" class="tagOpcao" />
                            <label>Sustentabilidade</label>

                            <input type="checkbox" name="politica" id="politica" class="tagOpcao" />
                            <label>Política</label>

                            <input type="checkbox" name="tecnologia" id="tecnologia" class="tagOpcao" />
                            <label>Tecnologia</label>

                            <input type="checkbox" name="cidadania" id="cidadania" class="tagOpcao" />
                            <label>Cidadania</label>

                            <input type="checkbox" name="saude" id="saude" class="tagOpcao" />
                            <label>Saúde</label>

                            <input type="checkbox" name="lazer" id="lazer" class="tagOpcao" />
                            <label>Lazer</label>

                            <input type="checkbox" name="seguranca" id="seguranca" class="tagOpcao" />
                            <label>Segurança Pública</label>

                            <input type="checkbox" name="renda" id="renda" class="tagOpcao" />
                            <label>Empregabilidade e Renda</label>

                            <input type="checkbox" name="administracao" id="administracao" class="tagOpcao" />
                            <label>Administração Pública</label>

                            <input type="checkbox" name="transporte" id="transporte" class="tagOpcao" />
                            <label>Transporte</label>

                            <input type="checkbox" name="direitos" id="direitos" class="tagOpcao" />
                            <label>Direitos Humanos e Inclusão</label>

                            <input type="checkbox" name="planejamento" id="planejamento" class="tagOpcao" />
                            <label>Planejamento e Orçamento</label>

                            <br /><br />
                            <label for="tituloPublicacao" class="titulo">Título da publicação</label>
                            <br />
                            <input type="text" name="tituloPublicacao" id="tituloPublicacao" class="campo" />

                            <br /><br />
                            <label class="titulo">Conteúdo da publicação</label>
                            <br />
                            <textarea name="conteudoPublicacao" id="conteudoPublicacao" class="campo" rows="5" cols="100"></textarea>

                            <br /><br />
                            <input type="checkbox" name="cienteBotao" id="cienteBotao" class="tagOpcao" />
                            <label>Estou ciente das regras do site Todos por Um em relação a
                                postagems e tomo qualquer responsabilidade sobre minha
                                postagem.</label>

                            <div id="botaoPosicao">
                                <br /><br />
                                <button type="submit" class="botaoConfirmar">
                                    Publicar
                                </button>
                                <button type="reset" class="botaoConfirmar">Limpar</button>
                            </div>
                        </form>
                    </div>
                </div> --}}
            </div>

            <div>
                @forelse ($forum as $fp)
                    <section class="bg-white rounded-lg shadow-[0px_0px_6px_rgba(0,0,0,0.5)] mb-6 p-5 ">
                        <div class="flex justify-between py-1">
                            <div class="">
                                <ul class="flex flex-wrap gap-3 pb-3">
                                    @foreach ($fp->tags as $tag)
                                        <li class="bg-[#629643] text-white font-semibold rounded-lg px-2 py-1">
                                            {{ $tag->nome }}
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="text-[#333333]">Projeto por: {{ $fp->usuario->nome_exibicao ?? 'Desconhecido' }}
                            </div>
                        </div>
                        <h3 class="text-[#e9702a] font-bold pb-1">
                            <a href="{{ route('forumPostagem', $fp->id) }}">{{ $fp->titulo }}</a>
                        </h3>
                        </h3>
                        <p>
                            <strong>Objetivo:</strong> {{ $fp->conteudo }}
                        </p>
                        <div class="flex gap-2 pt-3 justify-end items-center">
                            <form action="{{ route('postagem.curtir', $fp->id) }}" method="post">
                                @method('put')
                                @csrf
                                <button type="submit" class="flex gap-1 items-center">
                                    <img src="{{ asset('assets/img/palm-of-hand.png') }}" width="20"
                                        class="{{ $fp->curtidas->contains(auth()->id()) ? 'opacity-100' : 'opacity-40' }}" />
                                    {{ $fp->curtidas->count() }}
                                </button>
                            </form>
                            <a href="{{ route('forumPostagem', $fp->id) }}" class="flex gap-1 items-center">
                                <img src="{{ asset('assets/img/chat (1).png') }}" width="20" />
                                {{ $fp->todos_comentarios_count }}
                            </a>
                            <a href="{{ route('contato') }}" aria-label="Denunciar publicação" title="Denunciar publicação"
                                class="flex items-center text-[#b11a1a] hover:text-[#05668d]">
                                <i class="fa-solid fa-flag" aria-hidden="true"></i>
                            </a>
                        </div>

                        @php
                            $primeiro = $fp->comentarios->where('excluido', false)->first();
                        @endphp

                        @if ($primeiro)
                            <div class="border-t border-slate-200 mt-4 pt-3 text-sm">
                                <p class="text-[#05668d] font-bold">
                                    {{ $primeiro->usuario->nome_exibicao ?? 'Desconhecido' }}</p>
                                <p class="text-[#333333]">{{ Str::limit($primeiro->conteudo, 120) }}</p>

                                @if ($fp->todos_comentarios_count > 1)
                                    <a href="{{ route('forumPostagem', $fp->id) }}"
                                        class="text-[#e9702a] font-bold text-xs">
                                        Ver tudo ({{ $fp->todos_comentarios_count }} comentários)
                                    </a>
                                @endif
                            </div>
                        @endif
                    </section>
                @empty

                    <diV>
                        Nenhuma publicação encontrada.
                    </diV>
                @endforelse


                <div class="flex justify-center items-center gap-1.5 ">
                    {{ $forum->links() }}
                </div>

            </div>
        </div>
    </div>
@endsection
