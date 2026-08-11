@extends('index')

@section('title', 'Éxito - Computer Warehouse')

@section('contenido')
    <div class="flex flex-col space-y-4 p-8 pt-8 mt-8">
        <div class="bg-slate-100 rounded-lg shadow-lg flex flex-col h-auto p-4 mx-8">
            <div>
                <div class="text-center">
                    <span class="font-bold text-3xl text-slate-700">¡Gracias por tu compra!</span>
                </div>
                <div class="w-full flex justify-center">
                    <div class="text-center w-80">
                        <span class="font-bold text-lg text-slate-700">Tu pedido esta siendo preparado. Puedes revisar el estado de tu pedido desde tu cuenta de <a href="/perfil" class="text-teal-500 font-bold">Perfil</a></span>
                    </div>
                </div>
            </div>

            <div>
                <div class="text-center my-4 mt-8">
                    <span class="font-bold text-3xl text-slate-700">Resumen del pedido</span>
                </div>
                @foreach ($pedidoConLineas->lineasPedido as $linea)
                    <div class="bg-white rounded-lg shadow-lg flex flex-row p-4 mb-4 space-x-8">
                        <div class="flex justify-center w-40 h-40">
                            @if($linea->producto->img1 == null)
                                <img src="{{ asset('images/sin_imagen.webp') }}" alt="{{ $linea->producto->nombre }}" class="w-full h-full object-contain">
                            @else
                                <img src="{{ $linea->producto->img1 }}" alt="{{ $linea->producto->nombre }}" class="w-full h-full object-contain">
                            @endif
                        </div>
                        <div class="grow">
                            <div class="flex flex-col justify-start flex-grow space-y-4 mt-4 mr-4">
                                <span class="text-slate-600 text-3xl font-bold">{{ $linea->producto->nombre }}</span>
                                <span class="text-slate-500 text-2xl">Cantidad: {{ $linea->cantidad }}</span>
                            </div>
                            <div class="flex justify-between mt-8 mr-4">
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
    </div>
@endsection