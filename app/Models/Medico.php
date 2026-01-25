<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use \Illuminate\Database\Eloquent\SoftDeletes;

class Medico extends Model
{
    //
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'especialidad',
        'telefono'
    ];

    

    /**Relacion de médico pertenece a un usuario */
    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    //relación con el modelo cita
    public function citas()
    {
        return $this->hasMany(Cita::class, 'id_medico');
    }
}
