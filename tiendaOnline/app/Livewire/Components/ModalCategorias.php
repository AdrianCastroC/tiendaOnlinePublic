<?php

namespace App\Livewire\Components;

use Livewire\Component;
use App\Models\Categoria;

class ModalCategorias extends Component
{
    public $isOpen = false;
    public $categorias = []; // Aquí tendrás las categorías que deseas mostrar

    // Método para abrir el modal
    public function openModalCategorias()
    {
        $this->isOpen = true;
        $this->categorias = Categoria::with('subcategorias')->get();
    }

    // Método para cerrar el modal
    public function closeModalCategorias()
    {
        $this->isOpen = false;
    }

    public function render()
    {
        return view('livewire.components.modal-categorias');
    }
}
