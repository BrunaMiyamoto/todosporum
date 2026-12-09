{{-- @dd($aprendaPost) --}}
@extends('layouts.site')

@section('conteudo')
    <div class=" bg-[#ebf2fa] pb-12 max-w-4xl text-sm grid grid-cols-1 px-8 sm:grid-cols-[auto_1fr] mx-auto gap-9 mt-10">

        <div class="sm:max-w-60 ">
            <div class="bg-white overflow-hidden shadow-[0px_0px_6px_rgba(0,0,0,0.5)] rounded-lg sm:rounded-lg px-4 h-full ">

                <div id="blocos" class="flex py-4 px-6 ">
                    <div class="abasConfig">
                        <ul class="text-[#333333] font-bold ">
                            <li class="flex gap-2 py-3 ">
                                <img src="{{ asset('assets/img/user.png') }}" alt="Sua conta" width="30" /><x-nav-link
                                    :href="route('admin.perfil.index')" :active="request()->routeIs('admin.perfil.index')">
                                    Seu Perfil
                                </x-nav-link>
                            </li>

                            @if (auth()->user()->perfil === 'admin')
                                <li class="flex gap-2 py-3">
                                    <img src="{{ asset('assets/img/icons8-primeiro-plano-do-grupo-selecionado-60.png') }}"
                                        alt="Usuários" width="30" />
                                    <x-nav-link :href="route('admin.usuarios.index')" :active="request()->routeIs('admin.usuarios.index')">
                                        Usuários
                                    </x-nav-link>
                                </li>
                            @endif

                            <li class="flex gap-2 py-3 ">
                                <img src="{{ asset('assets/img/comment.png') }}" alt="Suas postagens"
                                    width="30" /><x-nav-link :href="route('admin.postagem.index')" :active="request()->routeIs('admin.postagem.index')">
                                    Suas Postagens
                                </x-nav-link>
                            </li>

                            @if (auth()->user()->perfil === 'admin' || auth()->user()->perfil === 'moderador')
                                <li class="flex gap-2 py-3">
                                    <img src="{{ asset('assets/img/icons8-mensagens-96.png') }}" alt="Moderação"
                                        width="30" />
                                    <x-nav-link :href="route('admin.postagem.moderacao')" :active="request()->routeIs('admin.postagem.moderacao')">
                                        Moderação
                                    </x-nav-link>
                                </li>
                            @endif
                            <li class="flex gap-2 py-3 ">
                                <img src="{{ asset('assets/img/icons8-conteúdo-96.png') }}" alt="Suas postagens"
                                    width="30" /><x-nav-link :href="route('admin.aprendaSobre.index')" :active="request()->routeIs('admin.aprendaSobre.index')">
                                    Aprenda Sobre
                                </x-nav-link>
                            </li>
                            <li class="flex gap-2 py-3">
                                <img src="{{ asset('assets/img/lock.png') }}" alt="Segurança e privacidade"
                                    width="30" />

                                <x-responsive-nav-link :href="route('profile.edit')">
                                    {{ __('Segurança') }}
                                </x-responsive-nav-link>
                            </li>
                            <li class="flex gap-2 py-3">
                                <img src="{{ asset('assets/img/setting-lines.png') }}" alt="Acessibilidade"
                                    width="30" /> <x-nav-link :href="route('admin.acessibilidade.index')" :active="request()->routeIs('admin.acessibilidade.index')">
                                    Acessibilidade
                                </x-nav-link>
                            </li>

                            <li class="flex gap-2 py-3">
                                <img src="{{ asset('assets/img/logout.png ') }}"alt="Sair" width="30" />

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf

                                    <x-responsive-nav-link :href="route('logout')"
                                        onclick="event.preventDefault();
                                        this.closest('form').submit();">
                                        {{ __('Log Out') }}
                                    </x-responsive-nav-link>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <form action="{{ route('admin.acessibilidade.armazenar') }}" method="post" enctype="multipart/form-data">

            @csrf
            <div
                class="bg-white overflow-hidden shadow-[0px_0px_6px_rgba(0,0,0,0.5)] rounded-lg sm:rounded-lg py-10 px-14 mx-auto">

                <p class="font-bold text-xl pb-3">ACESSIBILIDADE</p>
                <p class="border-t border-slate-500 pb-5"></p>
                <p>Estilização de elementos</p>

                <div class="py-5">
                    <label for="tamanhofonte" class="text-[#05668d] font-bold text-sm">Tamanho da Fonte:</label>
                    <select name="tamanhofonte" id="tamanhofonte"
                        class="bg-[#ebf2fa] border-none rounded-md text-[#333333]" required>
                        <option value="">Selecione...</option>
                        <option value="pequeno" @selected(old('tamanhofonte', auth()->user()->tamanho_fonte) === 'pequeno')>
                            Pequeno
                        </option>
                        <option value="medio" @selected(old('tamanhofonte', auth()->user()->tamanho_fonte) === 'medio')>
                            Médio
                        </option>
                        <option value="grande" @selected(old('tamanhofonte', auth()->user()->tamanho_fonte) === 'grande')>
                            Grande
                        </option>
                    </select>
                </div>




                <div class="py-6 flex justify-start">
                    <button type="submit" class="bg-[#629643] text-white p-1.5 rounded-md">Salvar Alterações</button>
                </div>


            </div>
        </form>

    </div>
@endsection
