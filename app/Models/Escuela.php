<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Escuela extends Model
{
    protected $table = 'cat_escuelas';
    protected $primaryKey = 'id_escuela';
    public $timestamps = false;

    protected $fillable = [
        'cct', 'nom_escuela', 'turno', 'niv_edu', 
        'modalidad', 'ruta', 'beneficiarios', 'latitud', 'longitud'
    ];
}