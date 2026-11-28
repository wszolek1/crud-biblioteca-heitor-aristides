<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Emprestimo extends Model
{
    use HasFactory;

    protected $table = 'emprestimos';

    protected $fillable = [
        'livro_id',
        'leitor_id',
        'data_emprestimo',
        'data_prevista_devolucao',
        'data_devolucao',
    ];

    protected function casts(): array
    {
        return [
            'data_emprestimo' => 'date',
            'data_prevista_devolucao' => 'date',
            'data_devolucao' => 'date',
        ];
    }

    public function livro(): BelongsTo
    {
        return $this->belongsTo(Livro::class)->withTrashed();
    }

    public function leitor(): BelongsTo
    {
        return $this->belongsTo(Leitor::class);
    }

    public function getStatusAttribute(): string
    {
        if ($this->data_devolucao) {
            return 'Devolvido';
        }

        return $this->data_prevista_devolucao->lt(today()) ? 'Atrasado' : 'Em aberto';
    }
}
