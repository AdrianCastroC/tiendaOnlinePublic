<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Breadcrumb extends Component
{
    public $categoria;
    public $producto;

    public function __construct($categoria = null, $producto = null)
    {
        $this->categoria = $categoria;
        $this->producto = $producto;
    }

    public function render(): View|Closure|string
    {
        return view('components.breadcrumb');
    }
}
