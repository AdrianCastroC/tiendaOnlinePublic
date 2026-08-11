@extends('dashboard')

@section('title', 'Editar producto - Computer Warehouse')

@section('contenido-dinamico')
    <div class="bg-slate-50 py-10 px-20 space-y-4 rounded-md shadow-md">
        <!-- Botón para regresar a la vista de productos -->
        <div class="mb-4">
            <a href="{{ route('dashboard.productos') }}">
                <button class="text-blue-500 hover:text-slate-50 hover:bg-blue-500 p-2 rounded flex justify-center items-center space-x-2">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                        <path fill-rule="evenodd" d="M7.5 3.75A1.5 1.5 0 0 0 6 5.25v13.5a1.5 1.5 0 0 0 1.5 1.5h6a1.5 1.5 0 0 0 1.5-1.5V15a.75.75 0 0 1 1.5 0v3.75a3 3 0 0 1-3 3h-6a3 3 0 0 1-3-3V5.25a3 3 0 0 1 3-3h6a3 3 0 0 1 3 3V9A.75.75 0 0 1 15 9V5.25a1.5 1.5 0 0 0-1.5-1.5h-6Zm5.03 4.72a.75.75 0 0 1 0 1.06l-1.72 1.72h10.94a.75.75 0 0 1 0 1.5H10.81l1.72 1.72a.75.75 0 1 1-1.06 1.06l-3-3a.75.75 0 0 1 0-1.06l3-3a.75.75 0 0 1 1.06 0Z" clip-rule="evenodd" />
                    </svg>
                    <span>
                        Volver
                    </span>
                </button>
            </a>
        </div>
        <h2 class="text-3xl text-center">Editar Producto</h2>
        <form action="{{ route('producto.update', $producto->id_producto) }}" method="POST" class="space-y-4" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div  class="flex flex-row space-x-20 pt-10">
                <div class="flex-1 flex-col space-y-4">
                    <div>
                        <input type="text" name="nombre" id="nombre" class="w-full p-2 border border-gray-300 rounded-md" value="{{$producto->nombre}}">
                    </div>
                    <div>
                        <input type="number" name="precio" id="precio" class="w-full p-2 border border-gray-300 rounded-md" value="{{$producto->precio}}">
                    </div>
                    <div>
                        <input type="number" name="stock" id="stock" class="w-full p-2 border border-gray-300 rounded-md" value="{{$producto->stock}}">
                    </div>          
                    <div>
                        <select name="categoria" id="categoria" class="w-full p-2 border border-gray-300 rounded-md">
                            <option value="">Selecciona una categoría</option>
                            @foreach($categorias as $categoria)
                                <option value="{{ $categoria->id_categoria }}" 
                                    {{ isset($categoriaProducto) && $categoriaProducto->id_categoria == $categoria->id_categoria ? 'selected' : '' }}>
                                    {{ $categoria->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <select name="subcategoria" id="subcategoria" class="w-full p-2 border border-gray-300 rounded-md"> 
                            <option value="">Selecciona una subcategoría</option>
                            @foreach($subcategorias as $subcategoria)
                                <option value="{{ $subcategoria->id_categoria }}" 
                                    {{ $subcategoriaProducto && $subcategoriaProducto->id_categoria == $subcategoria->id_categoria ? 'selected' : '' }}>
                                    {{ $subcategoria->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <textarea name="descripcion" id="descripcion" class="w-full p-2 border border-gray-300 rounded-md" placeholder="Descripción del producto"></textarea>
                    </div>
                </div>
                <div class="flex-1 flex-col space-y-2">
                    <div>
                        <label for="img1">Imagen portada</label>
                    </div>
                    <div>
                        @if ($producto->img1)
                        <img src="{{ asset($producto->img1) }}" alt="Imagen portada actual" class="mt-2 w-32 rounded-md shadow-md mb-2">
                        @endif
                        <input type="file" name="img1" id="img1" class="w-full p-2 border border-gray-300 rounded-md">
                    </div>
                    <div class="pt-4">
                        <label>Imagenes adicionales (Maximo 4)</label>
                    </div>
                    <div class="flex mb-2 space-x-2">
                        @if ($producto->img2)
                        <img src="{{ asset($producto->img2) }}" alt="Imagen" class="mt-2 w-32 rounded-md shadow-md">
                        @endif
                        @if ($producto->img3)
                        <img src="{{ asset($producto->img3) }}" alt="Imagen" class="mt-2 w-32 rounded-md shadow-md">
                        @endif
                        @if ($producto->img4)
                        <img src="{{ asset($producto->img4) }}" alt="Imagen" class="mt-2 w-32 rounded-md shadow-md">
                        @endif
                        @if ($producto->img5)
                        <img src="{{ asset($producto->img5) }}" alt="Imagen" class="mt-2 w-32 rounded-md shadow-md">
                        @endif
                    </div>
                    <div>
                        <input type="file" name="imagenes[]" id="img2" class="w-full p-2 border border-gray-300 rounded-md" multiple>
                    </div>
                </div>
            </div>

            <!-- Tabla para mostrar las características -->
            <div id="caracteristicas-table">
                <table class="w-full table-auto">
                    <thead>
                        <tr>
                            <th class="px-4 py-2 text-left">Característica</th>
                            <th class="px-4 py-2 text-left">Descripción</th>
                            <th class="px-4 py-2 text-left">Valor</th>
                        </tr>
                    </thead>
                    <tbody id="caracteristicas-body">
                        <!-- Las características se agregarán aquí dinámicamente -->
                    </tbody>
                </table>
            </div>

            <div class="flex flex-row">                
                <button type="submit" class="w-full p-2 bg-slate-500 hover:bg-slate-800 font-bold text-slate-50 hover:text-teal-400 rounded-lg flex justify-center items-center space-x-2">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                        <path fill-rule="evenodd" d="M12 3.75a.75.75 0 0 1 .75.75v6.75h6.75a.75.75 0 0 1 0 1.5h-6.75v6.75a.75.75 0 0 1-1.5 0v-6.75H4.5a.75.75 0 0 1 0-1.5h6.75V4.5a.75.75 0 0 1 .75-.75Z" clip-rule="evenodd" />
                    </svg>
                    <span>
                        Actualizar producto
                    </span>
                </button>
            </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const categoriaSelect = document.getElementById('categoria');
        const subcategoriaSelect = document.getElementById('subcategoria');
        const caracteristicasBody = document.getElementById('caracteristicas-body');

        // Obtener los datos pasados desde Laravel
        const subcategorias = @json($subcategorias); // Subcategorías
        const categorias = @json($categorias); // Categorías principales
        const caracteristicas = @json($caracteristicas); // Características
        const subcategoriaProducto = @json($subcategoriaProducto); // Subcategoría asignada al producto
        const categoriaProducto = @json($categoriaProducto); // Categoría padre asignada al producto

        // Función para cargar las subcategorías asociadas a una categoría
        function cargarSubcategorias(categoriaId) {
            // Limpiar las opciones actuales del select de subcategoría
            subcategoriaSelect.innerHTML = '<option value="">Selecciona una subcategoría</option>';

            if (categoriaId) {
                // Filtrar las subcategorías para la categoría seleccionada
                const subcategoriasFiltradas = subcategorias.filter(
                    subcategoria => subcategoria.fk_id_categoria_padre == categoriaId
                );

                // Llenar el select con las subcategorías correspondientes
                subcategoriasFiltradas.forEach(subcategoria => {
                    const option = document.createElement('option');
                    option.value = subcategoria.id_categoria;
                    option.textContent = subcategoria.nombre;
                    subcategoriaSelect.appendChild(option);
                });

                // Habilitar o deshabilitar el select según haya subcategorías
                subcategoriaSelect.disabled = subcategoriasFiltradas.length === 0;

                // Si hay una subcategoría preseleccionada, seleccionarla
                if (subcategoriaProducto) {
                    subcategoriaSelect.value = subcategoriaProducto.id_categoria;
                    cargarCaracteristicas(subcategoriaProducto.id_categoria); // Cargar características de la subcategoría seleccionada
                }
            } else {
                subcategoriaSelect.disabled = true;
            }
        }

        // Función para cargar las características asociadas a una subcategoría
        function cargarCaracteristicas(subcategoriaId) {
            caracteristicasBody.innerHTML = ''; // Limpiar las características anteriores

            if (subcategoriaId) {
                // Filtrar las características para la subcategoría seleccionada
                const caracteristicasFiltradas = caracteristicas.filter(
                    caracteristica => caracteristica.fk_id_categoria == subcategoriaId
                );

                // Llenar la tabla con las características
                caracteristicasFiltradas.forEach(caracteristica => {
                    const tr = document.createElement('tr');

                    const tdCaracteristica = document.createElement('td');
                    tdCaracteristica.classList.add('px-4', 'py-2');
                    tdCaracteristica.textContent = caracteristica.nombre;

                    const tdDescripcion = document.createElement('td');
                    tdDescripcion.classList.add('px-4', 'py-2');
                    tdDescripcion.textContent = caracteristica.descripcion;

                    const tdValor = document.createElement('td');
                    tdValor.classList.add('px-4', 'py-2');
                    const input = document.createElement('input');
                    input.type = 'text';
                    input.name = `caracteristicas[${caracteristica.id_caracteristica}]`; // Asignar el nombre dinámicamente
                    input.classList.add('w-full', 'p-2', 'border', 'border-gray-300', 'rounded-md');
                    tdValor.appendChild(input);

                    tr.appendChild(tdCaracteristica);
                    tr.appendChild(tdDescripcion);
                    tr.appendChild(tdValor);

                    caracteristicasBody.appendChild(tr);
                });
            }
        }

        // Configurar la categoría y subcategoría actuales si existen
        if (categoriaProducto) {
            categoriaSelect.value = categoriaProducto.id_categoria;
            cargarSubcategorias(categoriaProducto.id_categoria); // Cargar las subcategorías de la categoría asignada
        }

        // Evento de cambio para actualizar las subcategorías cuando se selecciona otra categoría
        categoriaSelect.addEventListener('change', function() {
            cargarSubcategorias(this.value);
            subcategoriaSelect.value = ""; // Resetear la subcategoría seleccionada
            caracteristicasBody.innerHTML = ""; // Limpiar las características
        });

        // Evento de cambio para actualizar las características cuando se selecciona otra subcategoría
        subcategoriaSelect.addEventListener('change', function() {
            cargarCaracteristicas(this.value);
        });

        // Disparar el evento 'change' para inicializar al cargar la página
        categoriaSelect.dispatchEvent(new Event('change'));
    });
</script>








@endpush