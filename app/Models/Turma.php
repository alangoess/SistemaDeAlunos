<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Turma extends Model
{
    protected $fillable = [
        "turma",
        "escola_id"
    ];

public function user(){
    return $this->hasMany(User::class);
    }
public function escola(){
    return $this->belongsTo(Escola::class);
    }
}

