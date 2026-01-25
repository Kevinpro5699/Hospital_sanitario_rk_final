<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use \Illuminate\Database\Eloquent\SoftDeletes;

class Paciente extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'pacientes';

    protected $fillable = [
        'user_id',
        'fecha_nacimiento',
        'telefono',
        'direccion'
    ];

    /**Relacion de paciente pertenece a un usuario */
    public function user(){
        return $this->belongsTo(User::class);
    }

    /**Relacion de paciente tiene muchas citas */
    public function citas(){
        return $this->hasMany(Cita::class, 'id_paciente');
    }
}
