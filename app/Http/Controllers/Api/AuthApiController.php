<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Kreait\Firebase\Contract\Auth as FirebaseAuth;
use Illuminate\Support\Facades\DB;

class AuthApiController extends Controller
{


    // Login tradicional: manteremos temporariamente
    public function login(Request $request)
    {
        $request->validate([
            "email" => "required|email",
            "password" => "required"
        ]);

        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json([
                'mensagem' => 'Email ou senha inválidos'
            ], 401);
        }

        $usuario = Auth::user();

        if ($usuario->suspenso) {
            Auth::logout();

            return response()->json([
                'mensagem' => 'Sua conta está suspensa.'
            ], 403);
        }

        $token = $usuario->createToken('api-token')->plainTextToken;

        return response()->json([
            'token' => $token,
            'usuario' => $usuario
        ]);
    }

    // Login por Firebase
    public function firebaseLogin(Request $request, FirebaseAuth $firebaseAuth)
    {
        $request->validate([
            'id_token' => 'required|string',
        ]);

        try {
            $verifiedToken = $firebaseAuth->verifyIdToken(
                $request->input('id_token')
            );

            $firebaseUid = $verifiedToken->claims()->get('sub');

            if (empty($firebaseUid)) {
                return response()->json([
                    'mensagem' => 'Token Firebase sem identificação de usuário.',
                ], 401);
            }
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'mensagem' => 'Não foi possível validar a autenticação Firebase.',
            ], 401);
        }

        $usuario = User::where('firebase_uid', $firebaseUid)->first();

        if (!$usuario) {
            return response()->json([
                'mensagem' => 'Usuário autenticado no Firebase, mas ainda não possui cadastro no sistema.',
            ], 404);
        }

        if ($usuario->suspenso) {
            return response()->json([
                'mensagem' => 'Esta conta está suspensa.',
            ], 403);
        }

        $token = $usuario->createToken('flutter')->plainTextToken;

        return response()->json([
            'token' => $token,
            'usuario' => $usuario,
        ]);
    }



    // Cadastro por Firebase
    public function firebaseRegister(Request $request, FirebaseAuth $firebaseAuth)
    {

        $request->merge([
            'cpf' => preg_replace('/\D/', '', (string) $request->input('cpf')),
        ]);
        // 1. Validar os dados enviados pelo Flutter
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
        ]);

        // 2. Verificar o token recebido do Firebase
        try {
            $verifiedToken = $firebaseAuth->verifyIdToken(
                $dados['id_token']
            );

            $firebaseUid = $verifiedToken->claims()->get('sub');

            if (empty($firebaseUid)) {
                return response()->json([
                    'mensagem' => 'Token Firebase sem identificação de usuário.',
                ], 401);
            }

            // Conferir se o e-mail do token corresponde ao informado
            $emailFirebase = $verifiedToken->claims()->get('email');

            if (
                $emailFirebase &&
                strtolower($emailFirebase) !== strtolower($dados['email'])
            ) {
                return response()->json([
                    'mensagem' => 'O e-mail informado não corresponde à conta autenticada.',
                ], 422);
            }
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'mensagem' => 'Não foi possível validar a autenticação Firebase.',
            ], 401);
        }

        // 3. Verificar se já existe uma conta com esses dados
        if (User::where('firebase_uid', $firebaseUid)->exists()) {
            return response()->json([
                'mensagem' => 'Esta conta Firebase já possui cadastro no sistema.',
            ], 409);
        }

        if (User::where('email', $dados['email'])->exists()) {
            return response()->json([
                'mensagem' => 'Este e-mail já está cadastrado.',
            ], 422);
        }

        if (User::where('cpf', $dados['cpf'])->exists()) {
            return response()->json([
                'mensagem' => 'Este CPF já está cadastrado.',
            ], 422);
        }

        // 4. Criar o usuário no banco de dados
        try {
            $usuario = DB::transaction(function () use ($dados, $firebaseUid, $verifiedToken) {
                return User::create([
                    'firebase_uid' => $firebaseUid,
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
                    'email_verified_at' => $verifiedToken->claims()->get('email_verified')
                        ? now()
                        : null,
                ]);
            });

            // 5. Gerar o token de acesso do Laravel
            $token = $usuario->createToken('flutter')->plainTextToken;

            return response()->json([
                'mensagem' => 'Cadastro realizado com sucesso!',
                'token' => $token,
                'usuario' => $usuario,
            ], 201);
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'mensagem' => 'Não foi possível concluir o cadastro. Verifique os dados e tente novamente.',
            ], 500);
        }
    }


    // Validar os dígitos verificadores do CPF
    private function cpfValido(string $cpf): bool
    {
        // Rejeitar CPFs com todos os dígitos iguais
        if (preg_match('/^(\d)\1{10}$/', $cpf)) {
            return false;
        }

        // Calcular o primeiro dígito verificador
        $soma = 0;

        for ($i = 0; $i < 9; $i++) {
            $soma += (int) $cpf[$i] * (10 - $i);
        }

        $resto = ($soma * 10) % 11;
        $digito1 = $resto === 10 ? 0 : $resto;

        if ($digito1 !== (int) $cpf[9]) {
            return false;
        }

        // Calcular o segundo dígito verificador
        $soma = 0;

        for ($i = 0; $i < 10; $i++) {
            $soma += (int) $cpf[$i] * (11 - $i);
        }

        $resto = ($soma * 10) % 11;
        $digito2 = $resto === 10 ? 0 : $resto;

        return $digito2 === (int) $cpf[10];
    }


    // Logout
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            "mensagem" => "logout realizado"
        ]);
    }
}
