@extends('index')

@section('title', 'Producto - Computer Warehouse')

@section('contenido')

    {{-- VISTA DESKTOP --}}
    
    <div class="hidden sm:block">
        <x-breadcrumb :categoria="$producto->categoria" :producto="$producto" />
        <div class="flex pt-8 px-8">
            <div class="flex-1"></div>
            <div class="flex-1 justify-center text-center px-4 py-8 ml-4">
                <span class="text-2xl font-bold text-slate-500">{{ $producto->nombre }}</span>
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
                <div class="flex-1 w-full my-auto ml-4 bg-white p-4 rounded-lg shadow-sm hidden sm:block">
                    <img id="imagenGrande" src="{{ asset($producto->img1 ?? 'images/sin_imagen.webp') }}" alt="{{ $producto->nombre }}" class="object-contain">
                </div>
            </div>
            <div class="flex-1 ml-4">
                <div class="flex flex-col space-y-4 mx-10">
                    @if($producto->stock>0)
                        <button class="flex ml-auto bg-teal-400 border-4 border-teal-400 py-2 px-4 rounded-md shadow-md hover:border-teal-400 hover:bg-slate-400 hover:text-slate-50">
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
        <div class="flex mx-4 bg-slate-50 rounded-lg">
            <div class="flex-1 p-4">
                <div class="text-center">
                    <span class="text-2xl font-bold text-slate-500">Comentarios</span>
                </div>
                <div class="flex flex-col space-y-4">
                    @if($producto->valoraciones->count() > 0)
                        @foreach($valoraciones as $valoracion)
                        <div class="flex">
                            <div class="flex flex-col p-4">
                                <div>
                                    <span class="text-xl font-bold text-slate-500">{{$valoracion->usuario->name}}</span>
                                </div>
                                <div class="flex items-center space-x-1">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 star-svg cursor-pointer {{ $valoracion && $valoracion->valoracion >= $i ? 'fill-teal-500' : 'fill-gray-300' }}" viewBox="0 0 20 20">
                                            <path d="M10 15l-5.16 2.72 1.24-5.91L1 6.76l5.91-.48L10 1l2.09 4.28 5.91.48-4.08 4.05 1.24 5.91L10 15z"/>
                                        </svg>
                                    @endfor
                                </div>
                            </div>
                            <div class="flex bg-slate-200 w-full rounded-lg shadow-inherit p-4">
                                <span class="text-slate-500 ">{{ $valoracion->opinion }}</span>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <p class="text-slate-500">No hay comentarios</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- VISTA MÓVIL --}}
    <div class="block sm:hidden px-4 pt-4 pb-4">

        <x-breadcrumb :categoria="$producto->categoria" :producto="$producto" />

        {{-- IMAGEN PRINCIPAL (SWIPE) --}}
        <div class="bg-white rounded-lg shadow p-4">
            <img
                id="imagenGrandeMobile"
                src="{{ asset($producto->img1 ?? 'images/sin_imagen.webp') }}"
                alt="{{ $producto->nombre }}"
                class="w-full h-72 object-contain select-none"
            >
            <div id="dotsMobile" class="flex justify-center gap-2 mt-3"></div>

        </div>

        {{-- NOMBRE --}}
        <h1 class="text-xl font-bold text-slate-600 text-center mt-4">
            {{ $producto->nombre }}
        </h1>

        {{-- PRECIO --}}
        <div class="text-center mt-3">
            <span class="text-3xl font-bold text-teal-500">
                {{ $producto->precio }} €
            </span>
        </div>

        {{-- STOCK --}}
        <div class="flex justify-center mt-2">
            @if($producto->stock > 0)
                <span class="flex items-center gap-2 text-green-600 font-bold">
                    <span class="w-3 h-3 bg-green-500 rounded-full"></span>
                    Hay stock
                </span>
            @else
                <span class="flex items-center gap-2 text-amber-500 font-bold">
                    <span class="w-3 h-3 bg-amber-500 rounded-full"></span>
                    No hay stock
                </span>
            @endif
        </div>

        {{-- CARACTERÍSTICAS --}}
        <div class="mt-6">
            <button
                onclick="toggleCaracteristicas()"
                class="w-full flex justify-between items-center text-lg font-bold text-slate-500 underline"
            >
                <span>Características</span>
                <svg id="iconCaracteristicas"
                    xmlns="http://www.w3.org/2000/svg"
                    class="w-5 h-5 transition-transform"
                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <ul id="listaCaracteristicas"
                class="mt-3 space-y-1 text-slate-500 text-sm hidden">
                @foreach($producto->caracteristicas as $pc)
                    @if($pc->valor && $pc->caracteristica)
                        <li>
                            <span class="font-semibold">{{ $pc->caracteristica->nombre }}:</span>
                            {{ $pc->valor }}
                        </li>
                    @endif
                @endforeach
            </ul>
        </div>
    </div>

    {{-- BOTÓN FIJO MÓVIL --}}
    <div class="fixed bottom-0 left-0 w-full sm:hidden bg-white border-t shadow-lg p-4">
        @if($producto->stock > 0)
            <button class="w-full bg-teal-400 text-white text-lg font-bold py-3 rounded-lg">
                Añadir · {{ $producto->precio }} €
            </button>
        @else
            <button class="w-full bg-slate-400 text-white text-lg font-bold py-3 rounded-lg" disabled>
                Sin stock
            </button>
        @endif
    </div>
