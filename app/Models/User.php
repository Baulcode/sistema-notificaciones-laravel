<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'es_admin', 'preferencias'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /** Tipos de notificación que el usuario puede configurar. */
    public const TIPOS = [
        'pedido' => 'Nuevos pedidos',
        'mensaje' => 'Mensajes recibidos',
        'aviso' => 'Avisos del sistema',
    ];

    /** Canales disponibles: nombre del canal de Laravel => etiqueta. */
    public const CANALES = [
        'database' => 'En la campana',
        'mail' => 'Por email',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'es_admin' => 'boolean',
            'preferencias' => 'array',
        ];
    }

    public function pedidos(): HasMany
    {
        return $this->hasMany(Pedido::class);
    }

    public function scopeAdmins(Builder $query): Builder
    {
        return $query->where('es_admin', true);
    }

    /** ¿Quiere recibir este tipo de notificación por este canal? Por defecto, sí. */
    public function quiere(string $tipo, string $canal): bool
    {
        return (bool) ($this->preferencias[$tipo][$canal] ?? true);
    }

    /** Canales que usará una notificación de este tipo (lo llama via()). */
    public function canalesPara(string $tipo): array
    {
        return array_values(array_filter(
            array_keys(self::CANALES),
            fn (string $canal) => $this->quiere($tipo, $canal)
        ));
    }
}
