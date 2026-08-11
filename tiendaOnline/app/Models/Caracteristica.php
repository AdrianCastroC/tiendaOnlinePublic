<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Definición del modelo 'Caracteristica'
class Caracteristica extends Model
{
    // Especifica el nombre de la tabla en la base de datos
    protected $table = 'caracteristicas';

    // Define el campo 'id_caracteristica' como clave primaria de la tabla
    protected $primaryKey = 'id_caracteristica';

    // Desactiva el manejo automático de timestamps (created_at y updated_at) por Eloquent
    public $timestamps = true;

    // Especifica los campos que se pueden asignar masivamente
    protected $fillable = [
        'fk_id_categoria',           // Llave foránea de la categoría
        'nombre',                    // Nombre de la característica
        'descripcion',               // Descripción de la característica
    ];

    // Relación con el modelo Categoria
    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'fk_id_categoria');
    }
}
