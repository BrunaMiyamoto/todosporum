<!doctype html>
<html lang="pt-br" class="fonte-{{ auth()->check() ? auth()->user()->tamanho_fonte : 'medio' }}">

<head>
    <title>@yield('titulo', 'Todos Por Um')</title>
    <meta charset="UTF-8" />
    <meta name="kaywords" content="política, Marília, ideias, comunidade, união" />
    <meta name="description"
        content="O projeto “Todos Por Um” consiste em um website no qual a população de Marília poderá acessar e contribuir com ideias, questões sociais ou projetos, propriamente ditos, cujo objetivo principal será o de levá-los até a Câmara Municipal para serem votados." />
    <meta name="author" content="Beatriz Ronchi, Bruna Miyamoto, Fernanda Oliveira e Taís Ferreira" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>


    <meta name="csrf-token" content="{{ csrf_token() }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

{{--  bg-[#9ec1e9] cor de teste fundo cabeçalho, fer gostou!! --}}

<body class="bg-[#ebf2fa] text-neutral-800 min-h-screen">
    <header
        class=" bg-[#ebf2fa] text-[#e9702a] p-2 items-center   shadow-[0px_0px_6px_rgba(0,0,0,0.5)] sticky top-0 z-[100] w-full">
        <div class="max-w-7xl mx-auto flex justify-between p-3 items-center ">
            <div class="font-bold text-xl"> <img class="max-w-16" src="{{ asset('assets/img/logo branco.png') }}"
                    alt="Logo do projeto" /></div>

            <div class="flex justify-end py-4 px-50 in-w-screen items-center max-w-7xl">
                <nav class="menu" id="menu" class="hover:text-blue-700 justify-end">
                    <a href="javascript:;" id="fechar-menu" class="hidden">
                        <i class="fa-solid fa-xmark "></i>
                    </a>
                    <ul id="menu" class="flex gap-10">
                        <li><a href="{{ route('home') }} "
                                class="text-orange-500 font-bold text-sm hover:text-bg-sky-700 py-2 ">Inicio</a>
                        </li>
                        <li><a
                                href="{{ route('forumProjetos') }}"class="text-orange-500 font-bold text-sm hover:text-bg-sky-700 py-2">Fórum</a>
                        </li>
                        <li><a
                                href="{{ route('sobreNos') }}"class="text-orange-500 font-bold text-sm hover:text-bg-sky-700 py-2">Sobre
                                Nós</a></li>
                        <li><a
                                href="{{ route('aprendaSobre') }}"class="text-orange-500 font-bold text-sm hover:text-bg-sky-700 py-2">Aprenda
                                Sobre</a></li>
                        <li><a
                                href="{{ route('contato') }}"class="text-orange-500 font-bold text-sm hover:text-bg-sky-700 py-2">Contato</a>
                        </li>
                    </ul>
                    @auth
                        <a href="{{ route('admin.perfil.index') }}" class="btn-login"
                            aria-label="Acessar perfil de {{ auth()->user()->nome_usuario ?? auth()->user()->nome }}">
                            <i class="fa-solid fa-user mr-2" aria-hidden="true"></i>
                            {{ auth()->user()->nome_usuario ?? auth()->user()->nome }}
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn-login">
                            <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>Login/Registre-se
                        </a>
                    @endauth
                </nav>
            </div>
            <div class="btn-desk" class="hover:text-sky-700 bg-orange-500">
                @auth
                    <a href="{{ route('admin.perfil.index') }}" class="btn-login"
                        aria-label="Acessar perfil de {{ auth()->user()->nome_usuario ?? auth()->user()->nome }}">
                        <i class="fa-solid fa-user mr-2" aria-hidden="true"></i>
                        {{ auth()->user()->nome_usuario ?? auth()->user()->nome }}
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn-login">
                        <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>Login/Registre-se
                    </a>
                @endauth
            </div>

            <button class="hamburguer" id="btn-menu" class="hamburguer" aria-label="abrirMenu" aria-expanded="false">
                <i class="fa-solid fa-bars"></i>
            </button>
        </div>
    </header>

    <main>
        @yield('conteudo')
    </main>


    <footer>
        <div class="border-b text-white flex gap-28 max-w-7xl mx-auto pt-12 pb-7">
            <div id="logorodape">
                <img id="logorodape" src="{{ asset('assets/img/logo branco.png') }}" alt="Logo Todos por Um"
                    width="170" height="90" />
            </div>
            <div id="responsivoRodape">
                <ul>
                    <li class="text-[#99cef3]">Fórum</li>
                    <li>
                        <a href="{{ route('forumProjetos') }}">Posts em destaque</a>
                    </li>
                </ul>

                <ul>
                    <li class="text-[#99cef3]">Sua área</li>
                    <li>
                        <a href="sua-conta.html">Sua conta</a>
                    </li>
                    <li>
                        <a href="suas-postagens.html">Suas postagens</a>
                    </li>
                    <li>
                        <a href="{{ route('segurancaPrivacidade') }}">Segurança e privacidade</a>
                    </li>
                    <li>
                        <a href="acessibilidade.html">Acessibilidade</a>
                    </li>
                </ul>

                <ul>
                    <li class="text-[#99cef3]">Sobre nós</li>
                    <li>
                        <a href="{{ route('sobreNos') }}">Sobre o projeto</a>
                    </li>
                    <li>
                        <a href="{{ route('sobreNos') }}">Nossos objetivos</a>
                    </li>
                    <li>
                        <a href="{{ route('faq') }}">FAQ</a>
                    </li>
                </ul>

                <ul>
                    <li class="text-[#99cef3]">Contato</li>
                    <li>
                        <a href="{{ route('contato') }}">Entre em contato</a>
                    </li>
                </ul>

                <ul>
                    <li class="text-[#99cef3]">Aprenda Sobre</li>
                    <li>
                        <a href="{{ route('aprendaVideos') }}">Vídeos</a>
                    </li>
                    <li>
                        <a href="{{ route('aprendaSobre') }}">Artigos</a>
                    </li>
                </ul>

                <ul>
                    <li class="text-[#99cef3]">Nossas políticas</li>
                    <li>
                        <a href="{{ route('politicaPrivacidade') }}">Políticas de privacidade</a>
                    </li>
                    <li>
                        <a href="{{ route('politicaCookies') }}">Políticas de cookies</a>
                    </li>
                    <li>
                        <a href="{{ route('termosUso') }}">Termos de Uso</a>
                    </li>
                </ul>
            </div>
        </div>


        <div class="max-w-7xl pt-8 justify-between px-8 text-white grid grid-cols-1 sm:grid-cols-2 mx-auto pb-10">
            <div class="flex justify-center pb-6">
                <p class="text-sm ">Todos os direitos reservados</p>
            </div>

            <div class="flex gap-1 justify-center">
                <img src="{{ asset('assets/img/youtube-circle.png') }}" alt="Ícone Youtube" width="35"
                    height="30" />
                <img src="{{ asset('assets/img/twitter-alt-circle.png') }}" alt="Ícone Twitter" width="35"
                    height="30" />
                <img src="{{ asset('assets/img/whatsapp-circle.png') }}" alt="Ícone Whatsapp" width="35"
                    height="30" />
                <img src="{{ asset('assets/img/facebook (1).png') }}" alt="Ícone Facebook" width="35"
                    height="30" />
                <img src="{{ asset('assets/img/instagram-circle.png') }}" alt="Ícone Instagram" width="35"
                    height="30" />
            </div>

        </div>


    </footer>
    <script>
        const btnMenu = document.getElementById("btn-menu");
        const menu = document.getElementById("menu");
        const btnFecharMenu = document.getElementById("fechar-menu");
        const main = document.querySelector("main");

        btnMenu.addEventListener("click", () => {
            menu.classList.add("menu-show");
        });
        btnFecharMenu.addEventListener("click", () => {
            menu.classList.remove("menu-show");
        });

        main.addEventListener("click", () => {
            menu.classList.remove("menu-show");
        });
    </script>

</body>

</html>
