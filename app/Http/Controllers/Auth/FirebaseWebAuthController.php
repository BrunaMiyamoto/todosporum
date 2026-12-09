<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Kreait\Firebase\Contract\Auth as FirebaseAuth;

class FirebaseWebAuthController extends Controller
{
    /**
     * Valida o ID token emitido pelo Firebase.
     */
    private function validarToken(string $idToken, FirebaseAuth $firebaseAuth)
    {
        try {
            $token = $firebaseAuth->verifyIdToken($idToken);
            $uid = $token->claims()->get('sub');

            if (!$uid) {
                return null;
            }

            return [
                'token' => $token,
                'uid' => $uid,
                'email' => $token->claims()->get('email', null),
                'email_verified' => (bool) $token->claims()->get('email_verified', false),
            ];
        } catch (\Throwable $e) {
            report($e);
            return null;
        }
    }

    /**
     * Cria a sessão tradicional do Laravel.
     */
    private function iniciarSessao(Request $request, User $usuario)
    {
        if ($usuario->suspenso) {
            return response()->json([
                'mensagem' => 'Sua conta está suspensa. Entre em contato com o suporte.',
            ], 403);
        }

        Auth::guard('web')->login($usuario);

        $request->session()->regenerate();

        return response()->json([
            'mensagem' => 'Autenticação realizada com sucesso!',
            'redirect' => route('dashboard'),
        ]);
    }

    /**
     * Login com Firebase.
     */
    public function login(Request $request, FirebaseAuth $firebaseAuth)
    {
        $dados = $request->validate([
            'id_token' => 'required|string',
        ]);

        $firebase = $this->validarToken($dados['id_token'], $firebaseAuth);

        if (!$firebase) {
            return response()->json([
                'mensagem' => 'Não foi possível validar sua autenticação. Tente novamente.',
            ], 401);
        }

        $usuario = User::where('firebase_uid', $firebase['uid'])->first();

        if (!$usuario) {
            return response()->json([
                'mensagem' => 'Esta conta Firebase ainda não está vinculada a um cadastro do Todos Por Um.',
                'codigo' => 'CONTA_NAO_VINCULADA',
            ], 404);
        }

        return $this->iniciarSessao($request, $usuario);
    }

