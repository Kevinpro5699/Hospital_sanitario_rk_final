<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Receta extends Model
{
    use HasFactory;

    protected $table = 'recetas';

    protected $fillable = [
        'id_paciente',
        'id_medico',
        'nombre_receta',
        'comentario'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**Relación: una receta pertenece a un paciente */
    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'id_paciente');
    }

    /**Relación: una receta pertenece a un médico */
    public function medico()
    {
        return $this->belongsTo(Medico::class, 'id_medico');
    }

    /**Relación: a través del médico, obtener el usuario (datos del médico) */
    public function medicoUsuario()
    {
        return $this->medico()->with('user');
    }
}
