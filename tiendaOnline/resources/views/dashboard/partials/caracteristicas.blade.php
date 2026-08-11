@extends('dashboard')

@section('title', 'Características - Computer Warehouse')

@section('contenido-dinamico')

    <div id="caracteristicas-principal">
        <div class="flex flex-row space-x-10">

            <!-- Bloque listar características -->
            <div class="flex-1 bg-slate-50 p-10 space-y-4 rounded-md shadow-md">
                <div class="flex justify-center p-4 pt-0">
                    <span class="text-center text-3xl">Listar características</span>
                </div>
                <div class="flex items-center space-x-2">
                    <label for="categoria" class="w-2/5 text-md font-medium text-gray-700 whitespace-nowrap">Categoría:</label>
                    <select id="categoria" name="categoria" class="w-3/5 p-2 border border-gray-300 rounded-md">
                        <option value="">Selecciona una categoría</option>
                        @foreach($categorias as $cat)
                            <option value="{{ $cat->id_categoria }}">
                                {{ $cat->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-center space-x-2">
                    <label for="subcategoria" class="w-2/5 text-md font-medium text-gray-700 whitespace-nowrap">Subcategoria:</label>
                    <select id="subcategoria" name="subcategoria" class="w-3/5 p-2 border border-gray-300 rounded-md" disabled>
                        <option value="">Selecciona una subcategoría</option>
                    </select>
                </div>
                <div>
                    <table class="w-full border border-gray-300 table-auto">
                        <thead>
                            <tr class="bg-slate-500 text-slate-50">
                                <th class="p-2 text-left">Nombre</th>
                                <th class="p-2 text-left">Descripción</th>
                                <th class="p-2 text-left"></th>
                            </tr>
                        </thead>
                        <tbody id="caracteristicas">
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Bloque añadir caracteristica -->
            <div class="flex-1 bg-slate-50 p-10 space-y-4 rounded-md shadow-md">
                <div class="flex justify-center p-4 pt-0">
                    <span class="text-center text-3xl">Añadir característica</span>
                </div>
                <div class="flex items-center space-x-2">
                    <label for="categoriaSubmit" class="w-2/5 text-md font-medium text-gray-700 whitespace-nowrap">Categoría:</label>
                    <select id="categoriaSubmit" name="categoriaSubmit" class="w-3/5 p-2 border border-gray-300 rounded-md">
                        <option value="">Selecciona una categoría</option>
                            @foreach($categorias as $cat)
                                <option value="{{ $cat->id_categoria }}">{{ $cat->nombre }}</option>
                            @endforeach
                    </select>
                </div>
                <div class="flex items-center space-x-2">
                    <label for="subcategoriaSubmit" class="w-2/5 text-md font-medium text-gray-700 whitespace-nowrap">Subcategoria:</label>
                    <select id="subcategoriaSubmit" name="subcategoriaSubmit" class="w-3/5 p-2 border border-gray-300 rounded-md" disabled>
                        <option value="">Selecciona una subcategoría</option>
                        @foreach($subcategorias as $subcat)
                            @if($subcat->fk_id_categoria_padre == request()->categoriaSubmit)
                                <option value="{{ $subcat->id_categoria }}">{{ $subcat->nombre }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>
                <div class="flex items-center space-x-2">
                    <label for="nombreCaracteristica" class="w-1/4 text-md font-medium text-gray-700 whitespace-nowrap">Nombre:</label>
                    <input type="text" id="nombreCaracteristica" name="nombreCaracteristica" class="w-3/4 p-2 border border-gray-300 rounded-md" placeholder="Nombre de la característica">
                </div>
                <div class="flex items-center space-x-2">
                    <label for="descripcionCaracteristica" class="w-1/4 text-md font-medium text-gray-700 whitespace-nowrap">Descripción:</label>
                    <input type="text" id="descripcionCaracteristica" name="descripcionCaracteristica" class="w-3/4 p-2 border border-gray-300 rounded-md" placeholder="Descripcion de la característica">
                </div>
                <div class="flex items-center space-x-2">
                    <button type="button" id="btnAddCaracteristica" name="btnAddCaracteristica" 
                    class="w-full p-2 bg-slate-500 hover:bg-slate-800 font-bold text-slate-50 hover:text-teal-400 rounded-lg flex justify-center items-center space-x-2"
                    onclick="addCaracteristica()">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                            <path fill-rule="evenodd" d="M12 3.75a.75.75 0 0 1 .75.75v6.75h6.75a.75.75 0 0 1 0 1.5h-6.75v6.75a.75.75 0 0 1-1.5 0v-6.75H4.5a.75.75 0 0 1 0-1.5h6.75V4.5a.75.75 0 0 1 .75-.75Z" clip-rule="evenodd" />
                        </svg>
                        <span class="text-lg">
                            Añadir característica
                        </span>
                    </button>
                </div>
            </div>

        </div>
    </div>

@endsection

@push('scripts')
    <script>

        document.addEventListener('DOMContentLoaded', function() {
            // Cuando se cambia la categoría
            document.getElementById('categoria').addEventListener('change', function() {
                const categoriaId = this.value;  // Obtén el ID de la categoría seleccionada
                const subcategoriaSelect = document.getElementById('subcategoria');

                if (categoriaId) {
                    // Hacer una solicitud AJAX para obtener las subcategorías
                    fetch(`/subcategorias/${categoriaId}`)
                        .then(response => response.json())
                        .then(data => {
                            // Limpiar el select de subcategorías
                            const subcategoriaSelect = document.getElementById('subcategoria');
                            subcategoriaSelect.innerHTML = '<option value="">Selecciona una subcategoría</option>';  // Resetea las opciones

                            // Agregar las nuevas opciones de subcategorías
                            data.forEach(subcategoria => {
                                const option = document.createElement('option');
                                option.value = subcategoria.id_categoria;
                                option.textContent = subcategoria.nombre;
                                subcategoriaSelect.appendChild(option);
                            });

                            // Habilitar el select de subcategorías
                            subcategoriaSelect.disabled = false;

                            console.log('Características cargadas');
                        })
                        .catch(error => {
                            console.error('Error al cargar las subcategorías:', error);
                        });
                } else {
                    // Si no hay categoría seleccionada, deshabilitar el select de subcategorías
                    subcategoriaSelect.innerHTML = '<option value="">Selecciona una subcategoría</option>';
                    subcategoriaSelect.disabled = true;
                }
            });

            // Cuando se cambia la subcategoría
            document.getElementById('subcategoria').addEventListener('change', function() {
                const subcategoriaId = this.value;
                const tableBody = document.getElementById('caracteristicas');

                // Si no se selecciona ninguna subcategoría, limpiar la tabla y salir
                if (!subcategoriaId) {
                    tableBody.innerHTML = '<tr><td colspan="3">Selecciona una subcategoría para ver sus características</td></tr>';
                    return;
                }

                fetch(`/caracteristicas/${subcategoriaId}`)
                    .then(response => response.json())
                    .then(data => {
                        // Limpiar el contenido actual de la tabla
                        tableBody.innerHTML = '';

                        // Si no hay características, mostrar un mensaje
                        if (data.length === 0) {
                            tableBody.innerHTML = '<tr><td colspan="3">No hay características disponibles para esta subcategoría</td></tr>';
                            return;
                        }

                        // Agregar las filas de características a la tabla
                        data.forEach(caracteristica => {
                            const row = document.createElement('tr');
                            row.setAttribute('data-id', caracteristica.id_caracteristica);
                            row.innerHTML = `
                                <td class="p-2">${caracteristica.nombre}</td>
                                <td class="p-2">${caracteristica.descripcion}</td>
                                <td class="p-2">
                                    <button class="p-2 hover:bg-red-500 text-slate-500 hover:text-slate-50 rounded-lg" onclick="eliminarCaracteristica(${caracteristica.id_caracteristica})">
                                        <div class="flex justify-center items-center space-x-2">    
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                                                <path fill-rule="evenodd" d="M16.5 4.478v.227a48.816 48.816 0 0 1 3.878.512.75.75 0 1 1-.256 1.478l-.209-.035-1.005 13.07a3 3 0 0 1-2.991 2.77H8.084a3 3 0 0 1-2.991-2.77L4.087 6.66l-.209.035a.75.75 0 0 1-.256-1.478A48.567 48.567 0 0 1 7.5 4.705v-.227c0-1.564 1.213-2.9 2.816-2.951a52.662 52.662 0 0 1 3.369 0c1.603.051 2.815 1.387 2.815 2.951Zm-6.136-1.452a51.196 51.196 0 0 1 3.273 0C14.39 3.05 15 3.684 15 4.478v.113a49.488 49.488 0 0 0-6 0v-.113c0-.794.609-1.428 1.364-1.452Zm-.355 5.945a.75.75 0 1 0-1.5.058l.347 9a.75.75 0 1 0 1.499-.058l-.346-9Zm5.48.058a.75.75 0 1 0-1.498-.058l-.347 9a.75.75 0 0 0 1.5.058l.345-9Z" clip-rule="evenodd" />
                                            </svg>
                                            <span>Eliminar</span>
                                        </div>
                                    </button>
                                </td>
                            `;
                            tableBody.appendChild(row);
                        });
                    })
                    .catch(error => console.error('Error al cargar las características:', error));
            });

            // Cuando se cambia la categoría para añadir una característica
            document.getElementById('categoriaSubmit').addEventListener('change', function() {
                const categoriaId = this.value;  // Obtén el ID de la categoría seleccionada
                const subcategoriaSubmitSelect = document.getElementById('subcategoriaSubmit');

                // Si se seleccionó una categoría válida
                if (categoriaId) {
                    // Hacer una solicitud AJAX para obtener las subcategorías usando la nueva ruta
                    fetch(`/subcategorias/${categoriaId}`)
                        .then(response => response.json())
                        .then(data => {
                            // Limpiar el select de subcategorías
                            subcategoriaSubmitSelect.innerHTML = '<option value="">Selecciona una subcategoría</option>';  // Resetea las opciones

                            // Agregar las nuevas opciones de subcategorías
                            data.forEach(subcategoria => {
                                const option = document.createElement('option');
                                option.value = subcategoria.id_categoria;
                                option.textContent = subcategoria.nombre;
                                subcategoriaSubmitSelect.appendChild(option);
                            });

                            // Habilitar el select de subcategorías
                            subcategoriaSubmitSelect.disabled = false;
                        })
                        .catch(error => {
                            console.error('Error al cargar las subcategorías:', error);
                        });
                } else {
                    // Si no hay categoría seleccionada, deshabilitar el select de subcategorías
                    subcategoriaSubmitSelect.innerHTML = '<option value="">Selecciona una subcategoría</option>';
                    subcategoriaSubmitSelect.disabled = true;
                }
            });
        });

        // Función para eliminar una característica
        function eliminarCaracteristica(id) {
            if (confirm("¿Estás seguro de que deseas eliminar esta característica?")) {
                fetch(`/caracteristica/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}', // Necesario para Laravel
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('No se pudo eliminar la característica');
                    }
                    return response.status === 204 ? null : response.json();
                })
                .then(() => {
                    // Remover la fila de la tabla al eliminar exitosamente
                    document.querySelector(`#caracteristicas tr[data-id="${id}"]`).remove();
                    alert("Característica eliminada con éxito");
                })
                .catch(error => {
                    console.error('Error al eliminar la característica:', error);
                    alert("Hubo un error al intentar eliminar la característica");
                });
            }
        }

        // Función para añadir una nueva característica
        function addCaracteristica() {
            const subcategoriaId = document.getElementById('subcategoriaSubmit').value;
            const nombre = document.getElementById('nombreCaracteristica').value;
            const descripcion = document.getElementById('descripcionCaracteristica').value;

            // Validar que los campos requeridos no estén vacíos
            if (!subcategoriaId || !nombre) {
                alert("Por favor, completa todos los campos requeridos.");
                return;
            }

            // Realizar la solicitud POST
            fetch('/caracteristicas', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}' // Necesario para Laravel
                },
                body: JSON.stringify({
                    subcategoriaSubmit: subcategoriaId,
                    nombreCaracteristica: nombre,
                    descripcionCaracteristica: descripcion
                })
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Error al añadir la característica');
                }
                return response.json();
            })
            .then(data => {
                alert(data.message);

                // Limpiar los campos después de añadir
                document.getElementById('subcategoriaSubmit').value = "";
                document.getElementById('nombreCaracteristica').value = "";
                document.getElementById('descripcionCaracteristica').value = "";

                // Opcional: recargar o actualizar la lista de características si es necesario
                document.getElementById('subcategoria').dispatchEvent(new Event('change'));
            })
            .catch(error => {
                console.error('Error al añadir la característica:', error);
                alert("Hubo un error al intentar añadir la característica");
            });
        }


    </script>
@endpush