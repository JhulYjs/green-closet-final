<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CarritoUsuario extends Model
{
    use HasFactory;

    protected $table = 'carrito_usuarios';

    protected $fillable = [
        'usuario_id',
        'producto_id',
        'cantidad',
    ];
}
