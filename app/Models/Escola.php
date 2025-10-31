<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Escola extends Model
{
    protected $fillable = [
        "nome"
    ];


    public function user(){
        return $this->hasMany(User::class);
    }
    public function turma(){
        return $this->hasMany(Turma::class);
    }
}
