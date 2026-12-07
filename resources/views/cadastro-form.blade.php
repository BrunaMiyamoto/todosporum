@extends('layouts.site')

@section('titulo', 'Cadastro - Todos Por Um')

@section('conteudo')
    <div class="flex flex-col lg:flex-row gap-5 max-w-7xl m-auto font-sans">

        <div class="relative hidden lg:block">
            <img src="{{ asset('assets/img/conceito-de-diversidade-com-as-maos.jpg') }}"
                alt="Mãos unidas representando a participação coletiva" class="min-h-full min-w-[640px] object-cover">

            <div class="absolute inset-0 bg-gradient-to-r from-sky-900 to-slate-500 mix-blend-multiply"></div>
        </div>

        <div class="box-border p-6 w-full min-w-0 lg:min-w-[640px] lg:m-4">

            <h1 class="text-[#e9702a] font-bold text-2xl border-b-2 border-[#e9702a]">
                COMPLETE SEU CADASTRO
            </h1>

            <p class="py-5 text-sm">
                Preencha os dados abaixo para concluir seu cadastro no Todos Por Um.
                Campos marcados com (*) são obrigatórios. É necessário ter pelo
                menos 18 anos para utilizar a plataforma.
            </p>

            <div id="firebase-register-message" class="hidden rounded-lg bg-gray-50 p-3 mb-5 text-sm" role="alert">
            </div>

            <form data-firebase-register class="space-y-6">

                <h2 class="text-[#e9702a] font-bold text-xl">
                    DADOS PESSOAIS
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                    <div class="sm:col-span-2">
                        <label for="nome" class="block text-[#e9702a] font-bold">
                            Nome completo*
                        </label>

                        <input type="text" name="nome" id="nome" required maxlength="100"
                            class="mt-2 w-full rounded-xl border-gray-300 bg-[#ebf2fa]"
                            placeholder="Digite seu nome completo">
                    </div>

                    <div class="sm:col-span-2">
                        <label for="nome_social" class="block text-[#e9702a] font-bold">
                            Nome social
                        </label>

                        <input type="text" name="nome_social" id="nome_social" maxlength="100"
                            class="mt-2 w-full rounded-xl border-gray-300 bg-[#ebf2fa]"
                            placeholder="Digite seu nome social, se desejar">
                    </div>

                    <div class="sm:col-span-2">
                        <label for="email" class="block text-[#e9702a] font-bold">
                            E-mail*
                        </label>

                        <input type="email" name="email" id="email" required maxlength="100"
                            class="mt-2 w-full rounded-xl border-gray-300 bg-[#ebf2fa]" placeholder="Digite seu e-mail">
                    </div>

                    <div class="sm:col-span-2">
                        <label for="contato" class="block text-[#e9702a] font-bold">
                            Número de telefone*
                        </label>

                        <input type="tel" name="contato" id="contato" required maxlength="20"
                            class="mt-2 w-full rounded-xl border-gray-300 bg-[#ebf2fa]" placeholder="+5514999999999">
                    </div>

                    <div>
                        <label for="dt_nasc" class="block text-[#e9702a] font-bold">
                            Data de nascimento*
                        </label>

                        <input type="date" name="dt_nasc" id="dt_nasc" required
                            max="{{ now()->subYears(18)->toDateString() }}"
                            class="mt-2 w-full rounded-xl border-gray-300 bg-[#ebf2fa]">
                    </div>

                    <div>
                        <label for="cpf" class="block text-[#e9702a] font-bold">
                            CPF*
                        </label>

                        <input type="text" name="cpf" id="cpf" required maxlength="14"
                            class="mt-2 w-full rounded-xl border-gray-300 bg-[#ebf2fa]" placeholder="000.000.000-00">
                    </div>

                </div>

                <div class="space-y-3 text-sm">

                    <div class="flex items-start gap-2">
                        <input type="checkbox" name="compartilhar_dados" id="compartilhar_dados" value="1"
                            class="mt-1 rounded-sm">

                        <label for="compartilhar_dados">
                            Eu concordo em compartilhar meus dados com a equipe Todos Por Um.
                        </label>
                    </div>

                    <div class="flex items-start gap-2">
                        <input type="checkbox" name="aceite_termos" id="aceite_termos" value="1" required
                            class="mt-1 rounded-sm">

                        <label for="aceite_termos">
                            Eu li e concordo com os
                            <a href="{{ route('termosUso') }}" target="_blank" class="text-[#05668d] underline">
                                Termos de Serviço da comunidade
                            </a>.
                        </label>
                    </div>

                </div>

                <div class="flex flex-col-reverse sm:flex-row gap-3 justify-end">

                    <button type="reset" class="rounded-lg bg-gray-500 text-white py-2 px-5">
                        Limpar
                    </button>

                    <button type="submit" class="rounded-lg bg-[#629643] text-white py-2 px-5 font-semibold">
                        Concluir cadastro
                    </button>

                </div>

                <div class="border-t pt-5 text-center text-sm">
                    Já tem uma conta?
                    <a href="{{ route('login') }}" class="text-[#05668d] underline font-semibold">
                        Faça login
                    </a>
                </div>

            </form>
        </div>
    </div>
@endsection
