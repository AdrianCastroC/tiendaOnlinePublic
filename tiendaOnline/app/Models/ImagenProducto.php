<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

// Definición del modelo 'ImagenProducto'
class ImagenProducto extends Model
{
    // Especifica el nombre de la tabla en la base de datos
    protected $table = 'imagenes_productos';

    // Define el campo 'id_imagen' como clave primaria de la tabla
    protected $primaryKey = 'id_imagen';

    // Desactiva el manejo automático de timestamps (created_at y updated_at) por Eloquent
    public $timestamps = false;

    // Especifica los campos que se pueden asignar masivamente
    // Esto es importante para evitar vulnerabilidades de asignación masiva
    protected $fillable = [
        'fk_id_producto',                  // Llave foránea que referencia al producto
        'guid',                            // GUID de la imagen (debe ser único)
        'es_portada',                      // Indica si la imagen es la de portada
        'fecha_creacion'                  // Fecha de creación de la imagen
    ];

    // Define una relación de pertenencia con el modelo 'Producto'
    // Esta función establece la relación entre la imagen y el producto al que pertenece
    public function producto()
    {
        return $this->belongsTo(Producto::class, 'fk_id_producto');
    }
}
