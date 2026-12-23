<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductoFoto extends Model
{
    protected $table = 'producto_fotos';

    protected $fillable = ['productos_id', 'ruta', 'orden'];
}
