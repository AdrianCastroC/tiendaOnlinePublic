<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Definición del modelo 'ProductoCaracteristica'
class ProductoCaracteristica extends Model
{
    // Especifica el nombre de la tabla en la base de datos
    protected $table = 'r_productos_caracteristicas';
    
    // Desactiva el manejo automático de timestamps (created_at y updated_at) por Eloquent
    public $timestamps = true;

    // Especifica los campos que se pueden asignar masivamente
    protected $fillable = [
        'fk_id_producto',            // Llave foránea que referencia al producto
        'fk_id_caracteristica',      // Llave foránea que referencia a la característica
        'valor'                      // Valor de la característica específica para el producto
    ];

    // Relación con el modelo 'Producto'
    public function producto()
    {
        return $this->belongsTo(Producto::class, 'fk_id_producto');
    }

    // Relación con el modelo 'Caracteristica'
    public function caracteristica()
    {
        return $this->belongsTo(Caracteristica::class, 'fk_id_caracteristica');
    }
}


