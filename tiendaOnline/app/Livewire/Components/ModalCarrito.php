<?php

namespace App\Livewire\Components;

use Livewire\Component;
use App\Models\Producto;

class ModalCarrito extends Component
{
    public $isOpen = false;
    public $lineasCarrito = [];

    public function openModalCarrito()
    {
        $this->isOpen = true;
        // Verificar si el usuario está autenticado y tiene un carrito
        if (auth()->check() && auth()->user()->carrito) {
            $this->lineasCarrito = auth()->user()->carrito->lineasCarrito()->with('producto')->get();
        }
    }

    public function closeModalCarrito()
    {
        $this->isOpen = false;
    }

    // Método para calcular el número total de artículos
    public function getTotalItems()
    {
        // Verificar si el usuario está autenticado y tiene un carrito
        if (auth()->check() && auth()->user()->carrito) {
            // Obtener las líneas del carrito del usuario autenticado
            $this->lineasCarrito = auth()->user()->carrito->lineasCarrito()->with('producto')->get();

            // Contar la cantidad total de productos
            $totalItems = 0;
            foreach ($this->lineasCarrito as $linea) {
                $totalItems += $linea->cantidad;
            }
            return $totalItems;
        }
        return 0;
    }

    // Método para calcular el total
    public function getTotal()
    {
        $total = 0;
        foreach ($this->lineasCarrito as $linea) {
            $total += $linea->cantidad * $linea->producto->precio;
        }
        return $total;
    }

    public function render()
    {
        return view('livewire.components.modal-carrito', [
            'lineasCarrito' => $this->lineasCarrito,
            'totalItems' => $this->getTotalItems(),
            'total' => $this->getTotal(),
        ]);
    }
}
