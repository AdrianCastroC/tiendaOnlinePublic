<!-- resources/views/components/caracteristicas-dashboard.blade.php -->
<div id="caracteristicas-principal">
    <div class="flex flex-row space-x-10">

        <!-- Bloque listar características -->
        <div class="flex-1 bg-slate-50 p-10 space-y-4 rounded-md shadow-md">
            <div class="flex justify-center p-4 pt-0">
                <span class="text-center text-3xl">Listar características</span>
            </div>
            <div class="flex items-center space-x-2">
                <label for="categoria" class="w-1/2 text-md font-medium text-gray-700 whitespace-nowrap">Categoría:</label>
                <select id="categoria" name="categoria" class="w-1/2 p-2 border border-gray-300 rounded-md">
                    <option value="">Selecciona una categoría</option>
                        @foreach($categorias as $cat)
                            <option class="bg-gray-200 hover:bg-gray-300" value="{{ $cat->id_categoria }}">{{ $cat->nombre }}</option>
                        @endforeach
                </select>
            </div>
            <div class="flex items-center space-x-2">
                <label for="subcategoria" class="w-1/2 text-md font-medium text-gray-700 whitespace-nowrap">Subcategoria:</label>
                <select id="subcategoria" name="subcategoria" class="w-1/2 p-2 border border-gray-300 rounded-md" disabled>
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
                <label for="categoriaSubmit" class="w-1/2 text-md font-medium text-gray-700 whitespace-nowrap">Categoría:</label>
                <select id="categoriaSubmit" name="categoriaSubmit" class="w-1/2 p-2 border border-gray-300 rounded-md">
                    <option value="">Selecciona una categoría</option>
                        @foreach($categorias as $cat)
                            <option value="{{ $cat->id_categoria }}">{{ $cat->nombre }}</option>
                        @endforeach
                </select>
            </div>
            <div class="flex items-center space-x-2">
                <label for="subcategoriaSubmit" class="w-1/2 text-md font-medium text-gray-700 whitespace-nowrap">Subcategoria:</label>
                <select id="subcategoriaSubmit" name="subcategoriaSubmit" class="w-1/2 p-2 border border-gray-300 rounded-md" disabled>
                    <option value="">Selecciona una subcategoría</option>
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
                        <path fill-rule="evenodd" d="M11.47 2.47a.75.75 0 0 1 1.06 0l4.5 4.5a.75.75 0 0 1-1.06 1.06l-3.22-3.22V16.5a.75.75 0 0 1-1.5 0V4.81L8.03 8.03a.75.75 0 0 1-1.06-1.06l4.5-4.5ZM3 15.75a.75.75 0 0 1 .75.75v2.25a1.5 1.5 0 0 0 1.5 1.5h13.5a1.5 1.5 0 0 0 1.5-1.5V16.5a.75.75 0 0 1 1.5 0v2.25a3 3 0 0 1-3 3H5.25a3 3 0 0 1-3-3V16.5a.75.75 0 0 1 .75-.75Z" clip-rule="evenodd" />
                    </svg>
                    <span class="text-lg">
                        Añadir característica
                    </span>
                </button>
            </div>
        </div>

    </div>
</div>
