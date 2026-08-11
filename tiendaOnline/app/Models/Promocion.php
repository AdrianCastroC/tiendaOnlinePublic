<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Promocion extends Model
{
    // Nombre de la tabla asociada
    protected $table = 'promociones';

    // Activa el manejo automático de timestamps (created_at y updated_at) por Eloquent
    public $timestamps = true;

    protected $primaryKey = 'id_promocion';

    protected $fillable = [
        'nombre',
        'url_banner',
        'valor',
        'activa',
    ];
}
