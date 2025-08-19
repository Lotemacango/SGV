<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Viagem extends Model
{
    public const STATUSES = ['agendado', 'confirmado', 'concluido', 'cancelado'];
    protected $fillable = [
        'cliente_id',
        'origem',
        'destino',
        'data_partida',
        'data_retorno',
        'status',
        'preco',
    ];

    protected $casts = [
        'data_partida' => 'datetime',
        'data_retorno' => 'datetime',
        'preco' => 'decimal:2',
    ];

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class)->withTrashed();
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            'confirmado' => 'info',
            'concluido' => 'success',
            'cancelado' => 'danger',
            default => 'secondary',
        };
    }
}
