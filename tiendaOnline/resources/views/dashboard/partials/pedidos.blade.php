@extends('dashboard')

@section('title', 'Pedidos - Computer Warehouse')

@section('contenido-dinamico')

<div id="pedidos">
    <div class="flex flex-row">
        <div class="flex-1 flex-col bg-slate-50 p-10 space-y-10 rounded-md shadow-md">
            <div class="flex justify-center p-4 pt-0">
                <span class="text-center text-3xl text-slate-700 font-bold">Pedidos</span>
            </div>
            @foreach($pedidos as $pedido)
            <div class="flex-1 bg-slate-100 p-10 space-y-4 rounded-md shadow-md">
                <div class="flex justify-between items-center">
                    <span class="text-center text-2xl text-slate-700 font-semibold">Pedido #{{ $pedido->id_pedido }}</span>
                    <div class="relative">
                        <!--Progress bar-->
                        <ol class="items-center sm:flex sm:flex-wrap">
                            @php
                                $estados = ['Pendiente', 'En preparación', 'Listo', 'Enviado', 'Entregado'];
                                $estadoActual = 'Pendiente'; // Cambiar esto dinámicamente según el estado actual del pedido

                                // Verificar si alguna línea de pedido está en estado "Preparado"
                                if($pedido->estado=='Entregado'){
                                    $estadoActual = 'Entregado';
                                } else if($pedido->estado=='Enviado'){
                                    $estadoActual = 'Enviado';
                                } else if($pedido->estado=='Listo'){
                                    $estadoActual = 'Listo';
                                } else{
                                    foreach ($pedido->lineasPedido as $linea) {
                                        if ($linea->estado == 'Preparado') {
                                            $estadoActual = 'En preparación';
                                            break; // Salir del ciclo si se encuentra el estado "Preparado"
                                        }
                                    }
                                }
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
                                        <h3 class="text-md font-semibold text-gray-900 dark:text-white">{{ $estado }}</h3>
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                    <button id="btnIcon-{{ $pedido->id_pedido }}" class="text-slate-500 p-2 bg-slate-200 hover:bg-slate-500 hover:text-slate-100 rounded-lg" onclick="toggleTable({{ $pedido->id_pedido }})">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                            <path fill-rule="evenodd" d="M12.53 16.28a.75.75 0 0 1-1.06 0l-7.5-7.5a.75.75 0 0 1 1.06-1.06L12 14.69l6.97-6.97a.75.75 0 1 1 1.06 1.06l-7.5 7.5Z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>
                <div id="table-{{ $pedido->id_pedido }}" class="hidden">
                    <table class="w-full border border-gray-300 table-auto mt-4">
                        <thead>
                            <tr class="bg-slate-500 text-slate-50">
                                <th class="px-4 py-2 text-left">Producto</th>
                                <th class="px-4 py-2 text-left">Cantidad</th>
                                <th class="px-4 py-2 text-left">Precio</th>
                                <th class="px-4 py-2 text-left">Estado</th>
                                <th class="px-4 py-2 text-left"></th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach($pedido->lineasPedido as $linea)
                            <tr>
                                <td class="px-4 py-2">{{ $linea->producto->nombre ?? 'Sin nombre' }}</td>
                                <td class="px-4 py-2">{{ $linea->cantidad }}</td>
                                <td class="px-4 py-2">{{ $linea->producto->precio }}</td>
                                @if($linea->estado == 'Preparado')
                                    <td class="px-4 py-2 text-teal-500 font-semibold flex space-x-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                                            <path d="M7.493 18.5c-.425 0-.82-.236-.975-.632A7.48 7.48 0 0 1 6 15.125c0-1.75.599-3.358 1.602-4.634.151-.192.373-.309.6-.397.473-.183.89-.514 1.212-.924a9.042 9.042 0 0 1 2.861-2.4c.723-.384 1.35-.956 1.653-1.715a4.498 4.498 0 0 0 .322-1.672V2.75A.75.75 0 0 1 15 2a2.25 2.25 0 0 1 2.25 2.25c0 1.152-.26 2.243-.723 3.218-.266.558.107 1.282.725 1.282h3.126c1.026 0 1.945.694 2.054 1.715.045.422.068.85.068 1.285a11.95 11.95 0 0 1-2.649 7.521c-.388.482-.987.729-1.605.729H14.23c-.483 0-.964-.078-1.423-.23l-3.114-1.04a4.501 4.501 0 0 0-1.423-.23h-.777ZM2.331 10.727a11.969 11.969 0 0 0-.831 4.398 12 12 0 0 0 .52 3.507C2.28 19.482 3.105 20 3.994 20H4.9c.445 0 .72-.498.523-.898a8.963 8.963 0 0 1-.924-3.977c0-1.708.476-3.305 1.302-4.666.245-.403-.028-.959-.5-.959H4.25c-.832 0-1.612.453-1.918 1.227Z" />
                                        </svg>
                                        <span>
                                            {{ $linea->estado }}
                                        </span>  
                                    </td>
                                @else
                                    <td class="px-4 py-2 text-amber-500 font-semibold flex space-x-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                                            <path fill-rule="evenodd" d="M9.401 3.003c1.155-2 4.043-2 5.197 0l7.355 12.748c1.154 2-.29 4.5-2.599 4.5H4.645c-2.309 0-3.752-2.5-2.598-4.5L9.4 3.003ZM12 8.25a.75.75 0 0 1 .75.75v3.75a.75.75 0 0 1-1.5 0V9a.75.75 0 0 1 .75-.75Zm0 8.25a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Z" clip-rule="evenodd" />
                                        </svg>
                                        <span>
                                            {{ $linea->estado }}
                                        </span>    
                                    </td>
                                @endif
                                <td class="px-4 py-2">
                                    @if($linea->estado == 'Pendiente')
                                    <form action="{{ route('actualizar.estado.pedido') }}" method="POST" style="display: inline;">
                                        @csrf
                                        <input type="hidden" name="linea_id" value="{{ $linea->id_linea_pedido }}">
                                        <button type="submit" class="p-2 bg-teal-500 hover:bg-teal-300 text-slate-50 hover:text-slate-100 rounded-lg flex space-x-4">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                                                <path d="M7.493 18.5c-.425 0-.82-.236-.975-.632A7.48 7.48 0 0 1 6 15.125c0-1.75.599-3.358 1.602-4.634.151-.192.373-.309.6-.397.473-.183.89-.514 1.212-.924a9.042 9.042 0 0 1 2.861-2.4c.723-.384 1.35-.956 1.653-1.715a4.498 4.498 0 0 0 .322-1.672V2.75A.75.75 0 0 1 15 2a2.25 2.25 0 0 1 2.25 2.25c0 1.152-.26 2.243-.723 3.218-.266.558.107 1.282.725 1.282h3.126c1.026 0 1.945.694 2.054 1.715.045.422.068.85.068 1.285a11.95 11.95 0 0 1-2.649 7.521c-.388.482-.987.729-1.605.729H14.23c-.483 0-.964-.078-1.423-.23l-3.114-1.04a4.501 4.501 0 0 0-1.423-.23h-.777ZM2.331 10.727a11.969 11.969 0 0 0-.831 4.398 12 12 0 0 0 .52 3.507C2.28 19.482 3.105 20 3.994 20H4.9c.445 0 .72-.498.523-.898a8.963 8.963 0 0 1-.924-3.977c0-1.708.476-3.305 1.302-4.666.245-.403-.028-.959-.5-.959H4.25c-.832 0-1.612.453-1.918 1.227Z" />
                                            </svg>
                                            <span>Preparado</span>
                                        </button>
                                    </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                <div>
                    @if($pedido->estado == 'Listo')
                        <form action="{{ route('pedidos.enviar', $pedido->id_pedido) }}" method="post">
                            @csrf
                            <button type="submit" class="w-full p-2 bg-slate-500 hover:bg-slate-800 font-bold text-slate-50 hover:text-teal-400 rounded-lg flex justify-center items-center space-x-2">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                                    <path d="M3.375 4.5C2.339 4.5 1.5 5.34 1.5 6.375V13.5h12V6.375c0-1.036-.84-1.875-1.875-1.875h-8.25ZM13.5 15h-12v2.625c0 1.035.84 1.875 1.875 1.875h.375a3 3 0 1 1 6 0h3a.75.75 0 0 0 .75-.75V15Z" />
                                    <path d="M8.25 19.5a1.5 1.5 0 1 0-3 0 1.5 1.5 0 0 0 3 0ZM15.75 6.75a.75.75 0 0 0-.75.75v11.25c0 .087.015.17.042.248a3 3 0 0 1 5.958.464c.853-.175 1.522-.935 1.464-1.883a18.659 18.659 0 0 0-3.732-10.104 1.837 1.837 0 0 0-1.47-.725H15.75Z" />
                                    <path d="M19.5 19.5a1.5 1.5 0 1 0-3 0 1.5 1.5 0 0 0 3 0Z" />
                                </svg>
                                <span>Enviar pedido</span>
                            </button>
                        </form>
                    @else
                        <button type="submit" class="w-full p-2 bg-slate-300 font-bold text-slate-50 rounded-lg flex justify-center items-center space-x-2" disabled>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                                <path d="M3.375 4.5C2.339 4.5 1.5 5.34 1.5 6.375V13.5h12V6.375c0-1.036-.84-1.875-1.875-1.875h-8.25ZM13.5 15h-12v2.625c0 1.035.84 1.875 1.875 1.875h.375a3 3 0 1 1 6 0h3a.75.75 0 0 0 .75-.75V15Z" />
                                <path d="M8.25 19.5a1.5 1.5 0 1 0-3 0 1.5 1.5 0 0 0 3 0ZM15.75 6.75a.75.75 0 0 0-.75.75v11.25c0 .087.015.17.042.248a3 3 0 0 1 5.958.464c.853-.175 1.522-.935 1.464-1.883a18.659 18.659 0 0 0-3.732-10.104 1.837 1.837 0 0 0-1.47-.725H15.75Z" />
                                <path d="M19.5 19.5a1.5 1.5 0 1 0-3 0 1.5 1.5 0 0 0 3 0Z" />
                            </svg>
                            <span>Enviar pedido</span>
                        </button>
                    @endif
                </div>
            </div>
            @endforeach
            <div class="mt-6">
                {{ $pedidos->links() }}
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    function toggleTable(pedidoId) {
        const tableContainer = document.getElementById('table-' + pedidoId);
        const btnIcon = document.getElementById('btnIcon-' + pedidoId);

        if (tableContainer.classList.contains('hidden')) {
            tableContainer.classList.remove('hidden');
            btnIcon.innerHTML = `
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                    <path fill-rule="evenodd" d="M11.47 7.72a.75.75 0 0 1 1.06 0l7.5 7.5a.75.75 0 1 1-1.06 1.06L12 9.31l-6.97 6.97a.75.75 0 0 1-1.06-1.06l7.5-7.5Z" clip-rule="evenodd" />
                </svg>`;
        } else {
            tableContainer.classList.add('hidden');
            btnIcon.innerHTML = `
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                    <path fill-rule="evenodd" d="M12.53 16.28a.75.75 0 0 1-1.06 0l-7.5-7.5a.75.75 0 0 1 1.06-1.06L12 14.69l6.97-6.97a.75.75 0 1 1 1.06 1.06l-7.5 7.5Z" clip-rule="evenodd" />
                </svg>`;
        }
    }
</script>
@endpush
