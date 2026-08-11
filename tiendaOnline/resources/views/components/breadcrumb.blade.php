{{-- ================= DESKTOP ================= --}}
<div class="hidden sm:block max-w-screen-2xl mx-auto px-4 pt-4">
    <nav class="text-sm md:text-lg text-slate-500">
        <ol class="flex items-center space-x-2">

            {{-- Inicio --}}
            <li>
                <a href="{{ route('productos.index') }}"
                class="hover:text-teal-500 font-semibold transition">
                    Inicio
                </a>
            </li>

            {{-- Si hay categoría --}}
            @if($categoria)

                {{-- Padre --}}
                @if($categoria->categoriaPadre)
                    <li>›</li>
                    <li>
                        <a href="{{ route('categoria.showIndex', $categoria->categoriaPadre->id_categoria) }}"
                        class="hover:text-teal-500 font-semibold transition">
                            {{ $categoria->categoriaPadre->nombre }}
                        </a>
                    </li>
                @endif

                {{-- Categoría actual --}}
                <li>›</li>
                <li>
                    <a href="{{ route('categoria.showIndex', $categoria->id_categoria) }}"
                    class="hover:text-teal-500 font-semibold transition">
                        {{ $categoria->nombre }}
                    </a>
                </li>
            @endif

            {{-- Producto (si existe) --}}
            @if($producto)
                <li>›</li>
                <li class="text-slate-700 font-bold truncate max-w-[250px]">
                    {{ $producto->nombre }}
                </li>
            @endif

        </ol>
    </nav>
</div>


{{-- ================= MÓVIL ================= --}}
<div class="block sm:hidden px-4 pt-4">

    {{-- En producto → volver a categoría --}}
    @if($producto && $categoria)
        <a href="{{ route('categoria.showIndex', $categoria->id_categoria) }}"
        class="flex items-center text-slate-600 font-semibold">
            <span class="mr-2 text-lg">‹</span>
            {{ $categoria->nombre }}
        </a>

    {{-- En subcategoría → volver a padre --}}
    @elseif($categoria && $categoria->categoriaPadre)
        <a href="{{ route('categoria.showIndex', $categoria->categoriaPadre->id_categoria) }}"
        class="flex items-center text-slate-600 font-semibold">
            <span class="mr-2 text-lg">‹</span>
            {{ $categoria->categoriaPadre->nombre }}
        </a>
    @endif

</div>