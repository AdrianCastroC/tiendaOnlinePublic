<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Definición del modelo 'Producto'
class Producto extends Model
{
    // Especifica el nombre de la tabla en la base de datos
    protected $table = 'productos';

    // Define el campo 'id_producto' como clave primaria de la tabla
    protected $primaryKey = 'id_producto';

    // Activa el manejo automático de timestamps (created_at y updated_at) por Eloquent
    public $timestamps = true;

    // Especifica los campos que se pueden asignar masivamente
    // Esto es importante para evitar vulnerabilidades de asignación masiva
    protected $fillable = [
        'fk_id_categoria',              // Referencia a la categoría del producto
        'nombre',                       // Nombre del producto
        'precio',                       // Precio del producto
        'stock',                        // Cantidad disponible en stock
        'fk_id_promocion',              // Referencia a la promoción del producto
        'img1',                         // Imagen principal del producto
        'img2',                         // Imagen adicional del producto
        'img3',                         // Imagen adicional del producto
        'img4',                         // Imagen adicional del producto
        'img5',                         // Imagen adicional del producto
    ];

    // Define la relación de pertenencia con la categoría
    // Esta función establece la relación entre el producto y su categoría asociada
    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'fk_id_categoria');
    }

    // En el modelo Producto
    public function productoCaracteristicas()
    {
        return $this->hasMany(ProductoCaracteristica::class, 'fk_id_producto');
    }

    public function caracteristicas()
    {
        return $this->hasMany(ProductoCaracteristica::class, 'fk_id_producto');
    }

    public function valoraciones()
    {
        return $this->hasMany(Valoracion::class, 'fk_id_producto');
    }

    public function promocion()
    {
        return $this->belongsTo(Promocion::class, 'fk_id_promocion');
    }
    
    // Método para calcular la valoración promedio
    public function getValoracionPromedioAttribute()
    {
        return $this->valoraciones()->avg('valoracion');
    }


}
