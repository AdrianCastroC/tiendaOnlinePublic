<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class CaracteristicasDashboard extends Component
{
    public $categorias;
    public $subcategorias;

    /**
     * Crea una nueva instancia del componente.
     *
     * @param  mixed  $categorias
     * @param  mixed  $subcategorias
     * @return void
     */
    public function __construct($categorias, $subcategorias)
    {
        $this->categorias = $categorias;
        $this->subcategorias = $subcategorias;
    }

    /**
     * Obtén la vista del componente.
     *
     * @return \Illuminate\View\View
     */
    public function render()
    {
        return view('components.caracteristicas-dashboard');
    }
}