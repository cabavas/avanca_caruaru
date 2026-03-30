<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tema extends Model
{
    protected $table = 'temas';
    protected $fillable = ['nome'];

    public function topicos()
    {
        return $this->hasMany(TopicoTema::class, 'id_tema');
    }
}
