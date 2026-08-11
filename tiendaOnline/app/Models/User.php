<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne; // Asegúrate de que esta línea esté aquí

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'rol',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    
    /**
     * Define the relationship with the Persona model.
     *
     * @return HasOne
     */
    public function persona(): HasOne
    {
        return $this->hasOne(Persona::class, 'fk_user_id');
    }

    // La relación con Carrito (un usuario tiene un carrito)
    public function carrito(): HasOne
    {
        return $this->hasOne(Carrito::class, 'fk_user_id');
    }

    // La relación con Pedido (un usuario puede tener muchos pedidos)
    public function pedidos()
    {
        return $this->hasMany(Pedido::class, 'fk_user_id');
    }

    public function isAdmin()
    {
        return $this->rol === 1; // 1 representa que es un admin
    }

    public function valoraciones()
    {
        return $this->hasMany(Valoracion::class, 'usuario_id');
    }
}
