<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Idade extends Model
{
    protected $table = 'idades';
    protected $fillable = [
        'idade'
    ];

    public function opinioes()
    {
        return $this->hasMany(Opiniao::class);
    }
}
