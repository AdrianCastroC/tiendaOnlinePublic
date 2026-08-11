<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Valoracion extends Model
{
    use HasFactory;

    // Nombre de la tabla asociada
    protected $table = 'valoraciones';

    // Activa el manejo automático de timestamps (created_at y updated_at) por Eloquent
    public $timestamps = true;

    // Campos que se pueden asignar masivamente
    protected $fillable = [
        'fk_id_producto',
        'fk_user_id',
        'valoracion',
        'opinion',
    ];

    // Relación con el modelo Producto
    public function producto()
    {
        return $this->belongsTo(Producto::class, 'fk_id_producto');
    }

    // Relación con el modelo Usuario
    public function usuario()
    {
        return $this->belongsTo(User::class, 'fk_user_id');
    }

    // Relación con el modelo Persona
    public function persona()
    {
        return $this->hasOneThrough(Persona::class, User::class, 'id', 'fk_user_id', 'fk_user_id', 'id');
    }

}
