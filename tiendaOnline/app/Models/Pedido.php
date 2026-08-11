<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Definición del modelo 'Pedido'
class Pedido extends Model
{
    // Especifica el nombre de la tabla en la base de datos
    protected $table = 'pedidos';
    
    // Define el campo 'id_pedido' como clave primaria de la tabla
    protected $primaryKey = 'id_pedido';

    // Desactiva el manejo automático de timestamps (created_at y updated_at) por Eloquent
    public $timestamps = true;

    // Especifica los campos que se pueden asignar masivamente
    protected $fillable = [
        'fk_user_id',                   // ID del usuario que realizó el pedido
        'estado',                       // ID del usuario que dio de baja el pedido
    ];

    // Relación de pertenencia con el modelo 'Usuario'
    public function usuario()
    {
        return $this->belongsTo(User::class, 'fk_user_id');
    }

    // Define la relación con las líneas del pedido
    public function lineasPedido()
    {
        return $this->hasMany(LineaPedido::class, 'fk_id_pedido'); // Asegúrate de que 'pedido_id' sea la clave correcta
    }

}
