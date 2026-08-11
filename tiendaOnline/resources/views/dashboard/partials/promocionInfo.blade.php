@extends('dashboard')

@section('title', 'Promoción - Computer Warehouse')

@section('contenido-dinamico')
    <div id="promocion">
        <div class="flex flex-row space-x-10">
            <div class="flex-1 bg-slate-50 p-10 space-y-4 rounded-md shadow-md">
                <!-- Botón para regresar a la vista de productos -->
                
                <div class="flex px-8 justify-between">
                    <div class="mb-4 flex">
                        <a href="{{ route('dashboard.promociones') }}" class="text-blue-500 hover:text-slate-50 hover:bg-blue-500 p-2 rounded flex justify-center items-center space-x-2 px-4">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                                <path fill-rule="evenodd" d="M7.5 3.75A1.5 1.5 0 0 0 6 5.25v13.5a1.5 1.5 0 0 0 1.5 1.5h6a1.5 1.5 0 0 0 1.5-1.5V15a.75.75 0 0 1 1.5 0v3.75a3 3 0 0 1-3 3h-6a3 3 0 0 1-3-3V5.25a3 3 0 0 1 3-3h6a3 3 0 0 1 3 3V9A.75.75 0 0 1 15 9V5.25a1.5 1.5 0 0 0-1.5-1.5h-6Zm5.03 4.72a.75.75 0 0 1 0 1.06l-1.72 1.72h10.94a.75.75 0 0 1 0 1.5H10.81l1.72 1.72a.75.75 0 1 1-1.06 1.06l-3-3a.75.75 0 0 1 0-1.06l3-3a.75.75 0 0 1 1.06 0Z" clip-rule="evenodd" />
                            </svg>
                            <span>
                                Volver
                            </span>
                        </a>
                    </div>
                    <div>
                        <a href="{{ route('promocion.edit', $promocion->id_promocion) }}" class="text-slate-500 hover:text-slate-50 hover:bg-slate-500 p-2 rounded flex justify-center items-center space-x-2 px-4">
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
                <div class="px-8 pb-8">
                    <table class="w-full table-auto border border-gray-300">
                        <thead class="bg-slate-500 text-slate-50">
                            <tr>
                                <th class="p-4 text-start">Id</th>
                                <th class="p-4 text-start">Nombre</th>
                                <th class="p-4 text-start">Banner</th>
                                <th class="p-4 text-start">Valor</th>
                                <th class="p-4 text-start">Activa</th>
                                <th class="p-4 text-start"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="border-b border-gray-300">
                                <td class="px-4">{{ $promocion->id_promocion }}</td>
                                <td class="px-4">{{ $promocion->nombre }}</td>
                                <td class="px-4">
                                    <img src="{{ asset($promocion->url_banner) }}" alt="{{ $promocion->nombre }}" class="h-24 object-contain p-1 bg-white rounded-md shadow-sm">
                                </td>
                                <td class="px-4">{{ $promocion->valor }} %</td>
                                <td class="px-4">
                                    @if($promocion->activa)
                                        <span class="px-4">Sí</span>
                                    @else
                                        <span class="px-4">No</span>
                                    @endif
                                </td>
                                <td class="px-4">
                                    <form action="{{ route('promocion.reset', $promocion->id_promocion) }}" method="post">
                                        @csrf
                                        @method('POST')
                                        <button type="submit" class="hover:bg-red-500 text-red-500 hover:text-slate-50 font-bold py-2 px-4 rounded flex justify-center items-center space-x-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                                                <path fill-rule="evenodd" d="M12 2a10 10 0 1 0 10 10A10.011 10.011 0 0 0 12 2Zm0 18a8 8 0 1 1 8-8 8.009 8.009 0 0 1-8 8Zm-1-13a1 1 0 1 0 2 0v4a1 1 0 0 0-2 0Zm0 6a1 1 0 1 0 2 0 1 1 0 0 0-2 0Z" clip-rule="evenodd" />
                                            </svg>
                                            <span>
                                                Resetear productos
                                            </span>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="px-8 pb-8">
                    <div class="flex justify-center px-4 pb-2">
                        <span class="text-center text-3xl">Productos en promoción</span>
                    </div>
                    <form action="{{ route('promocion.actualizarProductos', ['id' => $promocion->id_promocion]) }}" method="POST">
                        @csrf
                        <input type="hidden" name="promocion_id" value="{{ $promocion->id_promocion }}"> <!-- ID de la promoción actual -->
                        <table class="w-full table-auto border border-gray-300 mb-4">
                            <thead class="bg-slate-500 text-slate-50">
                                <tr>
                                    <th class="p-4 text-start">Id</th>
                                    <th class="p-4 text-start">Nombre</th>
                                    <th class="p-4 text-start">Precio</th>
                                    <th class="p-4 text-start">Stock</th>
                                    <th class="p-4 text-start">Promoción</th>
                                    <th class="p-4 text-start">Añadir</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($productos as $producto)
                                    <tr class="border-b border-gray-300">
                                        <td class="p-4">{{ $producto->id_producto }}</td>
                                        <td class="p-4">{{ $producto->nombre }}</td>
                                        <td class="p-4">{{ $producto->precio }}</td>
                                        <td class="p-4">{{ $producto->stock }}</td>
                                        <td class="p-4">
                                            {{ $producto->promocion ? $producto->promocion->id_promocion . ' ' . $producto->promocion->nombre . ' ' . $producto->promocion->valor . '%' : 'Sin promoción' }}
                                        </td>

                                        <td class="p-4">
                                            @if ($producto->promocion && $producto->promocion->id_promocion == $promocion->id_promocion)
                                                <input type="checkbox" name="productos[]" value="{{ $producto->id_producto }}" checked disabled>
                                            @else
                                                <input type="checkbox" name="productos[]" value="{{ $producto->id_producto }}">
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <button type="submit" class="w-full p-2 bg-slate-500 hover:bg-slate-800 font-bold text-slate-50 hover:text-teal-400 rounded-lg flex justify-center items-center space-x-2">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                                <path fill-rule="evenodd" d="M12 3.75a.75.75 0 0 1 .75.75v6.75h6.75a.75.75 0 0 1 0 1.5h-6.75v6.75a.75.75 0 0 1-1.5 0v-6.75H4.5a.75.75 0 0 1 0-1.5h6.75V4.5a.75.75 0 0 1 .75-.75Z" clip-rule="evenodd" />
                            </svg>
                            <span>
                                Agregar productos a la promoción
                            </span>
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
@endsection

@push('scripts')
@endpush