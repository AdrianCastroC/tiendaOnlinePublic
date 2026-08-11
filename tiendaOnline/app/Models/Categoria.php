<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Definición del modelo 'Categoria'
class Categoria extends Model
{
    // Especifica el nombre de la tabla en la base de datos
    protected $table = 'categorias';
    
    // Define el campo 'id_categoria' como clave primaria de la tabla
    protected $primaryKey = 'id_categoria';

    // Desactiva el manejo automático de timestamps (created_at y updated_at) por Eloquent
    public $timestamps = true;

    // Especifica los campos que se pueden asignar masivamente
    // Esto es importante para evitar vulnerabilidades de asignación masiva
    protected $fillable = [
        'nombre',                        // Nombre de la categoría
        'fk_id_categoria_padre',         // Referencia a la categoría padre (para crear jerarquía)
        'descripcion',                   // Descripción de la categoría
    ];

    // Define una relación de pertenencia con la misma clase 'Categoria'
    // Esta función establece la relación entre una categoría y su categoría padre (si existe)
    public function categoriaPadre()
    {
        return $this->belongsTo(Categoria::class, 'fk_id_categoria_padre');
    }

    // Define una relación de uno a muchos con la misma clase 'Categoria'
    // Esta función permite obtener todas las subcategorías asociadas a la categoría actual
    public function subcategorias()
    {
        return $this->hasMany(Categoria::class, 'fk_id_categoria_padre');
    }

}

