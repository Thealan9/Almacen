<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Registro extends Model
{
    protected $fillable = [
        'producto_id',
        'producto_nombre',
        'tipo',
        'cantidad_movida',
        'total'
    ];
    public function producto(){
    return $this->belongsTo(Product::class);
    }
}
