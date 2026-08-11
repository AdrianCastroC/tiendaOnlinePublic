<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

// Definición del modelo 'Carrito'
class Carrito extends Model
{
    // Especifica el nombre de la tabla en la base de datos
    protected $table = 'carritos';

    // Define el campo 'id_carrito' como clave primaria de la tabla
    protected $primaryKey = 'id_carrito';

    // Desactiva el manejo automático de timestamps (created_at y updated_at) por Eloquent
    public $timestamps = true;

    // Especifica los campos que se pueden asignar masivamente
    protected $fillable = [
        'fk_user_id',         // Referencia al usuario propietario del carrito
    ];

    // Relación de pertenencia con el modelo 'User'
    public function user()
    {
        return $this->belongsTo(User::class, 'fk_user_id');
    }

    // Relación de uno a muchos con el modelo 'LineaCarrito'
    public function lineasCarrito()
    {
        return $this->hasMany(LineaCarrito::class, 'fk_id_carrito');
    }

}
