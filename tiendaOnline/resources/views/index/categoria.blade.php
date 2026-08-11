@extends('index')

@section('title', $categoria->nombre . ' - Computer Warehouse')

@section('contenido')
    <x-breadcrumb :categoria="$categoria"/>

    <div class="flex justify-center px-4 py-4">
        <span class="text-center text-3xl font-bold uppercase tracking-wide text-slate-600">{{ $categoria->nombre }}</span>
    </div>
    <section id="novedades">
    </section>
    @if($subcategorias->count())
        <section id="subcategorias">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4 p-4">
                @foreach ($subcategorias as $subcategoria)
                    <a href="{{ route('categoria.showIndex', $subcategoria->id_categoria) }}" class="bg-white rounded-lg shadow-lg flex flex-col items-center p-4">
                        <img src="{{ $subcategoria->imagen_banner ?? asset('images/sin_imagen.webp') }}" alt="{{ $subcategoria->nombre }}" class="w-full h-20 object-contain rounded-lg">
                        <h2 class="text-xl text-slate-600 font-semibold mt-4">{{ $subcategoria->nombre }}</h2>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
    <section id="productos">      
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4 p-4">
            @foreach ($productos as $producto)
                <div class="bg-white rounded-lg shadow-lg flex flex-col h-full pt-4 relative">
                    @if($producto->promocion) <!-- Verifica si el producto tiene una promoción -->
                        <div class="absolute top-2 right-2 bg-teal-500 text-white px-2 py-1 rounded-lg text-sm font-semibold">
                            <span>{{ $producto->promocion->nombre }}</span>
                            <span>{{ number_format($producto->promocion->valor, 0) }}%</span>
                        </div>
                    @endif
                    <a href="{{ route('producto.showIndex', $producto->id_producto) }}">
                        @if($producto->img1 == null)
                            <img src="{{ asset('images/sin_imagen.webp') }}" alt="{{ $producto->nombre }}" class="w-full h-48 object-contain rounded-lg">
                        @else
                            <img src="{{ asset($producto->img1) }}" alt="{{ $producto->nombre }}" class="w-full h-48 object-contain rounded-lg">
                        @endif
                    </a>
                    <div class="p-4 flex flex-col flex-grow">
                        <div>
                            <h2 class="text-xl text-slate-600 font-semibold overflow-hidden text-ellipsis whitespace-normal max-h-[3.8em] leading-tight">
                                {{ $producto->nombre }}
                            </h2>
                        </div>
                        <div class="mt-auto">
                            <div class="flex space-x-2 justify-end">
                                @if($producto->promocion) <!-- Verifica si el producto tiene una promoción -->
                                    <p class="text-right text-md font-semibold line-through text-slate-500 mt-2">{{ number_format($producto->precio / (1-($producto->promocion->valor / 100)), 2) }} €</p>
                                @endif
                                <p class="text-right text-2xl font-semibold text-red-500">{{ $producto->precio }} €</p>
                            </div>
                            <div class="flex justify-between">
                                @if($producto->total_valoraciones > 0)
                                    <div class="flex">
                                        <p class="text-right text-sm font-semibold text-slate-600 mr-1">{{ round($producto->promedio_valoracion, 1) }}/5</p>
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4 fill-teal-300">
                                            <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.006 5.404.434c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.434 2.082-5.005Z" clip-rule="evenodd" />
                                        </svg>
                                        <p class="text-right text-sm font-normal text-slate-600 ml-2">({{ $producto->total_valoraciones }} opiniones)</p>
                                    </div>
                                @else
                                    <div class="flex">                                        
                                        <p class="text-right text-sm font-normal text-slate-600">(Sin opiniones)</p>
                                    </div>
                                @endif
                                @if($producto->stock>0)
                                    <p class="text-right text-sm font-semibold text-green-500">Disponible</p>
                                @else
                                    <p class="text-right text-sm font-semibold text-slate-500">No disponible</p>
                                @endif
                            </div>
                        </div>
                        @if($producto->stock>0)
                            @if(auth()->check())
                                <form action="{{ route('carrito.agregar') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="producto_id" value="{{ $producto->id_producto }}">
                                    <button type="submit" class="flex font-bold bg-slate-500 text-slate-50 hover:text-teal-400 hover:bg-slate-300 p-2 rounded-lg w-full mt-2 space-x-1 justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 mr-2 scale-125 md:scale-100">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                                        </svg>
                                        <span>Añadir</span>
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('login') }}" class="flex font-bold bg-slate-500 text-slate-50 hover:text-teal-400 hover:bg-slate-300 p-2 rounded-lg w-full mt-2 space-x-1 justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 mr-2 scale-125 md:scale-100">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                                    </svg>
                                    <span>Añadir</span>
                                </a>
                            @endif
                        @else
                            <button class="flex font-bold bg-slate-500 text-slate-50 opacity-50 p-2 rounded-lg w-full mt-2 space-x-1 justify-center" disabled>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 mr-2 scale-125 md:scale-100">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                                </svg>
                                <span>Añadir</span>
                            </button>
                        @endif
                    </div>
                </div>
            @endforeach

        </div>
        <!-- Enlaces de paginación -->
        <div class="mt-4">
            {{ $productos->links() }}
        </div>
    </section>
@endsection