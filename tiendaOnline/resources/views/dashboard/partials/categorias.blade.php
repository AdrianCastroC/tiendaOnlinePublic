@extends('dashboard')

@section('title', 'Categorías - Computer Warehouse')

@section('contenido-dinamico')

    <div id="categorias">
        <div class="flex flex-row">
            <div class="flex-1 flex-col bg-slate-50 p-10 space-y-10 rounded-md shadow-md">
                <div class="flex justify-center p-4 pt-0">
                    <span class="text-center text-3xl">Categorías</span>
                </div>
                @foreach($categorias as $cat)
                <div class="flex-1 bg-slate-100 p-10 space-y-4 rounded-md shadow-md">
                    <div class="flex justify-between items-center">
                        <span class="text-center text-2xl">{{ $cat->nombre }}</span>
                        <div class="flex justify-center items-center space-x-2">
                            <!-- Botón para eliminar categoría -->
                            <form action="{{ route('categorias.destroy', $cat->id_categoria) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" id="delCategoria" class="bg-slate-100 hover:bg-red-500 text-red-500 hover:text-slate-100 font-bold py-2 px-4 rounded flex justify-center items-center space-x-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                                        <path fill-rule="evenodd" d="M16.5 4.478v.227a48.816 48.816 0 0 1 3.878.512.75.75 0 1 1-.256 1.478l-.209-.035-1.005 13.07a3 3 0 0 1-2.991 2.77H8.084a3 3 0 0 1-2.991-2.77L4.087 6.66l-.209.035a.75.75 0 0 1-.256-1.478A48.567 48.567 0 0 1 7.5 4.705v-.227c0-1.564 1.213-2.9 2.816-2.951a52.662 52.662 0 0 1 3.369 0c1.603.051 2.815 1.387 2.815 2.951Zm-6.136-1.452a51.196 51.196 0 0 1 3.273 0C14.39 3.05 15 3.684 15 4.478v.113a49.488 49.488 0 0 0-6 0v-.113c0-.794.609-1.428 1.364-1.452Zm-.355 5.945a.75.75 0 1 0-1.5.058l.347 9a.75.75 0 1 0 1.499-.058l-.346-9Zm5.48.058a.75.75 0 1 0-1.498-.058l-.347 9a.75.75 0 0 0 1.5.058l.345-9Z" clip-rule="evenodd" />
                                    </svg>
                                    <span>Eliminar Categoría</span>
                                </button>
                            </form>
                            <!-- Botón para colapsar/expandir tabla -->
                            <button id="btnIcon-{{ $cat->id_categoria }}" class="text-slate-500 p-2 bg-slate-200 hover:bg-slate-500 hover:text-slate-100 rounded-lg" onclick="toggleTable({{ $cat->id_categoria }})">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                                    <path fill-rule="evenodd" d="M12.53 16.28a.75.75 0 0 1-1.06 0l-7.5-7.5a.75.75 0 0 1 1.06-1.06L12 14.69l6.97-6.97a.75.75 0 1 1 1.06 1.06l-7.5 7.5Z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </div>
                    </div>
                    <div id="table-{{ $cat->id_categoria }}" class="hidden">
                        <span>{{ $cat->descripcion }}</span>
                        <table class="w-full border border-gray-300 table-auto mt-4">
                            <thead>
                                <tr class="bg-slate-500 text-slate-50">
                                    <th class="px-4 py-2 text-left">Nombre</th>
                                    <th class="px-4 py-2 text-left">Descripción</th>
                                    <th class="px-4 py-2 text-left">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach($subcategorias as $subcat)
                                @if($subcat->fk_id_categoria_padre == $cat->id_categoria)
                                <tr>
                                    <td class="w-2/12 px-4 py-2">{{ $subcat->nombre }}</td>
                                    <td class="w-9/12 px-4 py-2">{{ $subcat->descripcion }}</td>
                                    <td class=" w-1/12 px-4 py-2">
                                        <form action="{{ route('subcategorias.destroy', $subcat->id_categoria) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bg-slate-100 hover:bg-red-500 text-red-500 hover:text-slate-100 font-bold py-2 px-4 rounded flex justify-center items-center space-x-2">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                                                    <path fill-rule="evenodd" d="M16.5 4.478v.227a48.816 48.816 0 0 1 3.878.512.75.75 0 1 1-.256 1.478l-.209-.035-1.005 13.07a3 3 0 0 1-2.991 2.77H8.084a3 3 0 0 1-2.991-2.77L4.087 6.66l-.209.035a.75.75 0 0 1-.256-1.478A48.567 48.567 0 0 1 7.5 4.705v-.227c0-1.564 1.213-2.9 2.816-2.951a52.662 52.662 0 0 1 3.369 0c1.603.051 2.815 1.387 2.815 2.951Zm-6.136-1.452a51.196 51.196 0 0 1 3.273 0C14.39 3.05 15 3.684 15 4.478v.113a49.488 49.488 0 0 0-6 0v-.113c0-.794.609-1.428 1.364-1.452Zm-.355 5.945a.75.75 0 1 0-1.5.058l.347 9a.75.75 0 1 0 1.499-.058l-.346-9Zm5.48.058a.75.75 0 1 0-1.498-.058l-.347 9a.75.75 0 0 0 1.5.058l.345-9Z" clip-rule="evenodd" />
                                                </svg>
                                                <span>
                                                    Eliminar
                                                </span>    
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endif
                            @endforeach
                            <tr>
                            <form action="{{ route('subcategorias.store') }}" method="POST" class="inline">
                            @csrf
                            <input type="hidden" name="fk_id_categoria_padre" value="{{ $cat->id_categoria }}">
                                <td class="w-2/12 px-4 py-2">
                                    <input type="text" name="nombre" placeholder="Nombre" class="w-full p-2 rounded-md">
                                </td>
                                <td class="w-9/12 px-4 py-2">
                                    <input type="text" name="descripcion" placeholder="Descripción" class="w-full p-2 rounded-md">
                                </td>
                                <td class="w-1/12 px-4 py-2">
                                    <button type="submit" class="bg-slate-100 hover:bg-green-500 text-green-500 hover:text-slate-100 font-bold py-2 px-4 rounded flex justify-center items-center space-x-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                                            <path fill-rule="evenodd" d="M12 3.75a.75.75 0 0 1 .75.75v6.75h6.75a.75.75 0 0 1 0 1.5h-6.75v6.75a.75.75 0 0 1-1.5 0v-6.75H4.5a.75.75 0 0 1 0-1.5h6.75V4.5a.75.75 0 0 1 .75-.75Z" clip-rule="evenodd" />
                                        </svg>
                                        <span>
                                            Agregar
                                        </span>
                                    </button>
                                </td>
                            </form>                     
                            </tr>
                            </tbody>
                        </table>
                    </div>                      
                </div>
                @endforeach
                <div class="flex-1 bg-slate-100 p-10 space-y-4 rounded-md shadow-md">
                    <h2 class="text-xl font-bold text-center">Crear Nueva Categoría</h2>

                    <form action="{{ route('categorias.store') }}" method="POST" class="space-y-4">
                        @csrf

                        <!-- Campo para el nombre de la categoría -->
                        <input type="text" id="nombre" name="nombre" placeholder="Nombre de la categoría" class="w-full p-2 border border-gray-300 rounded-md">
                        
                        <!-- Campo para la descripción de la categoría -->
                        <input type="text" id="descripcion" name="descripcion" placeholder="Descripción de la categoría" class="w-full p-2 border border-gray-300 rounded-md">
                        

                        <!-- Botón para crear la categoría -->
                        <button type="submit" class="w-full p-2 bg-slate-500 hover:bg-slate-800 font-bold text-slate-50 hover:text-teal-400 rounded-lg flex justify-center items-center space-x-2">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                                <path fill-rule="evenodd" d="M12 3.75a.75.75 0 0 1 .75.75v6.75h6.75a.75.75 0 0 1 0 1.5h-6.75v6.75a.75.75 0 0 1-1.5 0v-6.75H4.5a.75.75 0 0 1 0-1.5h6.75V4.5a.75.75 0 0 1 .75-.75Z" clip-rule="evenodd" />
                            </svg>
                            <span>
                                Agregar categoría
                            </span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>

        function toggleTable(catId) {
            const tableContainer = document.getElementById('table-' + catId);
            const btnIcon = document.getElementById('btnIcon-' + catId);

            // Cambiar visibilidad
            if (tableContainer.classList.contains('hidden')) {
                tableContainer.classList.remove('hidden');
                btnIcon.innerHTML =`
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                        <path fill-rule="evenodd" d="M11.47 7.72a.75.75 0 0 1 1.06 0l7.5 7.5a.75.75 0 1 1-1.06 1.06L12 9.31l-6.97 6.97a.75.75 0 0 1-1.06-1.06l7.5-7.5Z" clip-rule="evenodd" />
                    </svg>`;
            } else {
                tableContainer.classList.add('hidden');
                btnIcon.innerHTML =`
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                        <path fill-rule="evenodd" d="M12.53 16.28a.75.75 0 0 1-1.06 0l-7.5-7.5a.75.75 0 0 1 1.06-1.06L12 14.69l6.97-6.97a.75.75 0 1 1 1.06 1.06l-7.5 7.5Z" clip-rule="evenodd" />
                    </svg>`;
            }
        }

    </script>
@endpush