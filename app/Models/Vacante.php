<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vacante extends Model
{

    protected $casts = ['ultimo_dia'=>'date'];
    //
    protected $fillable =[
        'titulo',
        'salario_id',
        'categoria_id',
        'empresa',
        'ultimo_dia',
        'descripcion',
        'imagen',
        'user_id'
    ];

    // Creamos dos funciones del tipo 'pertenece a', con el objetivo que laravel cree una relacion con esas tablas, para consultar los valores categoria_id y salario_id.
    // Estas funciones se usan en la vista mostrar-vacantee.blade.php

    public function categoria(){
        return $this->belongsTo(Categoria::class);
    }

    public function salario(){
        return $this->belongsTo(Salario::class);
    }

    public function candidatos(){
        return $this->hasMany(Candidato::class)->orderBy('created_at','DESC');
    }

    public function reclutador(){
        return $this->belongsTo(User::class, 'user_id');
    } 
} 
