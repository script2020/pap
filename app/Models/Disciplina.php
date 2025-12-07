<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Disciplina extends Model
{
    protected $fillable = [
        'codigo',
        'nome',
        'carga_horaria',
        'tipo',
    ];
}