    /**
     * Cadastro de um novo usuário.
     */
    public function register(Request $request, FirebaseAuth $firebaseAuth)
    {
        $request->merge([
            'cpf' => preg_replace('/\D/', '', (string) $request->input('cpf')),
        ]);

        $dados = $request->validate([
            'id_token' => 'required|string',
            'nome' => 'required|string|max:100',
            'nome_social' => 'nullable|string|max:100',
            'email' => 'required|email|max:100',
            'contato' => 'required|string|max:20',
            'dt_nasc' => [
                'required',
                'date',
                'before_or_equal:' . now()->subYears(18)->toDateString(),
            ],
            'cpf' => [
                'required',
                'digits:11',
                function ($attribute, $value, $fail) {
                    if (!$this->cpfValido($value)) {
                        $fail('O CPF informado é inválido.');
                    }
                },
            ],
            'compartilhar_dados' => 'sometimes|boolean',
            'aceite_termos' => 'required|accepted',
        ], [
            'dt_nasc.before_or_equal' => 'É necessário ter pelo menos 18 anos para criar uma conta.',
            'aceite_termos.accepted' => 'Você precisa aceitar os Termos de Serviço.',
        ]);

        $firebase = $this->validarToken($dados['id_token'], $firebaseAuth);

        if (!$firebase) {
            return response()->json([
                'mensagem' => 'Não foi possível validar sua autenticação Firebase.',
            ], 401);
        }

        if (
            $firebase['email'] &&
            strtolower($firebase['email']) !== strtolower($dados['email'])
        ) {
            return response()->json([
                'mensagem' => 'O e-mail informado não corresponde à conta autenticada.',
            ], 422);
        }

        if (User::where('firebase_uid', $firebase['uid'])->exists()) {
            return response()->json([
                'mensagem' => 'Esta conta Firebase já possui cadastro no sistema. Faça login.',
            ], 409);
        }

        if (User::where('email', $dados['email'])->exists()) {
            return response()->json([
                'mensagem' => 'Este e-mail já está cadastrado. Se a conta for sua, utilize a opção de vincular conta existente.',
                'codigo' => 'EMAIL_EXISTENTE',
            ], 409);
        }

        if (User::where('cpf', $dados['cpf'])->exists()) {
            return response()->json([
                'mensagem' => 'Este CPF já está cadastrado.',
            ], 422);
        }

        try {
            $usuario = DB::transaction(function () use ($dados, $firebase) {
                return User::create([
                    'firebase_uid' => $firebase['uid'],
                    'nome' => $dados['nome'],
                    'nome_social' => $dados['nome_social'] ?? null,
                    'email' => $dados['email'],
                    'contato' => $dados['contato'],
                    'dt_nasc' => $dados['dt_nasc'],
                    'cpf' => $dados['cpf'],
                    'password' => null,
                    'perfil' => 'usuario',
                    'termos_aceitos_em' => now(),
                    'compartilhar_dados' => $dados['compartilhar_dados'] ?? false,
                    'email_verified_at' => $firebase['email_verified'] ? now() : null,
                ]);
            });

            return $this->iniciarSessao($request, $usuario);
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'mensagem' => 'Não foi possível concluir o cadastro. Verifique se o e-mail ou CPF já estão cadastrados.',
            ], 500);
        }
    }

    /**
     * Vincula uma conta Firebase a um cadastro Laravel antigo.
     *
     * A senha antiga é exigida para comprovar a propriedade
     * do cadastro. Não vinculamos contas apenas por coincidência
     * de endereço de e-mail.
     */
    public function linkExisting(Request $request, FirebaseAuth $firebaseAuth)
    {
        $dados = $request->validate([
            'id_token' => 'required|string',
            'email' => 'required|email',
            'senha_antiga' => 'required|string',
        ]);

        $firebase = $this->validarToken($dados['id_token'], $firebaseAuth);

        if (!$firebase) {
            return response()->json([
                'mensagem' => 'Não foi possível validar sua autenticação Firebase.',
            ], 401);
        }

        if (
            $firebase['email'] &&
            strtolower($firebase['email']) !== strtolower($dados['email'])
        ) {
            return response()->json([
                'mensagem' => 'O e-mail da conta Firebase não corresponde ao cadastro informado.',
            ], 422);
        }

        $usuario = User::where('email', $dados['email'])->first();

        if (!$usuario) {
            return response()->json([
                'mensagem' => 'Não encontramos um cadastro antigo com esse e-mail.',
            ], 404);
        }

        if (!$usuario->password || !Hash::check($dados['senha_antiga'], $usuario->password)) {
            return response()->json([
                'mensagem' => 'A senha antiga informada está incorreta.',
            ], 422);
        }

        if ($usuario->firebase_uid && $usuario->firebase_uid !== $firebase['uid']) {
            return response()->json([
                'mensagem' => 'Este cadastro já está vinculado a outra conta Firebase.',
            ], 409);
        }

        $outroUsuario = User::where('firebase_uid', $firebase['uid'])
            ->where('id', '!=', $usuario->id)
            ->exists();

        if ($outroUsuario) {
            return response()->json([
                'mensagem' => 'Esta conta Firebase já está vinculada a outro cadastro.',
            ], 409);
        }

        $usuario->firebase_uid = $firebase['uid'];

        if ($firebase['email_verified'] && !$usuario->email_verified_at) {
            $usuario->email_verified_at = now();
        }

        $usuario->save();

        return $this->iniciarSessao($request, $usuario);
    }

    /**
     * Validação dos dígitos verificadores do CPF.
     */
    private function cpfValido(string $cpf): bool
    {
        if (preg_match('/^(\d)\1{10}$/', $cpf)) {
            return false;
        }

        $soma = 0;

        for ($i = 0; $i < 9; $i++) {
            $soma += (int) $cpf[$i] * (10 - $i);
        }

        $resto = ($soma * 10) % 11;
        $digito1 = $resto === 10 ? 0 : $resto;

        if ($digito1 !== (int) $cpf[9]) {
            return false;
        }

        $soma = 0;

        for ($i = 0; $i < 10; $i++) {
            $soma += (int) $cpf[$i] * (11 - $i);
        }

        $resto = ($soma * 10) % 11;
        $digito2 = $resto === 10 ? 0 : $resto;

        return $digito2 === (int) $cpf[10];
    }
}
