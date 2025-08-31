<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cours extends Model
{
    public function enseignant()
{
    return $this->belongsTo(Enseignant::class);
}
public function notes()
{
    return $this->hasMany(Note::class);
}
    //
}
