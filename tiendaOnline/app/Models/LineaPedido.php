<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

// Definición del modelo 'LineaPedido'
class LineaPedido extends Model
{
    // Especifica el nombre de la tabla en la base de datos
    protected $table = 'lineas_pedidos';

    // Define el campo 'id_linea_pedido' como clave primaria de la tabla
    protected $primaryKey = 'id_linea_pedido';

    // Desactiva el manejo automático de timestamps (created_at y updated_at) por Eloquent
    public $timestamps = true;

    // Especifica los campos que se pueden asignar masivamente
    protected $fillable = [
        'fk_id_pedido',                 // Llave foránea que referencia al pedido
        'fk_id_producto',               // Llave foránea que referencia al producto
        'cantidad',                     // Cantidad de productos en la línea de pedido
        'precioUnitario',               // Precio unitario del producto
        'estado'                        // Estado de la línea de pedido
    ];

    // Relaciones con otros modelos
    public function pedido()
    {
        return $this->belongsTo(Pedido::class, 'fk_id_pedido');
    }

    public function producto()
    {
        return $this->belongsTo(Producto::class, 'fk_id_producto');
    }
}
