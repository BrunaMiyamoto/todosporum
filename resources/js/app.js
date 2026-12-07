
import './bootstrap';
import { auth } from './firebase';

import Alpine from 'alpinejs';

import {
    GoogleAuthProvider,
    signInWithEmailAndPassword,
    createUserWithEmailAndPassword,
    signInWithPopup,
    signInWithPhoneNumber,
    RecaptchaVerifier,
    sendPasswordResetEmail,
    signOut
} from 'firebase/auth';

window.Alpine = Alpine;
Alpine.start();

const googleProvider = new GoogleAuthProvider();

let confirmationResult = null;
let loginRecaptcha = null;
let authMode = 'login';

// --------------------------------------------------
// Elementos e funções auxiliares
// --------------------------------------------------

function elemento(seletor) {
    return document.querySelector(seletor);
}

function csrfToken() {
    return elemento('meta[name="csrf-token"]')?.content;
}

function mostrarMensagem(seletor, mensagem, erro = false) {
    const campo = elemento(seletor);

    if (!campo) {
        console[erro ? 'error' : 'log'](mensagem);
        return;
    }

    campo.textContent = mensagem;
    campo.classList.remove('hidden');
    campo.classList.toggle('text-red-600', erro);
    campo.classList.toggle('text-green-600', !erro);
}

function limparMensagem(seletor = '#firebase-message') {
    const campo = elemento(seletor);

    if (!campo) return;

    campo.textContent = '';
    campo.classList.add('hidden');
    campo.classList.remove('text-red-600', 'text-green-600');
}

function mostrarTela(tela) {
    const telas = [
        '#auth-choice-screen',
        '#auth-method-screen',
        '#auth-email-screen',
        '#auth-google-screen',
        '#auth-phone-screen'
    ];

    telas.forEach((seletor) => {
        elemento(seletor)?.classList.add('hidden');
    });

    elemento(tela)?.classList.remove('hidden');
    limparMensagem();
}

function voltarParaEscolha() {
    authMode = 'login';
    mostrarTela('#auth-choice-screen');
}

function selecionarModo(modo) {
    authMode = modo;

    const titulo = elemento('#auth-method-heading');

    if (titulo) {
        titulo.textContent = modo === 'register'
            ? 'Como deseja criar sua conta?'
            : 'Como deseja entrar?';
    }

    mostrarTela('#auth-method-screen');
}

function selecionarMetodo(metodo) {
    limparMensagem();

    if (metodo === 'email') {
        const cadastro = authMode === 'register';

        elemento('#email-screen-title').textContent = cadastro
            ? 'Crie sua conta com e-mail'
            : 'Entre na sua conta';

        elemento('#email-auth-submit').textContent = cadastro
            ? 'Criar conta com e-mail'
            : 'Entrar com e-mail';

        elemento('#email-confirm-password-area')
            ?.classList.toggle('hidden', !cadastro);

        elemento('#reset-password-area')
            ?.classList.toggle('hidden', cadastro);

        elemento('#login-password').autocomplete = cadastro
            ? 'new-password'
            : 'current-password';

        mostrarTela('#auth-email-screen');
        return;
    }

    if (metodo === 'google') {
        mostrarTela('#auth-google-screen');
        return;
    }

    if (metodo === 'phone') {
        mostrarTela('#auth-phone-screen');
        return;
    }
}

async function enviarParaLaravel(url, dados) {
    const resposta = await fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken()
        },
        credentials: 'same-origin',
        body: JSON.stringify(dados)
    });

    let resultado = {};

    try {
        resultado = await resposta.json();
    } catch {
        throw new Error('O servidor retornou uma resposta inválida.');
    }

    if (!resposta.ok) {
        const erro = new Error(
            resultado.mensagem ||
            resultado.message ||
            'Não foi possível concluir a autenticação.'
        );

        erro.status = resposta.status;
        erro.codigo = resultado.codigo;

        throw erro;
    }

    return resultado;
}

// --------------------------------------------------
// Autenticação Firebase e sessão Laravel
// --------------------------------------------------

