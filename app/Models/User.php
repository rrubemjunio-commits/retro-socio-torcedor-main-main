<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'cpf',
        'telefone',
        'data_nascimento',
        'plano',
        'assinatura_iniciada_em',
        'assinatura_valida_ate',
        'empresa_id',
        'papel',
        'ativo'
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
            'ativo' => 'boolean',
            'data_nascimento' => 'date',
            'assinatura_iniciada_em' => 'datetime',
            'assinatura_valida_ate' => 'datetime',
        ];
    }

    public function empresa() : BelongsTo
    {
        return $this->belongsTo(Empresa::class);
    }

    public function reservasIngressos(): HasMany
    {
        return $this->hasMany(ReservaIngresso::class)->latest('data_jogo');
    }

    public function isAtivo(): bool
    {
        return $this->ativo;
    }

    public function isSuperAdmin(): bool
    {
        return $this->papel === 'superadmin';
    }

    public function isAdmin(): bool
    {
        return $this->papel === 'admin';
    }
}
