@extends('dashboard')

@section('title', 'Producto - Computer Warehouse')

@section('contenido-dinamico')
    <div id="producto">
        <div class="flex flex-row space-x-10">
            <div class="flex-1 bg-slate-50 p-10 space-y-4 rounded-md shadow-md">
                <!-- Botón para regresar a la vista de productos -->
                
                <div class="flex px-8">
                    <div class="flex-1">
                        <div class="mb-4 flex">
                            <a href="{{ route('dashboard.productos') }}" class="text-blue-500 hover:text-slate-50 hover:bg-blue-500 p-2 rounded flex justify-center items-center space-x-2 px-4">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                                    <path fill-rule="evenodd" d="M7.5 3.75A1.5 1.5 0 0 0 6 5.25v13.5a1.5 1.5 0 0 0 1.5 1.5h6a1.5 1.5 0 0 0 1.5-1.5V15a.75.75 0 0 1 1.5 0v3.75a3 3 0 0 1-3 3h-6a3 3 0 0 1-3-3V5.25a3 3 0 0 1 3-3h6a3 3 0 0 1 3 3V9A.75.75 0 0 1 15 9V5.25a1.5 1.5 0 0 0-1.5-1.5h-6Zm5.03 4.72a.75.75 0 0 1 0 1.06l-1.72 1.72h10.94a.75.75 0 0 1 0 1.5H10.81l1.72 1.72a.75.75 0 1 1-1.06 1.06l-3-3a.75.75 0 0 1 0-1.06l3-3a.75.75 0 0 1 1.06 0Z" clip-rule="evenodd" />
                                </svg>
                                <span>
                                    Volver
                                </span>
                            </a>
                        </div>
                    </div>
                    <div class="flex flex-1 justify-center text-center px-4 py-8 ml-4 space-x-60">
                        <span class="text-2xl font-bold text-slate-500">{{ $producto->nombre }}</span>
                        <a href="{{ route('producto.edit', $producto->id_producto) }}" class="text-slate-500 hover:text-slate-50 hover:bg-slate-500 p-2 rounded flex justify-center items-center space-x-2 px-4">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                                <path d="M21.731 2.269a2.625 2.625 0 0 0-3.712 0l-1.157 1.157 3.712 3.712 1.157-1.157a2.625 2.625 0 0 0 0-3.712ZM19.513 8.199l-3.712-3.712-8.4 8.4a5.25 5.25 0 0 0-1.32 2.214l-.8 2.685a.75.75 0 0 0 .933.933l2.685-.8a5.25 5.25 0 0 0 2.214-1.32l8.4-8.4Z" />
                                <path d="M5.25 5.25a3 3 0 0 0-3 3v10.5a3 3 0 0 0 3 3h10.5a3 3 0 0 0 3-3V13.5a.75.75 0 0 0-1.5 0v5.25a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5V8.25a1.5 1.5 0 0 1 1.5-1.5h5.25a.75.75 0 0 0 0-1.5H5.25Z" />
                            </svg>
                            <span>
                                Editar
                            </span>
                        </a>
                    </div>
                </div>
                <div class="flex px-8 pb-8">
                    <div class="flex flex-1 mr-4">
                        <div class="flex flex-col w-auto mr-4 ">
                            <img src="{{ asset($producto->img1 ?? 'images/sin_imagen.webp') }}" alt="{{ $producto->nombre }}" class="h-24 object-contain p-1 bg-white rounded-md shadow-sm" data-src="{{ asset($producto->img1 ?? 'images/sin_imagen.webp') }}" onclick="cambiarImagenGrande(this)">
                            <img src="{{ asset($producto->img2 ?? 'images/sin_imagen.webp') }}" alt="{{ $producto->nombre }}" class="my-auto h-24 object-contain p-1 bg-white rounded-md shadow-sm" data-src="{{ asset($producto->img2 ?? 'images/sin_imagen.webp') }}" onclick="cambiarImagenGrande(this)">
                            <img src="{{ asset($producto->img3 ?? 'images/sin_imagen.webp') }}" alt="{{ $producto->nombre }}" class="h-24 object-contain p-1 bg-white rounded-md shadow-sm" data-src="{{ asset($producto->img3 ?? 'images/sin_imagen.webp') }}" onclick="cambiarImagenGrande(this)">
                            <img src="{{ asset($producto->img4 ?? 'images/sin_imagen.webp') }}" alt="{{ $producto->nombre }}" class="my-auto h-24 object-contain p-1 bg-white rounded-md shadow-sm" data-src="{{ asset($producto->img4 ?? 'images/sin_imagen.webp') }}" onclick="cambiarImagenGrande(this)">
                            <img src="{{ asset($producto->img5 ?? 'images/sin_imagen.webp') }}" alt="{{ $producto->nombre }}" class="h-24 object-contain p-1 bg-white rounded-md shadow-sm" data-src="{{ asset($producto->img5 ?? 'images/sin_imagen.webp') }}" onclick="cambiarImagenGrande(this)">
                        </div>
                        <div class="flex-1 w-full my-auto ml-4 bg-white p-4 rounded-lg shadow-sm hidden lg:block">
                            <img id="imagenGrande" src="{{ asset($producto->img1 ?? 'images/sin_imagen.webp') }}" alt="{{ $producto->nombre }}" class="object-contain">
                        </div>
                    </div>
                    <div class="flex-1 ml-4">
                        <div class="flex flex-col space-y-4 mx-10">
                            @if($producto->stock>0)
                                <button class="flex ml-auto bg-teal-400 border-4 border-teal-400 py-2 px-4 rounded-md shadow-md" disabled>
                                    <div class="flex">
                                        <span class=" text-3xl font-bold text-slate-50">{{ $producto->precio }} €</span>
                                    </div>
                                </button>
                            @else
                                <button class="flex ml-auto  border-4 border-slate-400 py-2 px-4 rounded-md shadow-md bg-slate-400" disabled>
                                    <div class="flex text-3xl font-bold text text-slate-50">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-8 mr-2 scale-125 md:scale-100">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                                        </svg>
                                        <span>Añadir</span>
                                    </div>
                                    <div class="w-4"></div>
                                    <div class="flex">
                                        <span class=" text-3xl font-bold text-slate-50">{{ $producto->precio }} €</span>
                                    </div>
                                </button>
                            @endif
                            
                            <div class="flex">
                                <span class=" text-xl font-bold text-slate-500">Categoria: {{ $producto->categoria->nombre ?? 'Sin Categoría' }}</span>
                                    @if($producto->stock>0)
                                        <div class="flex space-x-2 text-green-500 items-center ml-auto">
                                            <div class="bg-green-500 w-3 h-3 rounded-lg" ></div>
                                            <span class="text-xl font-bold "> Hay stock</span>
                                        </div>
                                    @else
                                        <div class="flex space-x-2 text-amber-500 items-center ml-auto">
                                            <div class="bg-amber-500 w-3 h-3 rounded-lg" ></div>
                                            <span class="text-xl font-bold "> No hay stock</span>
                                        </div>
                                    @endif
                            </div>
                            <div class="">
                                <span class=" text-xl font-bold text-slate-500 underline">Características</span>
                                <ul class="text-slate-500">
                                    @foreach($producto->caracteristicas as $productoCaracteristica)
                                        @if($productoCaracteristica->valor !== null)
                                            @if($productoCaracteristica->caracteristica)
                                                <li>
                                                    <span class="font-bold text-lg">{{ $productoCaracteristica->caracteristica->nombre }}: </span>
                                                    <span class="font-semibold">{{ $productoCaracteristica->valor }}</span>
                                                </li>
                                            @else
                                                <li>Característica no disponible</li>
                                            @endif
                                        @endif
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function cambiarImagenGrande(imagenMiniatura) {
            // Obtiene el elemento de la imagen grande
            var imagenGrande = document.getElementById('imagenGrande');
            // Cambia la fuente de la imagen grande por la de la miniatura clickeada
            imagenGrande.src = imagenMiniatura.getAttribute('data-src');
        }
    </script>
@endpush