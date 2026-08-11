<div>
    <!-- Botón para abrir el modal -->
    <button wire:click="openModalCategorias" class="flex items-center bg-slate-300 text-slate-500 hover:text-teal-400 rounded-lg ml-auto lg:text-xl xl:text-2xl">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 mr-2 scale-125 md:scale-100">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
        </svg>
        <span class="hidden md:block">
            Categorías
        </span>
    </button>

    <!-- Modal -->
    <div x-data="{ open: @entangle('isOpen') }" 
        x-show="open" 
        @click.away="open = false" 
        @keydown.escape.window="open = false"
        x-init="$watch('open', value => { 
            if (value) {
                document.body.style.overflow = 'hidden';  <!-- Desactiva el scroll cuando el modal está abierto -->
            } else {
                document.body.style.overflow = '';  <!-- Restaura el scroll cuando el modal está cerrado -->
            }
        })"
        class="fixed inset-0 flex items-start justify-start bg-black bg-opacity-50">
        
        <div class="bg-slate-50 w-80 h-full shadow-lg">
            <div class="bg-slate-300 text-slate-500 p-4 border-b-1 flex justify-between items-center">
                <span class="text-xl font-semibold mb-0">Categorías</span>
                <button @click="open = false" class="hover:text-teal-400">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            
            <ul id="listaCategorias" class="overflow-y-auto">
                @foreach($categorias as $categoria)
                    @if($categoria->subcategorias->isNotEmpty()) <!-- Solo categorías con subcategorías -->
                        <a href="javascript:void(0)" class="text-slate-500 hover:text-slate-50">
                            <li>
                                <div class="text-xl py-4 px-4 hover:bg-slate-500 flex justify-between items-center" 
                                    @click.prevent="document.getElementById('subcategorias-{{ $categoria->id_categoria }}').classList.toggle('hidden')">
                                    {{ $categoria->nombre }}
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                                    </svg>
                                </div>
                                <ul id="subcategorias-{{ $categoria->id_categoria }}" class="hidden">
                                    @foreach($categoria->subcategorias as $subcategoria)
                                    <a href="/categoria/{{ $subcategoria->id_categoria }}" class="text-gray-700 hover:text-slate-50">
                                        <li class="text-xl py-2 px-8 hover:bg-slate-500">
                                            {{ $subcategoria->nombre }}
                                        </li>
                                    </a>
                                    @endforeach
                                </ul>
                            </li>
                        </a>
                    @endif
                @endforeach
            </ul>
        </div>
    </div>

</div>

