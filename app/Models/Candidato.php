<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Candidato extends Model
{
    //
    protected $fillable = [
        'user_id',
        'vacante_id',
        'cv'
    ];

    //Si como nombre de la función se coloca el mismo nombre de la tabla a la cual se va a establecer la relación, entonces Laravel nos ayuda en el proceso y no es necesario especificar la llave foránea.
    public function user(){
        return $this->belongsTo(User::class);
    }
}
