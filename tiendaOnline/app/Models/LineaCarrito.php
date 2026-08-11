<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

// Definición del modelo 'LineaCarrito'
class LineaCarrito extends Model
{
    // Especifica el nombre de la tabla en la base de datos
    protected $table = 'lineas_carritos';

    // Define el campo 'id_linea_carrito' como clave primaria de la tabla
    protected $primaryKey = 'id_linea_carrito';

    // Desactiva el manejo automático de timestamps (created_at y updated_at) por Eloquent
    public $timestamps = true;

    // Especifica los campos que se pueden asignar masivamente
    protected $fillable = [
        'fk_id_carrito',       // Llave foránea que referencia al carrito
        'fk_id_producto',      // Llave foránea que referencia al producto
        'cantidad',            // Cantidad del producto en la línea del carrito
    ];

    // Relación de pertenencia con el modelo Carrito
    public function carrito()
    {
        return $this->belongsTo(Carrito::class, 'fk_id_carrito');
    }

    // Relación de pertenencia con el modelo Producto
    public function producto()
    {
        return $this->belongsTo(Producto::class, 'fk_id_producto');
    }
}
