<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Historial extends Model
{
    use HasFactory;

    protected $table = 'historiales';

    protected $fillable = [
        'id_paciente',
        'fecha',
        'diagnostico',
        'tratamiento'
    ];

    protected $casts = [
        'fecha' => 'date',
    ];

    //Relación: un historial pertenece a un paciente 
    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'id_paciente');
    }
}
