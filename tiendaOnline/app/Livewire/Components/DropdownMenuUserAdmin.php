<?php

namespace App\Livewire\Components;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class DropdownMenuUserAdmin extends Component
{
    public $isOpen = false;
    public $isAdmin = false;

    public function mount()
    {
        // Verifica si el usuario es admin
        $this->isAdmin = Auth::check() && Auth::user()->rol === 1; // 1 es el rol de admin, ajusta según tu base de datos
    }

    // Alternar la visibilidad del menú
    public function toggleMenu()
    {
        $this->isOpen = !$this->isOpen;
    }

    public function render()
    {
        return view('livewire.components.dropdown-menu-user-admin');
    }
}