async function finalizarAutenticacao(usuario) {
    const idToken = await usuario.getIdToken();

    try {
        const resultado = await enviarParaLaravel(
            '/firebase/web-login',
            { id_token: idToken }
        );

        sessionStorage.removeItem('firebase_pending_token');

        window.location.href = resultado.redirect || '/dashboard';

    } catch (erro) {
        if (
            erro.status === 404 &&
            (
                erro.codigo === 'CONTA_NAO_VINCULADA' ||
                erro.message.toLowerCase().includes('não vinculada')
            )
        ) {
            sessionStorage.setItem('firebase_pending_token', idToken);
            window.location.href = '/cadastro';
            return;
        }

        throw erro;
    }
}

async function iniciarCadastroComplementar(usuario) {
    const idToken = await usuario.getIdToken();

    sessionStorage.setItem('firebase_pending_token', idToken);

    window.location.href = '/cadastro';
}

// --------------------------------------------------
// Mensagens de erro Firebase
// --------------------------------------------------

function mensagemErroFirebase(erro) {
    const mensagens = {
        'auth/invalid-credential': 'E-mail ou senha incorretos.',
        'auth/user-not-found': 'Não encontramos uma conta com esse e-mail.',
        'auth/wrong-password': 'Senha incorreta.',
        'auth/invalid-email': 'Informe um e-mail válido.',
        'auth/user-disabled': 'Esta conta está desativada.',
        'auth/too-many-requests': 'Muitas tentativas. Aguarde e tente novamente.',
        'auth/popup-closed-by-user': 'A janela de autenticação foi fechada.',
        'auth/popup-blocked': 'O navegador bloqueou a janela de autenticação.',
        'auth/unauthorized-domain': 'Este domínio não está autorizado no Firebase.',
        'auth/invalid-phone-number': 'Informe um telefone válido com DDD.',
        'auth/code-expired': 'O código expirou. Solicite outro.',
        'auth/invalid-verification-code': 'O código informado está incorreto.',
        'auth/email-already-in-use': 'Este e-mail já possui uma conta. Escolha a opção Entrar.',
        'auth/weak-password': 'A senha deve ter pelo menos 6 caracteres.',
        'auth/missing-password': 'Informe sua senha.',
        'auth/account-exists-with-different-credential':
            'Este e-mail já está associado a outra forma de autenticação.'
    };

    return mensagens[erro.code] ||
        erro.message ||
        'Ocorreu um erro na autenticação.';
}

// --------------------------------------------------
// Navegação entre as etapas
// --------------------------------------------------

document.querySelectorAll('[data-auth-choice]').forEach((botao) => {
    botao.addEventListener('click', () => {
        selecionarModo(botao.dataset.authChoice);
    });
});

document.querySelectorAll('[data-auth-method]').forEach((botao) => {
    botao.addEventListener('click', () => {
        selecionarMetodo(botao.dataset.authMethod);
    });
});

document.querySelectorAll('[data-auth-back]').forEach((botao) => {
    botao.addEventListener('click', () => {
        const destino = botao.dataset.authBack;

        if (destino === 'choice') {
            voltarParaEscolha();
        } else if (destino === 'method') {
            mostrarTela('#auth-method-screen');
        }
    });
});

// --------------------------------------------------
// Login e cadastro com e-mail e senha
// --------------------------------------------------

const emailForm = elemento('#firebase-email-form');

if (emailForm) {
    emailForm.addEventListener('submit', async (evento) => {
        evento.preventDefault();

        const email = elemento('#login-email')?.value.trim();
        const senha = elemento('#login-password')?.value;
        const confirmarSenha = elemento('#login-password-confirm')?.value;

        if (!email || !senha) {
            mostrarMensagem(
                '#firebase-message',
                'Informe seu e-mail e sua senha.',
                true
            );
            return;
        }

        try {
            if (authMode === 'register') {
                if (senha !== confirmarSenha) {
                    mostrarMensagem(
                        '#firebase-message',
                        'As senhas informadas não são iguais.',
                        true
                    );
                    return;
                }

                if (senha.length < 6) {
                    mostrarMensagem(
                        '#firebase-message',
                        'A senha deve ter pelo menos 6 caracteres.',
                        true
                    );
                    return;
                }

                mostrarMensagem(
                    '#firebase-message',
                    'Criando sua conta...'
                );

                const credencial = await createUserWithEmailAndPassword(
                    auth,
                    email,
                    senha
                );

                await iniciarCadastroComplementar(credencial.user);

            } else {
                mostrarMensagem(
                    '#firebase-message',
                    'Autenticando...'
                );

                const credencial = await signInWithEmailAndPassword(
                    auth,
                    email,
                    senha
                );

                await finalizarAutenticacao(credencial.user);
            }

        } catch (erro) {
            mostrarMensagem(
                '#firebase-message',
                mensagemErroFirebase(erro),
                true
            );
        }
    });
}

