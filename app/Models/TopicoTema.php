<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TopicoTema extends Model
{
    protected $table = 'topicos_temas';
    protected $fillable = ['id_tema', 'topico'];

    public function tema()
    {
        return $this->belongsTo(Tema::class, 'id_tema');
    }

    public function opinioes()
    {
        return $this->belongsToMany(Opiniao::class, 'opinioes_topicos_temas', 'id_topico_tema', 'id_opiniao')
            ->withTimestamps();
    }
}
