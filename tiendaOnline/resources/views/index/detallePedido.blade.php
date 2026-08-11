@extends('index')

@section('title', 'Pedido - Computer Warehouse')

@section('contenido')
<div class="py-8">
    <div class="bg-slate-100 rounded-lg shadow-lg flex flex-col h-full p-4 mx-8">
        <div class="flex justify-between items-center">
            <h2 class="text-xl font-semibold">Detalles del Pedido</h2>
            <a href="{{ route('perfil') }}" class="text-blue-500 hover:text-slate-50 hover:bg-blue-500 p-2 rounded flex justify-center items-center space-x-2 px-4">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                    <path fill-rule="evenodd" d="M7.5 3.75A1.5 1.5 0 0 0 6 5.25v13.5a1.5 1.5 0 0 0 1.5 1.5h6a1.5 1.5 0 0 0 1.5-1.5V15a.75.75 0 0 1 1.5 0v3.75a3 3 0 0 1-3 3h-6a3 3 0 0 1-3-3V5.25a3 3 0 0 1 3-3h6a3 3 0 0 1 3 3V9A.75.75 0 0 1 15 9V5.25a1.5 1.5 0 0 0-1.5-1.5h-6Zm5.03 4.72a.75.75 0 0 1 0 1.06l-1.72 1.72h10.94a.75.75 0 0 1 0 1.5H10.81l1.72 1.72a.75.75 0 1 1-1.06 1.06l-3-3a.75.75 0 0 1 0-1.06l3-3a.75.75 0 0 1 1.06 0Z" clip-rule="evenodd" />
                </svg>
                <span>
                    Volver
                </span>
            </a>
        </div>
        <div class="mt-4 mx-40">
            <div class="flex justify-between mb-6">
                <div class="flex-col">
                    <span class="text-2xl font-medium">Pedido #{{ $pedido->id_pedido }}</span>
                    <p>Fecha: {{ $pedido->created_at->format('H:i d/m/Y') }}</p>
                </div>
                    <div class="relative">
                        <!-- Progress bar -->
                        <ol class="items-center sm:flex sm:flex-wrap">
                            @php
                                $estados = ['Pendiente', 'En preparación', 'Listo', 'Enviado', 'Entregado'];
                                $estadoActual = $pedido->estado; // Tomamos el estado actual del pedido directamente
                            @endphp
    
                            @foreach ($estados as $index => $estado)
                                <li class="relative mb-6 sm:mb-0">
                                    <div class="flex items-center">
                                        <!-- Círculo de estado -->
                                        <div class="z-10 flex items-center justify-center w-6 h-6 rounded-full ring-0
                                            {{ $index < array_search($estadoActual, $estados) ? 'bg-teal-500' : 
                                            ($estado === $estadoActual ? 'bg-teal-500' : 'bg-slate-300') }} shrink-0">
                                            @if ($estado === $estadoActual || $index < array_search($estadoActual, $estados))
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4 text-slate-50">
                                                    <path fill-rule="evenodd" d="M19.916 4.626a.75.75 0 0 1 .208 1.04l-9 13.5a.75.75 0 0 1-1.154.114l-6-6a.75.75 0 0 1 1.06-1.06l5.353 5.353 8.493-12.74a.75.75 0 0 1 1.04-.207Z" clip-rule="evenodd" />
                                                </svg>
                                            @endif
                                        </div>
                                        <!-- Línea de conexión -->
                                        @if ($index < count($estados) - 1)
                                            <div class="hidden sm:flex w-full h-1.5 
                                                {{ $index < array_search($estadoActual, $estados) ? 'bg-teal-500' : 
                                                'bg-slate-300' }}"></div>
                                        @endif
                                    </div>
                                    <div class="mt-3 sm:pe-8">
                                        <h3 class="text-md font-semibold text-slate-700">{{ $estado }}</h3>
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                    </div>
            </div>

            @foreach ($pedido->lineasPedido as $linea)
                <div class="bg-white rounded-lg shadow-lg flex flex-row p-4 mb-4 space-x-8">
                    <div class="flex justify-center w-40 h-40">
                        @if($linea->producto->img1 == null)
                            <img src="{{ asset('images/sin_imagen.webp') }}" alt="{{ $linea->producto->nombre }}" class="w-full h-full object-contain">
                        @else
                            <img src="{{ asset($linea->producto->img1) }}" alt="{{ $linea->producto->nombre }}" class="w-full h-full object-contain">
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
                        <div class="mt-4">

                        @php
                            // Obtener la valoración si existe
                            $valoracion = $valoraciones[$linea->fk_id_producto] ?? null;
                        @endphp

                        <form action="{{ $valoracion ? route('valoraciones.update', $valoracion->id) : route('valoraciones.store') }}" method="POST">
                            @csrf
                            @if($valoracion)
                                @method('PUT')
                            @endif

                            <input type="hidden" name="productoId" value="{{ $linea->producto->id_producto }}">

                            <div class="mb-4">
                                <div class="flex items-center space-x-2" id="rating-stars">
                                    <p class="block text-sm font-medium text-slate-500">Valoración</p>
                                    <div class="flex items-center space-x-1">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <svg id="star{{ $linea->producto->id_producto }}_{{ $i }}" 
                                                onclick="rate({{ $linea->producto->id_producto }}, {{ $i }})" 
                                                xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 star-svg cursor-pointer {{ $valoracion && $valoracion->valoracion >= $i ? 'fill-teal-500' : 'fill-gray-300' }}" viewBox="0 0 20 20">
                                                <path d="M10 15l-5.16 2.72 1.24-5.91L1 6.76l5.91-.48L10 1l2.09 4.28 5.91.48-4.08 4.05 1.24 5.91L10 15z"/>
                                            </svg>
                                        @endfor
                                    </div>
                                    <input type="hidden" id="valoracion_{{ $linea->producto->id_producto }}" name="valoracion" value="{{ $valoracion->valoracion ?? 1 }}">
                                </div>
                            </div>
                            <div class="mb-4">
                                <textarea name="opinion" id="opinion" rows="2" class="mt-1 block w-full p-2 border-gray-300 rounded-md shadow-sm focus:ring-teal-500 focus:border-teal-500" placeholder="Escribe tu opinión aquí...">{{ old('opinion', $valoracion->opinion ?? '') }}</textarea>
                            </div>
                            <div class="flex justify-end">
                                <button type="submit" class="px-4 py-2 bg-teal-600 text-white font-bold rounded-lg hover:bg-teal-700">
                                    {{ $valoracion ? 'Actualizar Valoración' : 'Enviar Valoración' }}
                                </button>
                            </div>
                        </form>
                        </div>
                    </div>
                </div>
            @endforeach
            <div class="flex justify-end mx-8 mb-8 space-x-2">
                <p class="mt-4 font-bold text-3xl">Total: </p>
                <p class="mt-4 font-bold text-3xl text-red-500">
                    @php
                        $total = 0;
                        foreach ($pedido->lineasPedido as $linea) {
                            $total += $linea->producto->precio * $linea->cantidad;
                        }
                    @endphp
                    {{ $total }} €

                </p>
            </div>
        </div>
        
    </div>
</div>
@endsection

@push('scripts')
    <script>
        function rate(productId, star) {
            // Establece el color de todas las estrellas a gris
            for (let i = 1; i <= 5; i++) {
                document.getElementById('star' + productId + '_' + i).classList.remove('fill-teal-500');
                document.getElementById('star' + productId + '_' + i).classList.add('fill-gray-300');
            }

            // Pinta las estrellas seleccionadas de amarillo
            for (let i = 1; i <= star; i++) {
                document.getElementById('star' + productId + '_' + i).classList.remove('fill-gray-300');
                document.getElementById('star' + productId + '_' + i).classList.add('fill-teal-500');
            }

            // Actualiza el valor del campo oculto con la calificación seleccionada
            document.getElementById('valoracion_' + productId).value = star;
        }
    </script>
@endpush