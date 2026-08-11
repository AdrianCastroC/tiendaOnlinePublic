@extends('dashboard')

@section('title', 'Productos - Computer Warehouse')

@section('contenido-dinamico')

    <div id="productos">
        <div class="flex flex-row space-x-10">
            <div class="flex-1 bg-slate-50 p-10 space-y-4 rounded-md shadow-md">
                <div class="flex justify-center px-4 py-0">
                    <span class="text-center text-3xl">Productos</span>
                </div>
                <div class="flex justify-end mt-0">
                    <a href="{{ route('producto.create') }}" class="p-2 bg-slate-500 hover:bg-slate-800 font-bold text-slate-50 hover:text-teal-400 rounded-lg flex justify-center items-center space-x-2">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                            <path fill-rule="evenodd" d="M12 3.75a.75.75 0 0 1 .75.75v6.75h6.75a.75.75 0 0 1 0 1.5h-6.75v6.75a.75.75 0 0 1-1.5 0v-6.75H4.5a.75.75 0 0 1 0-1.5h6.75V4.5a.75.75 0 0 1 .75-.75Z" clip-rule="evenodd" />
                        </svg>
                        <span>
                            Agregar producto
                        </span>
                    </a>
                </div>
                <div>
                    <table class="w-full border border-gray-300 table-auto">
                        <thead>
                            <tr class="bg-slate-500 text-slate-50">
                                <th class="p-2 text-left">Id</th>    
                                <th class="p-2 text-left">Nombre</th>
                                <th class="p-2 text-left">Categoria</th>
                                <th class="p-2 text-left">Precio</th>
                                <th class="p-2 text-left">Stock</th>
                                <th class="p-2 text-left"></th>
                            </tr>
                        </thead>
                        <tbody id="datosProductos">
                             @foreach ($productos as $producto)
                                <tr class="border-b border-gray-300">
                                    <td class="p-2">{{ $producto->id_producto }}</td>
                                    <td class="p-2">{{ $producto->nombre }}</td>
                                    <td class="p-2">{{ $producto->categoria->nombre }}</td>
                                    <td class="p-2">{{ $producto->precio }}</td>
                                    <td class="p-2">{{ $producto->stock }}</td>
                                    <td class="p-2 text-right">
                                        <div class="flex justify-center items-center space-x-2">
                                            <a href="{{ route('producto.show', $producto->id_producto) }}">
                                                <button class="text-blue-500 hover:text-slate-50 hover:bg-blue-500 p-2 rounded flex justify-center items-center space-x-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                                                        <path fill-rule="evenodd" d="M16.5 3.75a1.5 1.5 0 0 1 1.5 1.5v13.5a1.5 1.5 0 0 1-1.5 1.5h-6a1.5 1.5 0 0 1-1.5-1.5V15a.75.75 0 0 0-1.5 0v3.75a3 3 0 0 0 3 3h6a3 3 0 0 0 3-3V5.25a3 3 0 0 0-3-3h-6a3 3 0 0 0-3 3V9A.75.75 0 1 0 9 9V5.25a1.5 1.5 0 0 1 1.5-1.5h6Zm-5.03 4.72a.75.75 0 0 0 0 1.06l1.72 1.72H2.25a.75.75 0 0 0 0 1.5h10.94l-1.72 1.72a.75.75 0 1 0 1.06 1.06l3-3a.75.75 0 0 0 0-1.06l-3-3a.75.75 0 0 0-1.06 0Z" clip-rule="evenodd" />
                                                    </svg>
                                                    <span>
                                                        Entrar
                                                    </span>
                                                </button>
                                            </a>
                                            <form action="{{ route('producto.destroy', $producto->id_producto)}}" method="post">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="hover:bg-red-500 text-red-500 hover:text-slate-100 font-bold py-2 px-4 rounded flex justify-center items-center space-x-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                                                        <path fill-rule="evenodd" d="M16.5 4.478v.227a48.816 48.816 0 0 1 3.878.512.75.75 0 1 1-.256 1.478l-.209-.035-1.005 13.07a3 3 0 0 1-2.991 2.77H8.084a3 3 0 0 1-2.991-2.77L4.087 6.66l-.209.035a.75.75 0 0 1-.256-1.478A48.567 48.567 0 0 1 7.5 4.705v-.227c0-1.564 1.213-2.9 2.816-2.951a52.662 52.662 0 0 1 3.369 0c1.603.051 2.815 1.387 2.815 2.951Zm-6.136-1.452a51.196 51.196 0 0 1 3.273 0C14.39 3.05 15 3.684 15 4.478v.113a49.488 49.488 0 0 0-6 0v-.113c0-.794.609-1.428 1.364-1.452Zm-.355 5.945a.75.75 0 1 0-1.5.058l.347 9a.75.75 0 1 0 1.499-.058l-.346-9Zm5.48.058a.75.75 0 1 0-1.498-.058l-.347 9a.75.75 0 0 0 1.5.058l.345-9Z" clip-rule="evenodd" />
                                                    </svg>
                                                    <span>
                                                        Eliminar
                                                    </span>    
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <!-- Enlaces de paginación -->
                    <div class="mt-4">
                        {{ $productos->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
@endpush