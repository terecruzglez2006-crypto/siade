<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventario extends Model
{
    use HasFactory;

    protected $table = 'inventario_items';
    protected $primaryKey = 'id_lote'; // Llave primaria real de la tabla[cite: 13]
    public $timestamps = false;

}