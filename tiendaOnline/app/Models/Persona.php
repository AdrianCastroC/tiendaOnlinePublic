<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Persona extends Model
{
    use HasFactory;

    // Define el nombre de la tabla de la base de datos
    protected $table = 'personas';

    // Define el campo 'id_persona' como clave primaria de la tabla
    protected $primaryKey = 'id_persona';

    // Desactiva el manejo automático de timestamps (created_at y updated_at) por Eloquent
    public $timestamps = true;

    // Definir los campos que se pueden asignar masivamente
    protected $fillable = [
        'fk_user_id',                   // Clave foránea a la tabla users
        'nombre',                       // Nombre del usuario
        'primer_apellido',              // Primer apellido
        'segundo_apellido',             // Segundo apellido
        'dni',                          // DNI del usuario
        'telefono',                     // Teléfono del usuario
        'calle_envio',                  // Dirección de envío
        'numero_envio',                 // Número de envío
        'piso_envio',                   // Piso de envío
        'ciudad_envio',                 // Ciudad de envío
        'codigo_postal_envio',          // Código postal de envío
        'estado_envio',                 // Estado de envío
        'pais_envio',                   // País de envío
        'calle_facturacion',            // Dirección de facturación
        'numero_facturacion',           // Número de facturación
        'piso_facturacion',             // Piso de facturación
        'ciudad_facturacion',           // Ciudad de facturación
        'codigo_postal_facturacion',    // Código postal de facturación
        'estado_facturacion',           // Estado de facturación
        'pais_facturacion',             // País de facturación
    ];

    // Definir la relación con el modelo User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Puedes añadir aquí otros métodos o validaciones según sea necesario
}