@endsection

@php
    $imagenesProducto = array_values(array_filter([
        $producto->img1,
        $producto->img2,
        $producto->img3,
        $producto->img4,
        $producto->img5,
    ]));
@endphp

@push('scripts')
<script>
    let startX = 0;
    let currentIndexMobile = 0;
    let imagesMobile = [];
    let imagenMobile = null;
    let dotsMobile = [];

    //MOBILE
    function inicializarGaleriaMobile() {
        imagesMobile = @json($imagenesProducto)
            .map(img => "{{ asset('') }}" + img);

        imagenMobile = document.getElementById('imagenGrandeMobile');

        if (!imagenMobile || imagesMobile.length === 0) return;

        imagenMobile.addEventListener('touchstart', iniciarSwipe);
        imagenMobile.addEventListener('touchend', finalizarSwipe);

        crearDots();
        actualizarImagen();
    }

    function iniciarSwipe(e) {
        startX = e.touches[0].clientX;
    }

    function finalizarSwipe(e) {
        const endX = e.changedTouches[0].clientX;
        const diff = startX - endX;

        if (Math.abs(diff) < 50) return;

        if (diff > 0 && currentIndexMobile < imagesMobile.length - 1) {
            currentIndexMobile++;
        } else if (diff < 0 && currentIndexMobile > 0) {
            currentIndexMobile--;
        }

        actualizarImagen();
    }

    function crearDots() {
        const dotsContainer = document.getElementById('dotsMobile');
        if (!dotsContainer) return;

        dotsContainer.innerHTML = '';
        dotsMobile = [];

        imagesMobile.forEach((_, index) => {
            const dot = document.createElement('span');
            dot.className = 'w-2.5 h-2.5 rounded-full bg-slate-300 transition';
            dot.addEventListener('click', () => {
                currentIndexMobile = index;
                actualizarImagen();
            });
            dotsContainer.appendChild(dot);
            dotsMobile.push(dot);
        });
    }

    function actualizarDots() {
        dotsMobile.forEach((dot, index) => {
            dot.classList.toggle('bg-teal-500', index === currentIndexMobile);
            dot.classList.toggle('bg-slate-300', index !== currentIndexMobile);
        });
    }

    function actualizarImagen() {
        imagenMobile.src = imagesMobile[currentIndexMobile];
        actualizarDots();
    }

    function toggleCaracteristicas() {
        const lista = document.getElementById('listaCaracteristicas');
        const icon = document.getElementById('iconCaracteristicas');

        lista.classList.toggle('hidden');
        icon.classList.toggle('rotate-180');
    }

    // DESKTOP
    function cambiarImagenGrande(imagenMiniatura) {
        const imagenGrande = document.getElementById('imagenGrande');
        imagenGrande.src = imagenMiniatura.getAttribute('data-src');
    }

    document.addEventListener('DOMContentLoaded', inicializarGaleriaMobile);
</script>

@endpush