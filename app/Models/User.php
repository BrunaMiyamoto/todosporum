<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Casts\Attribute;

class User extends Authenticatable
{


    protected $table = "usuarios";

    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nome',
        'email',
        'password',
        'firebase_uid',
        'cpf',
        'dt_nasc',
        'nome_social',
        'contato',
        'termos_aceitos_em',
        'compartilhar_dados',
        'perfil',
        'cep',
        'rua',
        'bairro',
        'numero',
        'cidade',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'termos_aceitos_em' => 'datetime',
            'compartilhar_dados' => 'boolean',
        ];
    }
    protected function nomeExibicao(): Attribute
    {
        return Attribute::get(fn() => $this->nome_usuario ?: 'Usuário0' . $this->id);
    }
}
