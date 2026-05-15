<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Carrito extends Model
{
    protected $table = "carritos";

    protected $fillable = [
        'producto',
        'precio',
        'cantidad',
        'subtotal'
    ];
}
