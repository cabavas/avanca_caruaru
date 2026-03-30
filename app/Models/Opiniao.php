<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Opiniao extends Model
{
    protected $table = 'opinioes';
    protected $fillable = [
        'nome',
        'cpf',
        'email',
        'telefone',
        'genero',
        'idade_id',
        'zona',
        'bairro_id',
        'bairro_rural',
        'observacao'
    ];

    public function idade()
    {
        return $this->belongsTo(Idade::class);
    }

    public function bairro()
    {
        return $this->belongsTo(Bairro::class);
    }

    public function topicos()
    {
        return $this->belongsToMany(TopicoTema::class, 'opinioes_topicos_temas', 'id_opiniao', 'id_topico_tema')
            ->withTimestamps();
    }
}
