<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    public function eleve()
{
    return $this->belongsTo(Eleve::class);
}

public function cours()
{
    return $this->belongsTo(Cours::class);
}
    //
}
