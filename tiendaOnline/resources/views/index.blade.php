<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Inicio - Computer Warehouse')</title>
    @vite('resources/css/app.css')
    
</head>
<body  class="bg-slate-50">
    <header class="fixed w-full top-0 bg-slate-300 h-20 z-10">
        <div class="flex items-center justify-between bg-slate-300 h-20 max-w-screen-2xl mx-auto md:px-0 lg:px-0 lg:mx0">
            <div class="flex items-center space-x-2 sm:space-x-4 xl:space-x-8 h-20 pl-4 pr-2 sm:pr-4 py-2 mr-auto">
                <a href="/">
                    <img src="{{ asset('images/Isotipo.svg') }}" alt="Logo de la tienda" class="h-12 w-12 py-2 object-contain sm:hidden min-w-[48px] min-h-[48px]">
                    <img src="{{ asset('images/Isotipo.svg') }}" alt="Logo de la tienda" class="h-20 py-2 object-contain hidden sm:block lg:hidden">
                    <img src="{{ asset('images/Imagotipo.svg') }}" alt="Logo de la tienda" class="h-20 py-2 object-contain hidden lg:block">
                </a>
                <livewire:components.modal-categorias />
            </div>
            <div class="w-1/2 sm:w-0 sm:flex-grow lg:mx-4">
                <form action="{{ route('productos.search') }}" method="POST" class="flex w-full max-w-xs sm:max-w-md lg:max-w-2xl mx-auto">
                    @csrf
                    <input type="search" name="query" class="w-full sm:w-0 sm:flex-grow p-2 rounded-l-lg focus:border-4 focus:border-teal-500 focus:outline-none bg-slate-50 text-slate-500 text-sm sm:text-base xl:text-xl" placeholder="Busque un producto..." required>
                    <button type="submit" class="bg-slate-50 text-white p-2 rounded-r-lg lg:text-2xl">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5 sm:size-6 text-slate-500 hover:scale-125">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                    </button>
                </form>
            </div>
            <div class="flex items-center space-x-2 sm:space-x-4 xl:space-x-8 ml-auto pl-4 pr-2 sm:pr-4">
                @if(Auth::check())
                    <!-- Si está logueado -->
                    <livewire:components.dropdown-menu-user />
                @else

                    <!-- Si no está logueado -->
                    <a href="{{ route('login') }}" class="flex items-center space-x-0 lg:space-x-1 bg-slate-300 text-slate-500 hover:text-teal-400 rounded-lg lg:text-xl xl:text-2xl">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 mr-2 scale-125 md:scale-100">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                        <span class="hidden md:block">Mi cuenta</span>
                    </a>
                @endif
                <livewire:components.modal-carrito/>
            </div>
        </div>
    </header>
    
    <nav class="bg-slate-500 h-auto mt-20">
        <div class="h-full w-full py-4">
            <livewire:components.carousel />
        </div>
    </nav>
    <main class="bg-slate-50">
        <div class="bg-slate-300 max-w-screen-2xl mx-auto h-fit pb-10" style="min-height: calc(100vh - 5rem - 3.5rem);">
            @yield('contenido')
        </div>
    </main>
    <footer class="bg-slate-700 text-slate-50">
    <!-- Primer footer: Información general -->
    <div class="max-w-screen-2xl mx-auto py-8 px-4 md:px-8">
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-20">
            <div>
                <h3 class="text-2xl font-semibold mb-4">Políticas</h3>
                <ul class="text-lg space-y-2 text-slate-300">
                    <li><a href="/privacidad" class="hover:underline">Privacidad</a></li>
                    <li><a href="/cookies" class="hover:underline">Cookies</a></li>
                    <li><a href="/devoluciones" class="hover:underline">Devoluciones</a></li>
                </ul>
            </div>
            <div>
                <h3 class="text-2xl font-semibold mb-4">Sobre Nosotros</h3>
                <p class="text-lg text-slate-300">
                    Computer Warehouse es tu lugar para encontrar los mejores productos al mejor precio.
                </p>
            </div>
            <div>
                <h3 class="text-2xl font-semibold mb-4">Contacto</h3>
                <ul class="text-lg space-y-2 text-slate-300">
                    <li>Email: <a href="mailto:soporte@tiendaonline.com" class="hover:underline">soporte@computerwarehouse.com</a></li>
                    <li>Teléfono: +34 687 306 475</li>
                    <li>Dirección: Rúa de Polonia 37, Santiago de Compostela</li>
                </ul>
            </div>
        </div>
    </div>
</footer>
<footer class="bg-slate-900 text-slate-50 text-sm">
    <div class="max-w-screen-2xl mx-auto py-4 px-4 text-center">
        &copy; {{ date('Y') }} Computer Warehouse. Todos los derechos reservados.
    </div>
</footer>


    @vite('resources/js/app.js')

    @stack('scripts')
</body>
</html>