// --------------------------------------------------
// Login ou cadastro com Google
// --------------------------------------------------

const botaoGoogle = elemento('#google-login');

if (botaoGoogle) {
    botaoGoogle.addEventListener('click', async (evento) => {
        evento.preventDefault();

        try {
            mostrarMensagem(
                '#firebase-message',
                'Conectando com o Google...'
            );

            const credencial = await signInWithPopup(
                auth,
                googleProvider
            );

            await finalizarAutenticacao(credencial.user);

        } catch (erro) {
            mostrarMensagem(
                '#firebase-message',
                mensagemErroFirebase(erro),
                true
            );
        }
    });
}

// --------------------------------------------------
// Login ou cadastro com telefone e SMS
// --------------------------------------------------

const botaoEnviarCodigo = elemento('#phone-send-code');

if (botaoEnviarCodigo) {
    botaoEnviarCodigo.addEventListener('click', async (evento) => {
        evento.preventDefault();

        const telefone = elemento('#login-phone')?.value.trim();

        if (!telefone) {
            mostrarMensagem(
                '#firebase-message',
                'Informe seu telefone com código do país e DDD.',
                true
            );
            return;
        }

        try {
            const container = elemento('#login-recaptcha');

            if (!container) {
                throw new Error('Não foi encontrado o espaço do reCAPTCHA.');
            }

            if (!loginRecaptcha) {
                loginRecaptcha = new RecaptchaVerifier(
                    auth,
                    'login-recaptcha',
                    { size: 'invisible' }
                );
            }

            mostrarMensagem(
                '#firebase-message',
                'Enviando código SMS...'
            );

            confirmationResult = await signInWithPhoneNumber(
                auth,
                telefone,
                loginRecaptcha
            );

            elemento('#phone-code-area')?.classList.remove('hidden');

            mostrarMensagem(
                '#firebase-message',
                'Código enviado. Verifique seu telefone.'
            );

        } catch (erro) {
            loginRecaptcha?.clear();
            loginRecaptcha = null;

            mostrarMensagem(
                '#firebase-message',
                mensagemErroFirebase(erro),
                true
            );
        }
    });
}

const botaoConfirmarCodigo = elemento('#phone-confirm-code');

if (botaoConfirmarCodigo) {
    botaoConfirmarCodigo.addEventListener('click', async (evento) => {
        evento.preventDefault();

        const codigo = elemento('#login-phone-code')?.value.trim();

        if (!confirmationResult || !codigo) {
            mostrarMensagem(
                '#firebase-message',
                'Solicite o código e informe-o para continuar.',
                true
            );
            return;
        }

        try {
            mostrarMensagem(
                '#firebase-message',
                'Verificando código...'
            );

            const credencial = await confirmationResult.confirm(codigo);

            await finalizarAutenticacao(credencial.user);

        } catch (erro) {
            mostrarMensagem(
                '#firebase-message',
                mensagemErroFirebase(erro),
                true
            );
        }
    });
}

// --------------------------------------------------
// Recuperação de senha
// --------------------------------------------------

const botaoRecuperarSenha = elemento('#firebase-reset-password');

