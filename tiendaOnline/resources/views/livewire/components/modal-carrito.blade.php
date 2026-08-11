<div>
    <!-- Botón para abrir el modal -->
    <button wire:click="openModalCarrito" class="flex items-center space-x-0 lg:space-x-1 bg-slate-300 text-slate-500 hover:text-teal-400 rounded-lg lg:text-xl xl:text-2xl relative">
        @if($totalItems > 0)
            <span class="absolute -top-2 -left-1 md:-top-2 md:-left-2 lg:-top-2 lg:-left-0 xl:-top-1 xl:-left-1 z-10 bg-teal-500 text-white rounded-full w-5 h-5 text-center text-sm">
                {{ $totalItems }}
            </span>
        @endif
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 mr-2 scale-125 md:scale-100">
            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
        </svg>
        <span class="hidden md:block">
            Mi cesta
        </span>
    </button>

    <!-- Modal -->
    <div wire:model="isOpen" class="fixed inset-0 flex items-center justify-end z-50 bg-black bg-opacity-50" style="display: {{ $isOpen ? 'flex' : 'none' }};">
        
        <!-- Modal Container (a la derecha y ocupa toda la altura) -->
        <div class="bg-white w-96 lg:w-1/4 h-full p-6 overflow-y-auto">
            <!-- Encabezado -->
            <div class="flex justify-between items-center mb-10">
                <span class="text-2xl text-slate-600 font-bold">Carrito de Compras</span>
                <button wire:click="closeModalCarrito" class="text-gray-500">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Verificación si hay artículos en el carrito -->
            @if(count($lineasCarrito) > 0)
                <ul class="space-y-4">
                    @foreach($lineasCarrito as $linea)
                        <li class="flex mb-4 space-x-4 w-full">
                            <div class="h-40 w-40 flex-shrink-0 flex items-center justify-center">
                                @if($linea->producto->img1 == null)
                                    <img src="{{ asset('images/sin_imagen.webp') }}" alt="{{ $linea->producto->nombre }}" class="w-full h-full object-contain">
                                @else
                                    <img src="{{ $linea->producto->img1 }}" alt="{{ $linea->producto->nombre }}" class="w-full h-full object-contain">
                                @endif
                            </div>
                            <div class="flex justify-between">
                                <div class="flex flex-col justify-start flex-grow mr-4">
                                    <span class="text-slate-600 text-lg font-bold">{{ $linea->producto->nombre }}</span>
                                    <div class="flex">
                                        <span class="text-slate-500">Cantidad: </span>
                                        <div class="mx-4">
                                            <form action="{{ route('carrito.remove', $linea->id_linea_carrito) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="origen" value="cesta">
                                                <button class="flex space-x-1 justify-center min-w-3 font-bold text-red-500 hover:text-slate-50 hover:bg-red-500 p-1 rounded-l-lg">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-3">
                                                        <path fill-rule="evenodd" d="M4.25 12a.75.75 0 0 1 .75-.75h14a.75.75 0 0 1 0 1.5H5a.75.75 0 0 1-.75-.75Z" clip-rule="evenodd" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                        <div class="text-slate-500">
                                            <span>{{ $linea->cantidad }}</span>
                                        </div>
                                        <div class="ml-4">
                                            <form action="{{ route('carrito.agregar') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="producto_id" value="{{ $linea->producto->id_producto }}">
                                                <button class="flex space-x-1 justify-center min-w-3 font-bold text-teal-500 hover:text-slate-50 hover:bg-teal-500 p-1 rounded-r-lg">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-3">
                                                        <path fill-rule="evenodd" d="M12 3.75a.75.75 0 0 1 .75.75v6.75h6.75a.75.75 0 0 1 0 1.5h-6.75v6.75a.75.75 0 0 1-1.5 0v-6.75H4.5a.75.75 0 0 1 0-1.5h6.75V4.5a.75.75 0 0 1 .75-.75Z" clip-rule="evenodd" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="text-teal-600 font-bold">{{ $linea->producto->precio *  $linea->cantidad}} €</span>
                                    </div>
                                </div>
                                <div class="ml-auto">
                                    <form action="{{ route('carrito.delete', $linea->id_linea_carrito) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="origen" value="cesta">
                                        <button type="submit" class="text-slate-500 hover:text-red-500">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>

                <div class="font-bold mt-10">
                    <div class="text-xl">
                        <span class="text-slate-700">Total</span>
                        <span class="text-slate-400"> (IVA incluido)</span>
                    </div>
                    <div class="text-3xl text-red-500 text-end">
                        <span>{{ number_format($total, 2) }} €</span>
                    </div>
                </div>

                <div class="flex justify-between mt-4">
                    <a href="/cesta" class="flex space-x-4 justify-center w-52 bg-slate-500 font-bold text-white p-2 rounded">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                            <path fill-rule="evenodd" d="M7.5 6v.75H5.513c-.96 0-1.764.724-1.865 1.679l-1.263 12A1.875 1.875 0 0 0 4.25 22.5h15.5a1.875 1.875 0 0 0 1.865-2.071l-1.263-12a1.875 1.875 0 0 0-1.865-1.679H16.5V6a4.5 4.5 0 1 0-9 0ZM12 3a3 3 0 0 0-3 3v.75h6V6a3 3 0 0 0-3-3Zm-3 8.25a3 3 0 1 0 6 0v-.75a.75.75 0 0 1 1.5 0v.75a4.5 4.5 0 1 1-9 0v-.75a.75.75 0 0 1 1.5 0v.75Z" clip-rule="evenodd" />
                        </svg>
                        <span>Ir a la cesta</span>
                    </a>    
                    <a href="/envio" class="flex space-x-4 justify-center w-52 bg-teal-500 font-bold text-white p-2 rounded">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                            <path d="M4.5 3.75a3 3 0 0 0-3 3v.75h21v-.75a3 3 0 0 0-3-3h-15Z" />
                            <path fill-rule="evenodd" d="M22.5 9.75h-21v7.5a3 3 0 0 0 3 3h15a3 3 0 0 0 3-3v-7.5Zm-18 3.75a.75.75 0 0 1 .75-.75h6a.75.75 0 0 1 0 1.5h-6a.75.75 0 0 1-.75-.75Zm.75 2.25a.75.75 0 0 0 0 1.5h3a.75.75 0 0 0 0-1.5h-3Z" clip-rule="evenodd" />
                        </svg>
                        <span>Proceder al pago</span>    
                    </a>
                </div>
            @else
                <div class="text-center py-8 text-gray-500">
                    <p>No hay artículos en el carrito.</p>
                </div>

                <div class="flex justify-between mt-4">
                    <button class="flex space-x-1 justify-center w-52 bg-slate-500 text-white p-2 rounded">
                        <span>Ir a la cesta</span>
                    </button>    
                    <button class="flex space-x-1 justify-center w-52 bg-teal-500 text-white p-2 rounded opacity-50 cursor-not-allowed" disabled>
                        <span>Proceder al pago</span>    
                    </button>
                </div>
            @endif
        </div>
    </div>
</div>
