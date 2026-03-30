<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bairro extends Model
{
    protected $table = 'bairros';
    protected $fillable = [
        'nome',
    ];

    public function opinioes()
    {
        return $this->hasMany(Opiniao::class);
    }
}
