<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cita extends Model
{
    //
    protected $fillable = [
        'id_paciente',
        'id_medico',
        'fecha',
        'hora_inicio',
        'hora_fin',
        'estado'
    ];

    //relación con el modelo medico
    public function medico()
    {
        return $this->belongsTo(Medico::class , 'id_medico');
    }


    //relación con el modelo paciente
    public function paciente()
    {
        return $this->belongsTo(Paciente::class , 'id_paciente');
    }
}
