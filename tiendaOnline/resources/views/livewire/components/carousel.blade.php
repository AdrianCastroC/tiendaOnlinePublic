<div class="max-w-screen-2xl mx-auto relative flex flex-col items-center">
    <!-- Carrusel -->
    <div class="w-full overflow-hidden">
        <div class="flex transition-transform duration-700"
             style="transform: translateX(-{{ $currentIndex * (100 / 3) }}%)">
            @foreach ($promociones as $index => $promocion)
                <div class="flex-shrink-0 w-1/3 px-1">
                    <div class="bg-slate-300 rounded-lg w-full h-full">
                        <a href="{{ route('promocion.showProductos', $promocion->nombre) }}">
                            <img src="{{ asset($promocion['url_banner']) }}" alt="{{ $promocion['nombre'] }}" class="object-cover w-full h-full rounded-lg">
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Controles: Indicadores -->
    @if ($totalPromociones > 3)
        <div class="flex justify-center space-x-2 mt-4">
            @foreach ($promociones as $index => $promocion)
                <!-- Ocultamos los dos últimos botones -->
                @if ($index < $totalPromociones - 2)
                    <button wire:click="goTo({{ $index }})"
                        class="w-3 h-3 rounded-full {{ $currentIndex === $index ? 'bg-slate-300' : 'bg-slate-700' }}"></button>
                @endif
            @endforeach
        </div>
    @endif
</div>

<script>
    // Movimiento automático cada 5 segundos, solo si hay más de 3 banners
    @if ($totalPromociones > 3)
        setInterval(function () {
            @this.call('autoMove');  // Llamada a Livewire para cambiar el índice
        }, 5000);
    @endif
</script>
