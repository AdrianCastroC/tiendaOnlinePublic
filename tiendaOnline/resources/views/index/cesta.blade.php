@extends('index')

@section('title', 'Mi cesta - Computer Warehouse')

@section('contenido')
    <div class="py-8">
        <div class="bg-slate-100 rounded-lg shadow-lg flex flex-col h-full p-4 mx-8">
            <div class="flex justify-center px-4 py-4">
                <span class="text-center text-3xl font-bold uppercase tracking-wide text-slate-600">Mi cesta</span>
            </div>
            @if(count($lineasCarrito) > 0)
                <div class="flex flex-row space-x-4">
                    <div class="flex basis-4/6">
                        <div class="flex-col w-full">
                            @foreach ($lineasCarrito as $linea)
                                <div class="bg-white rounded-lg shadow-lg flex flex-row p-4 mb-4 space-x-8">
                                    <div class="flex justify-center w-60 h-60">
                                        @if($linea->producto->img1 == null)
                                            <img src="{{ asset('images/sin_imagen.webp') }}" alt="{{ $linea->producto->nombre }}" class="w-full h-full object-contain">
                                        @else
                                            <img src="{{ $linea->producto->img1 }}" alt="{{ $linea->producto->nombre }}" class="w-full h-full object-contain">
                                        @endif
                                    </div>
                                    <div class="grow">
                                        <div class="flex flex-col justify-start flex-grow space-y-4 mt-4 mr-4">
                                            <span class="text-slate-600 text-3xl font-bold">{{ $linea->producto->nombre }}</span>
                                            <span class="text-slate-500 text-2xl">Cantidad:</span>
                                            <div class="flex flex-row ml-20 justify-between">
                                                <div class="flex flex-row">
                                                    <div>
                                                        <form action="{{ route('carrito.remove', $linea->id_linea_carrito) }}" method="POST">
                                                            @csrf
                                                            @method('PATCH')
                                                            <input type="hidden" name="origen" value="cesta">
                                                            <button class="flex space-x-1 justify-center min-w-8 font-bold text-red-500 hover:text-slate-50 bg-slate-300 hover:bg-red-500 p-2 rounded-l-lg">
                                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                                                                    <path fill-rule="evenodd" d="M4.25 12a.75.75 0 0 1 .75-.75h14a.75.75 0 0 1 0 1.5H5a.75.75 0 0 1-.75-.75Z" clip-rule="evenodd" />
                                                                </svg>
                                                            </button>
                                                        </form>
                                                    </div>
                                                    <div class="text-slate-500 bg-slate-100 text-2xl text-center align-middle min-w-20">
                                                        <span class="align-middle">{{ $linea->cantidad }}</span>
                                                    </div>
                                                    <div>
                                                        <form action="{{ route('carrito.agregar') }}" method="POST">
                                                            @csrf
                                                            <input type="hidden" name="producto_id" value="{{ $linea->producto->id_producto }}">
                                                            <button class="flex space-x-1 justify-center min-w-8 font-bold text-teal-500 hover:text-slate-50 bg-slate-300 hover:bg-teal-500 p-2 rounded-r-lg">
                                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                                                                    <path fill-rule="evenodd" d="M12 3.75a.75.75 0 0 1 .75.75v6.75h6.75a.75.75 0 0 1 0 1.5h-6.75v6.75a.75.75 0 0 1-1.5 0v-6.75H4.5a.75.75 0 0 1 0-1.5h6.75V4.5a.75.75 0 0 1 .75-.75Z" clip-rule="evenodd" />
                                                                </svg>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                                <div class="flex flex-row">
                                                    <form action="{{ route('carrito.delete', $linea->id_linea_carrito) }}" method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <input type="hidden" name="origen" value="cesta">
                                                        <button type="submit" class="text-red-500 hover:text-slate-50 bg-slate-100 hover:bg-red-500 p-2 px-4 flex space-x-2 rounded-lg">
                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                                            </svg>
                                                            <span>Eliminar</span>
                                                        </button>
                                                    </form>
                                                </div>
    
                                            </div>
                                        </div>
                                        <div class="flex justify-between mt-10 mr-4">
                                            <div>
                                                <span class="text-slate-500">Precio Unitario: </span>
                                                <span class="text-slate-500 font-semibold text-lg line-through mr-3">{{ number_format($linea->producto->precio * 1.14, 2)}} €</span>
                                                <span class="text-teal-600 font-semibold text-xl"> {{ $linea->producto->precio}} €</span>
                                            </div>
                                            <span class="text-teal-600 font-bold text-3xl">{{ number_format($linea->producto->precio *  $linea->cantidad, 2)}} €</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="bg-white rounded-lg shadow-lg flex basis-2/6 h-full p-4">
                        <div class="w-full">
                            <div class="font-bold text-slate-700 text-2xl mb-8 text-center uppercase">
                                <span>Resumen</span>
                            </div>
                            <div class="w-full">
                                @foreach ($lineasCarrito as $linea)
                                <div class="flex justify-between mb-4">
                                    <div>
                                        <span class="text-slate-600 font-semibold">{{ $linea->cantidad }} x {{ $linea->producto->nombre }}</span>
                                    </div>
                                    <div class="text-end">
                                        <span class="text-slate-600 font-semibold truncate">{{ number_format($linea->producto->precio *  $linea->cantidad, 2)}} €</span>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            <div class="font-bold mt-10">
                                <div class="text-xl">
                                    <span class="text-slate-700">Total</span>
                                    <span class="text-slate-400"> (IVA incluido)</span>
                                </div>
                                <div class="text-3xl text-red-500 text-end">
                                    <span>{{ number_format($total, 2) }} €</span>
                                </div>
                            </div>
                            <div class="flex mt-4">
                                <a href="/envio" class="flex space-x-4 justify-center w-full bg-teal-500 font-bold text-white p-2 rounded">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                                        <path d="M4.5 3.75a3 3 0 0 0-3 3v.75h21v-.75a3 3 0 0 0-3-3h-15Z" />
                                        <path fill-rule="evenodd" d="M22.5 9.75h-21v7.5a3 3 0 0 0 3 3h15a3 3 0 0 0 3-3v-7.5Zm-18 3.75a.75.75 0 0 1 .75-.75h6a.75.75 0 0 1 0 1.5h-6a.75.75 0 0 1-.75-.75Zm.75 2.25a.75.75 0 0 0 0 1.5h3a.75.75 0 0 0 0-1.5h-3Z" clip-rule="evenodd" />
                                    </svg>
                                    <span>Proceder al pago</span>    
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="text-center py-4 text-gray-500">
                    <p>No hay artículos en la cesta.</p>
                </div>
            @endif
        </div>
    </div>
@endsection