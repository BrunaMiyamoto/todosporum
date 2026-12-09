<x-guest-layout>
    <div class="space-y-5">

        {{-- ETAPA 1: Entrar ou cadastrar --}}
        <section id="auth-choice-screen" class="space-y-5">
            <div class="text-center">
                <h1 class="text-2xl font-bold text-[#e9702a]">
                    Bem-vindo ao Todos Por Um
                </h1>

                <p class="mt-2 text-sm text-gray-600">
                    Escolha como deseja continuar.
                </p>
            </div>

            <div class="space-y-3">
                <button type="button" data-auth-choice="login"
                    class="w-full rounded-lg bg-[#629643] py-3 font-semibold text-white hover:opacity-90">
                    Entrar na minha conta
                </button>

                <button type="button" data-auth-choice="register"
                    class="w-full rounded-lg bg-[#e9702a] py-3 font-semibold text-white hover:opacity-90">
                    Criar uma conta
                </button>
            </div>
        </section>

        {{-- ETAPA 2: Escolher o método de autenticação --}}
        <section id="auth-method-screen" class="hidden space-y-5">
            <div class="text-center">
                <h1 id="auth-method-heading" class="text-2xl font-bold text-[#e9702a]">
                    Como deseja continuar?
                </h1>

                <p class="mt-2 text-sm text-gray-600">
                    Escolha uma das opções disponíveis.
                </p>
            </div>

            <div class="space-y-3">
                <button type="button" data-auth-method="email"
                    class="w-full rounded-lg border border-gray-300 py-3 font-semibold text-gray-700 hover:bg-gray-50">
                    <i class="fa-regular fa-envelope mr-2"></i>
                    E-mail e senha
                </button>

                <button type="button" data-auth-method="google"
                    class="w-full rounded-lg border border-gray-300 py-3 font-semibold text-gray-700 hover:bg-gray-50">
                    <i class="fa-brands fa-google mr-2"></i>
                    Continuar com Google
                </button>

                <button type="button" data-auth-method="phone"
                    class="w-full rounded-lg border border-gray-300 py-3 font-semibold text-gray-700 hover:bg-gray-50">
                    <i class="fa-solid fa-mobile-screen-button mr-2"></i>
                    Telefone (SMS)
                </button>
            </div>

            <button type="button" data-auth-back="choice" class="w-full text-sm text-[#05668d] underline">
                Voltar
            </button>
        </section>

        {{-- ETAPA 3A: E-mail e senha --}}
        <section id="auth-email-screen" class="hidden space-y-5">
            <div class="text-center">
                <h1 id="email-screen-title" class="text-2xl font-bold text-[#e9702a]">
                    Entre na sua conta
                </h1>

                <p class="mt-2 text-sm text-gray-600">
                    Informe seus dados para continuar.
                </p>
            </div>

            <form id="firebase-email-form" class="space-y-4">
                <div>
                    <label for="login-email" class="block text-sm font-semibold text-gray-700">
                        E-mail
                    </label>

                    <input id="login-email" type="email" autocomplete="username" required
                        class="mt-1 block w-full rounded-lg border-gray-300" placeholder="Digite seu e-mail">
                </div>

                <div>
                    <label for="login-password" class="block text-sm font-semibold text-gray-700">
                        Senha
                    </label>

                    <input id="login-password" type="password" autocomplete="current-password" required
                        class="mt-1 block w-full rounded-lg border-gray-300" placeholder="Digite sua senha">
                </div>

                <div id="email-confirm-password-area" class="hidden">
                    <label for="login-password-confirm" class="block text-sm font-semibold text-gray-700">
                        Confirme sua senha
                    </label>

                    <input id="login-password-confirm" type="password" autocomplete="new-password"
                        class="mt-1 block w-full rounded-lg border-gray-300" placeholder="Digite sua senha novamente">
                </div>

                <button id="email-auth-submit" type="submit"
                    class="w-full rounded-lg bg-[#629643] py-2.5 font-semibold text-white hover:opacity-90">
                    Entrar com e-mail
                </button>
            </form>

            <div id="reset-password-area" class="text-center">
                <button type="button" id="firebase-reset-password" class="text-sm text-[#05668d] underline">
                    Esqueci minha senha
                </button>
            </div>

            {{-- Vinculação de cadastro antigo, quando necessária --}}
            <div class="border-t pt-4">
                <button type="button" id="show-link-account"
                    class="w-full text-center text-sm text-[#05668d] underline">
                    Tenho um cadastro antigo e quero vinculá-lo
                </button>

                <div id="link-account-area" class="hidden mt-4 space-y-3 rounded-lg border border-orange-200 p-4">

                    <h2 class="font-semibold text-[#e9702a]">
                        Vincular cadastro existente
                    </h2>

                    <p class="text-sm text-gray-600">
                        Informe o e-mail e a senha que você utilizava anteriormente no Todos Por Um.
                    </p>

                    <input id="link-email" type="email" class="block w-full rounded-lg border-gray-300"
                        placeholder="E-mail do cadastro antigo">

                    <input id="link-old-password" type="password" class="block w-full rounded-lg border-gray-300"
                        placeholder="Senha antiga do Todos Por Um">

                    <button type="button" id="link-account-button"
                        class="w-full rounded-lg bg-[#e9702a] py-2 font-semibold text-white">
                        Vincular minha conta
                    </button>
                </div>
            </div>

            <button type="button" data-auth-back="method" class="w-full text-sm text-[#05668d] underline">
                Voltar às opções de autenticação
            </button>
        </section>

        {{-- ETAPA 3B: Google --}}
        <section id="auth-google-screen" class="hidden space-y-5">
            <div class="text-center">
                <h1 class="text-2xl font-bold text-[#e9702a]">
                    Continuar com Google
                </h1>

                <p class="mt-2 text-sm text-gray-600">
                    Você será direcionado para confirmar sua conta Google.
                </p>
            </div>

            <button type="button" id="google-login"
                class="w-full rounded-lg border border-gray-300 py-3 font-semibold text-gray-700 hover:bg-gray-50">
                <i class="fa-brands fa-google mr-2"></i>
                Continuar com Google
            </button>

            <button type="button" data-auth-back="method" class="w-full text-sm text-[#05668d] underline">
                Voltar às opções de autenticação
            </button>
        </section>

        {{-- ETAPA 3C: Telefone e SMS --}}
        <section id="auth-phone-screen" class="hidden space-y-5">
            <div class="text-center">
                <h1 class="text-2xl font-bold text-[#e9702a]">
                    Continuar com telefone
                </h1>

                <p class="mt-2 text-sm text-gray-600">
                    Informe seu número com código do país e DDD.
                    Exemplo: +5514999999999.
                </p>
            </div>

            <input id="login-phone" type="tel" class="block w-full rounded-lg border-gray-300"
                placeholder="+5514999999999">

            <div id="login-recaptcha"></div>

            <button type="button" id="phone-send-code"
                class="w-full rounded-lg border border-[#05668d] py-2.5 font-semibold text-[#05668d]">
                Enviar código SMS
            </button>

            <div id="phone-code-area" class="hidden space-y-3">
                <input id="login-phone-code" type="text" inputmode="numeric" autocomplete="one-time-code"
                    class="block w-full rounded-lg border-gray-300" placeholder="Código recebido por SMS">

                <button type="button" id="phone-confirm-code"
                    class="w-full rounded-lg bg-[#629643] py-2.5 font-semibold text-white">
                    Confirmar código
                </button>
            </div>

            <button type="button" data-auth-back="method" class="w-full text-sm text-[#05668d] underline">
                Voltar às opções de autenticação
            </button>
        </section>

        {{-- Mensagens de autenticação --}}
        <div id="firebase-message" class="hidden rounded-lg bg-gray-50 p-3 text-sm" role="alert"
            aria-live="polite"></div>

    </div>
</x-guest-layout>
