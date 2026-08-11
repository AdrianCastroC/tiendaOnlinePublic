<?php

namespace App\Livewire\Components;

use Livewire\Component;
use App\Models\Promocion;

class Carousel extends Component
{
    public $promociones;
    public $currentIndex = 0;
    public $totalPromociones;

    protected $listeners = ['next' => 'next', 'prev' => 'prev', 'goTo' => 'goTo'];

    public function mount()
    {
        // Obtener las promociones activas sin repetir los nombres
        $this->promociones = Promocion::where('activa', true)
                                      ->select('nombre', 'url_banner')  // Seleccionamos solo nombre y url_banner
                                      ->distinct('nombre')  // Solo un registro por nombre
                                      ->get();  // Obtenemos el resultado final

        $this->totalPromociones = count($this->promociones);
    }

    // Método para ir al siguiente banner
    public function next()
    {
        if ($this->totalPromociones > 3) {
            if ($this->currentIndex >= $this->totalPromociones - 3) {
                $this->currentIndex = 0;  // Volver al principio cuando llegamos al final
            } else {
                $this->currentIndex++;
            }
        }
    }

    // Método para ir al banner anterior
    public function prev()
    {
        if ($this->totalPromociones > 3) {
            if ($this->currentIndex === 0) {
                $this->currentIndex = $this->totalPromociones - 3;  // Regresar al último conjunto cuando estamos en el primero
            } else {
                $this->currentIndex--;
            }
        }
    }

    // Método para ir a un banner específico
    public function goTo($index)
    {
        if ($this->totalPromociones > 3) {
            $this->currentIndex = $index;
        }
    }

    // Método para mover el carrusel automáticamente
    public function autoMove()
    {
        if ($this->totalPromociones > 3) {
            $this->next();  // Llamamos al método next para cambiar de imagen
        }
    }

    public function render()
    {
        return view('livewire.components.carousel');
    }
}
