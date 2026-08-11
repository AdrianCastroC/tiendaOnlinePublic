@extends('index')

@section('title', 'Pago - Computer Warehouse')
@section('contenido')
<div class="py-8">
        <div class="bg-slate-100 rounded-lg shadow-lg flex flex-col h-auto p-4 mx-8">
            <div class="flex flex-col justify-center px-4 py-4 space-y-2">
                <span class="text-center text-3xl font-bold uppercase tracking-wide text-slate-600">Métodos de pago</span>
                <span class="text-center text-lg font-medium text-slate-600">Seleccione método de pago</span>
            </div>
            @if(count($lineasCarrito) > 0)
                <form action="{{ route('procesarPago') }}" method="POST">
                    @csrf
                    <div class="flex flex-row space-x-4">
                        <div class="flex basis-4/6">
                            <div class="flex-col w-full">
                                <div class="space-y-4">
                                    <!-- Tarjeta de crédito / débito -->
                                    <div class="bg-white rounded-lg shadow-lg flex flex-col p-4">
                                        <div class="flex items-center">
                                            <!-- Botón de radio para tarjeta -->
                                            <input type="radio" id="tarjeta" name="metodo_pago" value="tarjeta" class="mr-4" onclick="toggleFields('tarjeta')" checked>
                                            <div class="flex-row justify-center font-bold text-2xl text-slate-600 w-full text-center">
                                                <span>Tarjeta de crédito / débito</span>
                                            </div>
                                            <div class="flex space-x-4">
                                                <svg xmlns="http://www.w3.org/2000/svg" height="29" viewBox="0 0 1000 324.68"><path fill="#1434cb" d="m651.19.5c-70.93,0-134.32,36.77-134.32,104.69,0,77.9,112.42,83.28,112.42,122.42,0,16.48-18.88,31.23-51.14,31.23-45.77,0-79.98-20.61-79.98-20.61l-14.64,68.55s39.41,17.41,91.73,17.41c77.55,0,138.58-38.57,138.58-107.66,0-82.32-112.89-87.54-112.89-123.86,0-12.91,15.5-27.05,47.66-27.05,36.29,0,65.89,14.99,65.89,14.99l14.33-66.2S696.61.5,651.18.5h0ZM2.22,5.5L.5,15.49s29.84,5.46,56.72,16.36c34.61,12.49,37.07,19.77,42.9,42.35l63.51,244.83h85.14L379.93,5.5h-84.94l-84.28,213.17-34.39-180.7c-3.15-20.68-19.13-32.48-38.68-32.48,0,0-135.41,0-135.41,0Zm411.87,0l-66.63,313.53h81L494.85,5.5h-80.76Zm451.76,0c-19.53,0-29.88,10.46-37.47,28.73l-118.67,284.8h84.94l16.43-47.47h103.48l9.99,47.47h74.95L934.12,5.5h-68.27Zm11.05,84.71l25.18,117.65h-67.45l42.28-117.65h0Z"/></svg>
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 618" height="29" class="w-auto h-7 object-contain"><path fill="#EB001B" d="m308,0a309,309 0 1,0 2,0z"/><path fill="#F79E1B" d="m690,0a309,309 0 1,0 2,0z"/><path fill="#FF5F00" d="m500,66a309,309 0 0,0 0,486 309,309 0 0,0 0-486"/></svg>
                                            </div>
                                        </div>    

                                        <!-- Campos de tarjeta que se muestran cuando 'tarjeta' está seleccionado -->
                                        <div id="tarjeta-fields" class="flex-col space-y-4 mt-4 mb-4">
                                            <div class="flex">
                                                <div class="w-full">
                                                    <label for="numberCard" class="text-slate-500 font-medium pl-2">Número de la tarjeta</label>
                                                    <input type="text" name="numberCard" id="numberCard" class="w-full p-2 border text-slate-500 font-bold border-slate-100 bg-slate-100 rounded" placeholder="Número de la tarjeta">
                                                </div>
                                            </div>
                                            <div class="flex space-x-4">
                                                <div class="basis-1/2">
                                                    <label for="endData" class="text-slate-500 font-medium pl-2">Fecha de expiración</label>
                                                    <input type="text" name="endData" id="endData" class="w-full p-2 border text-slate-500 font-bold border-slate-100 bg-slate-100 rounded" placeholder="MM/AA">
                                                </div>
                                                <div class="basis-1/2">
                                                    <label for="cvv" class="text-slate-500 font-medium pl-2">Código de seguridad</label>
                                                    <input type="text" name="cvv" id="cvv" class="w-full p-2 border text-slate-500 font-bold border-slate-100 bg-slate-100 rounded" placeholder="3 dígitos">
                                                </div>
                                            </div>
                                            <div class="flex">
                                                <div class="w-full">
                                                    <label for="nameCard" class="text-slate-500 font-medium pl-2">Titular de la tarjeta</label>
                                                    <input type="text" name="nameCard" id="nameCard" class="w-full p-2 border text-slate-500 font-bold border-slate-100 bg-slate-100 rounded" placeholder="Nombre del titular de la tarjeta">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Pagar con Paypal -->
                                    <div class="bg-white rounded-lg shadow-lg flex p-4">
                                        <!-- Botón de radio para Paypal -->
                                        <input type="radio" id="paypal" name="metodo_pago" value="paypal" class="mr-4" onclick="toggleFields('paypal')">
                                        <div class="flex flex-row justify-center font-bold text-2xl text-slate-600 w-full text-center">
                                            <span>Pagar con Paypal</span>
                                        </div>
                                        <div>
                                            <svg xmlns="http://www.w3.org/2000/svg" height="29" viewBox="0 0 338.667 89.785" xmlns:v="https://vecta.io/nano"><g transform="translate(936.898 -21.779)"><path clip-path="none" d="M-828.604 39.734c-.697 0-1.289.506-1.398 1.195l-8.068 51.165a1.31 1.31 0 0 0 1.294 1.513h9.568c.696 0 1.289-.507 1.398-1.195l2.37-15.025c.108-.688.701-1.195 1.398-1.195h8.699c10.164 0 18.792-7.416 20.368-17.465 1.589-10.134-6.328-18.971-17.549-18.993zm9.301 11.422h6.96c5.73 0 7.596 3.381 7.006 7.12-.59 3.747-3.488 6.507-9.031 6.507h-7.084zm45.788 3.478c-2.416.009-5.196.504-8.317 1.804-7.159 2.984-10.597 9.151-12.057 13.647 0 0-4.647 13.717 5.852 21.253 0 0 9.737 7.255 20.698-.447l-.189 1.203a1.31 1.31 0 0 0 1.292 1.513h9.083c.697 0 1.289-.507 1.398-1.195l5.525-35.038a1.31 1.31 0 0 0-1.292-1.515h-9.083c-.697 0-1.29.507-1.398 1.195l-.297 1.886s-3.967-4.333-11.216-4.306zm.297 11.067c1.043 0 1.997.144 2.853.419 3.919 1.258 6.141 5.023 5.498 9.104-.793 5.025-4.914 8.725-10.199 8.725-1.042 0-1.996-.143-2.853-.418-3.918-1.258-6.154-5.023-5.511-9.104.793-5.025 4.927-8.727 10.212-8.727z" fill="#003087"/><path clip-path="none" d="M-697.804 39.734c-.697 0-1.289.506-1.398 1.195l-8.068 51.165a1.31 1.31 0 0 0 1.294 1.513h9.568c.696 0 1.289-.507 1.398-1.195l2.37-15.025c.108-.688.701-1.195 1.398-1.195h8.699c10.164 0 18.791-7.416 20.366-17.465 1.59-10.134-6.326-18.971-17.547-18.993zm9.301 11.422h6.96c5.73 0 7.596 3.381 7.006 7.12-.59 3.747-3.487 6.507-9.031 6.507h-7.084zm45.787 3.478c-2.416.009-5.196.504-8.317 1.804-7.159 2.984-10.597 9.151-12.057 13.647 0 0-4.645 13.717 5.854 21.253 0 0 9.735 7.255 20.697-.447l-.189 1.203a1.31 1.31 0 0 0 1.294 1.513h9.082c.697 0 1.289-.507 1.398-1.195l5.527-35.038a1.31 1.31 0 0 0-1.294-1.515h-9.083c-.697 0-1.29.507-1.398 1.195l-.297 1.886s-3.967-4.333-11.216-4.306zm.297 11.067c1.043 0 1.997.144 2.853.419 3.919 1.258 6.141 5.023 5.498 9.104-.793 5.025-4.914 8.725-10.199 8.725-1.042 0-1.996-.143-2.853-.418-3.918-1.258-6.154-5.023-5.511-9.104.793-5.025 4.927-8.727 10.212-8.727z" fill="#0070e0"/><path clip-path="none" d="M-745.92 55.859c-.72 0-1.232.703-1.012 1.388l9.958 30.901-9.004 14.562c-.437.707.071 1.62.902 1.62h10.642a1.77 1.77 0 0 0 1.513-.854l27.811-46.007c.427-.707-.083-1.611-.909-1.611h-10.641a1.77 1.77 0 0 0-1.522.869l-10.947 18.482-5.557-18.345c-.181-.597-.732-1.006-1.355-1.006z" fill="#003087"/><path clip-path="none" d="M-609.107 39.734c-.696 0-1.289.507-1.398 1.195l-8.07 51.163a1.31 1.31 0 0 0 1.294 1.515h9.568c.696 0 1.289-.507 1.398-1.195l8.068-51.165a1.31 1.31 0 0 0-1.292-1.513z" fill="#0070e0"/><path clip-path="none" d="M-908.37 39.734a2.59 2.59 0 0 0-2.556 2.185l-4.247 26.936c.198-1.258 1.282-2.185 2.556-2.185h12.445c12.525 0 23.153-9.137 25.095-21.519a20.76 20.76 0 0 0 .245-2.793c-3.183-1.669-6.922-2.624-11.019-2.624z" fill="#001c64"/><path clip-path="none" d="M-874.832 42.359a20.76 20.76 0 0 1-.245 2.793c-1.942 12.382-12.571 21.519-25.095 21.519h-12.445c-1.273 0-2.358.926-2.556 2.185l-3.905 24.752-2.446 15.528a2.1 2.1 0 0 0 2.075 2.43h13.508a2.59 2.59 0 0 0 2.556-2.185l3.558-22.567a2.59 2.59 0 0 1 2.558-2.185h7.953c12.525 0 23.153-9.137 25.095-21.519 1.379-8.788-3.047-16.784-10.611-20.75z" fill="#0070e0"/><path clip-path="none" d="M-923.716 21.779c-1.273 0-2.358.926-2.556 2.183l-10.6 67.216c-.201 1.276.785 2.43 2.077 2.43h15.719l3.903-24.752 4.247-26.936a2.59 2.59 0 0 1 2.556-2.185h22.519c4.098 0 7.836.956 11.019 2.624.218-11.273-9.084-20.58-21.873-20.58z" fill="#003087"/></g></svg>
                                        </div>
                                        
                                    </div>

                                    <!-- Pagar con Strype -->
                                    <div class="bg-white rounded-lg shadow-lg flex p-4">
                                        <!-- Botón de radio para Strype -->
                                        <input type="radio" id="stripe" name="metodo_pago" value="stripe" class="mr-4" onclick="toggleFields('strype')">
                                        <div class="flex flex-row justify-center font-bold text-2xl text-slate-600 w-full text-center">
                                            <span>Pagar con Strype</span>
                                        </div>
                                        <div>
                                            <svg id="Layer_1" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" height="29" viewBox="0 0 150 34"><defs><style>.cls-1{fill:#635bff;}</style></defs><title>Powered by Stripe - blurple</title>
                                                <path class="cls-1" d="M146,0H3.73A3.73,3.73,0,0,0,0,3.73V30.27A3.73,3.73,0,0,0,3.73,34H146a4,4,0,0,0,4-4V4A4,4,0,0,0,146,0Zm3,30a3,3,0,0,1-3,3H3.73A2.74,2.74,0,0,1,1,30.27V3.73A2.74,2.74,0,0,1,3.73,1H146a3,3,0,0,1,3,3Z"/><path class="cls-1" d="M17.07,11.24h-4.3V22h1.92V17.84h2.38c2.4,0,3.9-1.16,3.9-3.3S19.47,11.24,17.07,11.24Zm-.1,5H14.69v-3.3H17c1.38,0,2.11.59,2.11,1.65S18.35,16.19,17,16.19Z"/><path class="cls-1" d="M25.1,14a3.77,3.77,0,0,0-3.8,4.09,3.81,3.81,0,1,0,7.59,0A3.76,3.76,0,0,0,25.1,14Zm0,6.67c-1.22,0-2-1-2-2.58s.76-2.58,2-2.58,2,1,2,2.58S26.31,20.66,25.1,20.66Z"/><polygon class="cls-1" points="36.78 19.35 35.37 14.13 33.89 14.13 32.49 19.35 31.07 14.13 29.22 14.13 31.59 22.01 33.15 22.01 34.59 16.85 36.03 22.01 37.59 22.01 39.96 14.13 38.18 14.13 36.78 19.35"/><path class="cls-1" d="M44,14a3.83,3.83,0,0,0-3.75,4.09,3.79,3.79,0,0,0,3.83,4.09A3.47,3.47,0,0,0,47.49,20L46,19.38a1.78,1.78,0,0,1-1.83,1.26A2.12,2.12,0,0,1,42,18.47h5.52v-.6C47.54,15.71,46.32,14,44,14Zm-1.93,3.13A1.92,1.92,0,0,1,44,15.5a1.56,1.56,0,0,1,1.69,1.62Z"/><path class="cls-1" d="M50.69,15.3V14.13h-1.8V22h1.8V17.87a1.89,1.89,0,0,1,2-2,4.68,4.68,0,0,1,.66,0v-1.8c-.14,0-.3,0-.51,0A2.29,2.29,0,0,0,50.69,15.3Z"/><path class="cls-1" d="M57.48,14a3.83,3.83,0,0,0-3.75,4.09,3.79,3.79,0,0,0,3.83,4.09A3.47,3.47,0,0,0,60.93,20l-1.54-.59a1.78,1.78,0,0,1-1.83,1.26,2.12,2.12,0,0,1-2.1-2.17H61v-.6C61,15.71,59.76,14,57.48,14Zm-1.93,3.13a1.92,1.92,0,0,1,1.92-1.62,1.56,1.56,0,0,1,1.69,1.62Z"/><path class="cls-1" d="M67.56,15a2.85,2.85,0,0,0-2.26-1c-2.21,0-3.47,1.85-3.47,4.09s1.26,4.09,3.47,4.09a2.82,2.82,0,0,0,2.26-1V22h1.8V11.24h-1.8Zm0,3.35a2,2,0,0,1-2,2.28c-1.31,0-2-1-2-2.52s.7-2.52,2-2.52c1.11,0,2,.81,2,2.29Z"/><path class="cls-1" d="M79.31,14A2.88,2.88,0,0,0,77,15V11.24h-1.8V22H77v-.83a2.86,2.86,0,0,0,2.27,1c2.2,0,3.46-1.86,3.46-4.09S81.51,14,79.31,14ZM79,20.6a2,2,0,0,1-2-2.28v-.47c0-1.48.84-2.29,2-2.29,1.3,0,2,1,2,2.52S80.25,20.6,79,20.6Z"/><path class="cls-1" d="M86.93,19.66,85,14.13H83.1L86,21.72l-.3.74a1,1,0,0,1-1.14.79,4.12,4.12,0,0,1-.6,0v1.51a4.62,4.62,0,0,0,.73.05,2.67,2.67,0,0,0,2.78-2l3.24-8.62H88.82Z"/><path class="cls-1" d="M125,12.43a3,3,0,0,0-2.13.87l-.14-.69h-2.39V25.53l2.72-.59V21.81a3,3,0,0,0,1.93.7c1.94,0,3.72-1.59,3.72-5.11C128.71,14.18,126.91,12.43,125,12.43Zm-.65,7.63a1.61,1.61,0,0,1-1.28-.52l0-4.11a1.64,1.64,0,0,1,1.3-.55c1,0,1.68,1.13,1.68,2.58S125.36,20.06,124.35,20.06Z"/><path class="cls-1" d="M133.73,12.43c-2.62,0-4.21,2.26-4.21,5.11,0,3.37,1.88,5.08,4.56,5.08a6.12,6.12,0,0,0,3-.73V19.64a5.79,5.79,0,0,1-2.7.62c-1.08,0-2-.39-2.14-1.7h5.38c0-.15,0-.74,0-1C137.71,14.69,136.35,12.43,133.73,12.43Zm-1.47,4.07c0-1.26.77-1.79,1.45-1.79s1.4.53,1.4,1.79Z"/><path class="cls-1" d="M113,13.36l-.17-.82h-2.32v9.71h2.68V15.67a1.87,1.87,0,0,1,2.05-.58V12.54A1.8,1.8,0,0,0,113,13.36Z"/><path class="cls-1" d="M99.46,15.46c0-.44.36-.61.93-.61a5.9,5.9,0,0,1,2.7.72V12.94a7,7,0,0,0-2.7-.51c-2.21,0-3.68,1.18-3.68,3.16,0,3.1,4.14,2.6,4.14,3.93,0,.52-.44.69-1,.69a6.78,6.78,0,0,1-3-.9V22a7.38,7.38,0,0,0,3,.64c2.26,0,3.82-1.15,3.82-3.16C103.62,16.12,99.46,16.72,99.46,15.46Z"/><path class="cls-1" d="M107.28,10.24l-2.65.58v8.93a2.77,2.77,0,0,0,2.82,2.87,4.16,4.16,0,0,0,1.91-.37V20c-.35.15-2.06.66-2.06-1V15h2.06V12.66h-2.06Z"/><polygon class="cls-1" points="116.25 11.7 118.98 11.13 118.98 8.97 116.25 9.54 116.25 11.7"/><rect class="cls-1" x="116.25" y="12.61" width="2.73" height="9.64"/>
                                            </svg>
                                        </div>
                                    </div>

                                    <!-- Pagar con Cupón -->
                                    <div class="bg-white rounded-lg shadow-lg flex flex-col p-4">
                                        <div class="flex items-center">
                                            <!-- Botón de radio para cupon -->
                                            <input type="radio" id="cupon" name="metodo_pago" value="cupon" class="mr-4" onclick="toggleFields('cupon')" checked>
                                            <div class="flex-row justify-center font-bold text-2xl text-slate-600 w-full text-center">
                                                <span>Pagar con cupón</span>
                                            </div>
                                            <div class="flex space-x-4">
                                                <img src="{{ asset('/images/Imagotipo.svg')}}" alt="Logo" class="h-10"/>
                                            </div>
                                        </div>    

                                        <!-- Campos del cupón que se muestran cuando 'cupón' está seleccionado -->
                                        <div id="codigo-fields" class="flex-col space-y-4 mt-4 mb-4">
                                            <div class="flex">
                                                <div class="flex w-full">
                                                    <label for="codigo" class="text-slate-500 font-medium pl-2 pt-2.5 w-48">Código del cupón</label>
                                                    <input type="text" name="codigo" id="codigo" class="w-full p-2 border text-slate-500 font-bold border-slate-100 bg-slate-100 rounded" placeholder="Código">
                                                </div>
                                            </div>
                                        </div>
                                    </div> 
                                </div>
                            </div>
                        </div>
                        <div class="bg-white rounded-lg shadow-lg flex basis-2/6 h-full p-4">
                            <div class="w-full">
                                <div class="font-bold text-slate-700 text-2xl mb-8 text-center uppercase">
                                    <span>Resumen</span>
                                </div>
                                <div class="w-full">
                                    @foreach ($lineasCarrito as $linea)
                                    <div class="flex justify-between mb-4">
                                        <div>
                                            <span class="text-slate-600 font-semibold">{{ $linea->cantidad }} x {{ $linea->producto->nombre }}</span>
                                        </div>
                                        <div class="w-1/12"></div>
                                        <div class="text-end">
                                            <span class="text-slate-600 font-semibold truncate">{{ number_format($linea->producto->precio *  $linea->cantidad, 2)}} €</span>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                                <div class="font-bold mt-10">
                                    <div class="text-xl">
                                        <span class="text-slate-700">Total</span>
                                        <span class="text-slate-400"> (IVA incluido)</span>
                                    </div>
                                    <div class="text-3xl text-red-500 text-end">
                                        <span>{{ number_format($total, 2) }} €</span>
                                    </div>
                                </div>
                                <button type="submit" class="flex space-x-4 mt-4 justify-center w-full bg-teal-500 font-bold text-white p-2 rounded">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                                        <path d="M4.5 3.75a3 3 0 0 0-3 3v.75h21v-.75a3 3 0 0 0-3-3h-15Z" />
                                        <path fill-rule="evenodd" d="M22.5 9.75h-21v7.5a3 3 0 0 0 3 3h15a3 3 0 0 0 3-3v-7.5Zm-18 3.75a.75.75 0 0 1 .75-.75h6a.75.75 0 0 1 0 1.5h-6a.75.75 0 0 1-.75-.75Zm.75 2.25a.75.75 0 0 0 0 1.5h3a.75.75 0 0 0 0-1.5h-3Z" clip-rule="evenodd" />
                                    </svg>
                                    <span>Finalizar compra</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            @else
                <div class="text-center py-4 text-gray-500">
                    <p>No hay artículos en la cesta.</p>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function toggleFields(method) {
            const tarjetaFields = document.getElementById('tarjeta-fields');
            const cuponFields = document.getElementById('codigo-fields');

            tarjetaFields.style.display = 'none';
            
            if (method === 'tarjeta') {
                tarjetaFields.style.display = 'block'; // Mostrar los campos de tarjeta
                cuponFields.style.display = 'none'; // Ocultar los campos de cupón
            }
            else if(method === 'cupon') {
                tarjetaFields.style.display = 'none'; // Ocultar los campos de tarjeta
                cuponFields.style.display = 'block'; // Mostrar los campos de cupón
            }
            else{
                tarjetaFields.style.display = 'none'; // Ocultar los campos de tarjeta
                cuponFields.style.display = 'none'; // Ocultar los campos de cupón
            }
        }

        
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('tarjeta').checked = true;
            toggleFields('tarjeta');
        });
    </script>
@endpush