if (botaoRecuperarSenha) {
    botaoRecuperarSenha.addEventListener('click', async (evento) => {
        evento.preventDefault();

        const email = elemento('#login-email')?.value.trim();

        if (!email) {
            mostrarMensagem(
                '#firebase-message',
                'Informe seu e-mail para receber o link de recuperação.',
                true
            );
            elemento('#login-email')?.focus();
            return;
        }

        try {
            mostrarMensagem(
                '#firebase-message',
                'Enviando o link de recuperação...'
            );

            await sendPasswordResetEmail(auth, email);

            mostrarMensagem(
                '#firebase-message',
                'Enviamos um link de recuperação para seu e-mail. Verifique também a caixa de spam.'
            );

        } catch (erro) {
            mostrarMensagem(
                '#firebase-message',
                mensagemErroFirebase(erro),
                true
            );
        }
    });
}

// --------------------------------------------------
// Vinculação de conta antiga do Laravel
// --------------------------------------------------

const botaoMostrarVinculacao = elemento('#show-link-account');

if (botaoMostrarVinculacao) {
    botaoMostrarVinculacao.addEventListener('click', () => {
        elemento('#link-account-area')?.classList.toggle('hidden');
    });
}

const botaoVincular = elemento('#link-account-button');

if (botaoVincular) {
    botaoVincular.addEventListener('click', async (evento) => {
        evento.preventDefault();

        const email = elemento('#link-email')?.value.trim();
        const senhaAntiga = elemento('#link-old-password')?.value;

        if (!auth.currentUser || !email || !senhaAntiga) {
            mostrarMensagem(
                '#firebase-message',
                'Preencha o e-mail e a senha antiga da conta.',
                true
            );
            return;
        }

        try {
            const idToken = await auth.currentUser.getIdToken();

            const resultado = await enviarParaLaravel(
                '/firebase/link-account',
                {
                    id_token: idToken,
                    email,
                    senha_antiga: senhaAntiga
                }
            );

            window.location.href = resultado.redirect || '/dashboard';

        } catch (erro) {
            mostrarMensagem(
                '#firebase-message',
                erro.message,
                true
            );
        }
    });
}

// --------------------------------------------------
// Cadastro complementar no Laravel
// O usuário já deve estar autenticado no Firebase.
// --------------------------------------------------

const registerForm = elemento('[data-firebase-register]');

if (registerForm) {
    registerForm.addEventListener('submit', async (evento) => {
        evento.preventDefault();

        const idToken = sessionStorage.getItem('firebase_pending_token');

        if (!idToken) {
            mostrarMensagem(
                '#firebase-register-message',
                'Sua autenticação expirou. Volte à tela inicial e escolha como deseja entrar.',
                true
            );
            return;
        }

        const obterValor = (seletor) =>
            elemento(seletor)?.value.trim() || '';

        const dados = {
            id_token: idToken,
            nome: obterValor('#nome'),
            nome_social: obterValor('#nome_social'),
            email: obterValor('#email'),
            contato: obterValor('#contato'),
            dt_nasc: obterValor('#dt_nasc'),
            cpf: obterValor('#cpf'),
            compartilhar_dados:
                elemento('#compartilhar_dados')?.checked || false,
            aceite_termos:
                elemento('#aceite_termos')?.checked || false
        };

        if (!dados.aceite_termos) {
            mostrarMensagem(
                '#firebase-register-message',
                'É necessário aceitar os termos para continuar.',
                true
            );
            return;
        }

        try {
            mostrarMensagem(
                '#firebase-register-message',
                'Concluindo seu cadastro...'
            );

            const resultado = await enviarParaLaravel(
                '/firebase/web-register',
                dados
            );

            sessionStorage.removeItem('firebase_pending_token');

            window.location.href = resultado.redirect || '/dashboard';

        } catch (erro) {
            mostrarMensagem(
                '#firebase-register-message',
                erro.message,
                true
            );
        }
    });
}

// --------------------------------------------------
// Logout
// --------------------------------------------------

document.querySelectorAll('form').forEach((formulario) => {
    const acao = formulario.getAttribute('action') || '';

    if (!acao.includes('/logout')) {
        return;
    }

    formulario.addEventListener('submit', async () => {
        try {
            await signOut(auth);
        } catch (erro) {
            console.error('Erro ao encerrar sessão Firebase:', erro);
        }
    });
});

console.log('Autenticação Firebase Web carregada.');
