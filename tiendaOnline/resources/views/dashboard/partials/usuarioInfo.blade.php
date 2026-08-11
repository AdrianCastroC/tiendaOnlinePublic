@extends('dashboard')

@section('title', 'Usuario - Computer Warehouse')

@section('contenido-dinamico')

    <div class="flex flex-col space-y-4">
        <form action="{{route('usuarios.update', $usuario->id)}}" method="post" class="w-full space-y-8">
            @csrf
            @method('PUT')
            <div class="flex-1 bg-slate-200 p-10 space-y-4 rounded-md shadow-md">
                <div class="text-center">
                    <span class="text-3xl font-bold text-slate-700">Datos</span>
                </div>
                <div class="block space-y-4 xl:flex xl:space-x-4 xl:space-y-0">
                    <div class="flex-col w-full p-4 bg-slate-100 rounded-lg space-y-4 shadow-lg">
                        <div class="text-center">
                            <span class="text-xl font-bold text-slate-700">Datos del usuario</span>
                        </div>
                        <div class="space-y-4">
                            <div class="flex space-x-4">
                                <div class="w-1/2">
                                    <label for="name" class="pl-2 font-medium text-slate-500">Nombre de usuario</label>
                                    <input type="text" name="name" id="name" class="w-full p-2 border text-slate-500 font-bold border-slate-100 bg-slate-0 rounded" value="{{ $usuario->name }}">
                                </div>
                                <div class="w-1/2">
                                    <label for="name" class="pl-2 font-medium text-slate-500">Rol de usuario</label>
                                    <select name="rol" id="rol" class="w-full p-2 border text-slate-500 font-bold border-slate-100 bg-slate-0 rounded">
                                        <option value="1" {{ $usuario->rol == '1' ? 'selected' : '' }}>Administrador</option>
                                        <option value="0" {{ $usuario->rol == '0' ? 'selected' : '' }}>Usuario</option>
                                    </select>
                                </div>
                            </div>
                            <div class="flex space-x-4">
                                <div class="w-4/6">
                                    <label for="email" class="pl-2 font-medium text-slate-500">E-mail</label>
                                    <input type="text" name="email" id="email" class="w-full p-2 border text-slate-500 font-bold border-slate-100 bg-slate-0 rounded" value="{{ $usuario->email }}">
                                </div>
                                <div class="w-2/6">
                                    <label for="emailVer" class="pl-2 font-medium text-slate-500 hidden md:block">E-mail verificado</label>
                                    <label for="emailVer" class="pl-2 font-medium text-slate-500 md:hidden">E-mail v</label>
                                    @if($usuario->email_verified_at)
                                        <input type="text" name="emailVer" id="emailVer" class="w-full p-2 border text-slate-500 font-bold border-slate-100 bg-slate-0 rounded" value="Sí" disabled>
                                    @else
                                        <input type="text" name="emailVer" id="emailVer" class="w-full p-2 border text-slate-500 font-bold border-slate-100 bg-slate-0 rounded" value="No" disabled>
                                    @endif
                                </div>
                            </div>
                            
                        </div>
                    </div>
                    <div class="flex-col w-full p-4 bg-slate-100 rounded-lg space-y-4 shadow-lg">
                        <div class="text-center">
                            <span class="text-xl font-bold text-slate-700">Datos de la persona</span>
                        </div>
                        <div class="space-y-4">
                            <div class="flex space-x-4">
                                <div class="w-1/3">
                                    <label for="nombre" class="pl-2 font-medium text-slate-500">Nombre</label>
                                    <input type="text" name="nombre" id="nombre" class="w-full p-2 border text-slate-500 font-bold border-slate-100 bg-slate-0 rounded" value="{{ $usuario->persona->nombre }}">
                                </div>
                                <div class="w-1/3">
                                    <label for="primer_apellido" class="pl-2 font-medium text-slate-500 xl:hidden 2xl:block">Primer apellido</label>
                                    <label for="primer_apellido" class="pl-2 font-medium text-slate-500 hidden xl:block 2xl:hidden">1<sup class="font-medium">er</sup> apellido</label>
                                    <input type="text" name="primer_apellido" id="primer_apellido" class="w-full p-2 border text-slate-500 font-bold border-slate-100 bg-slate-0 rounded" value="{{ $usuario->persona->primer_apellido }}">
                                </div>
                                <div class="w-1/3">
                                    <label for="segundo_apellido" class="pl-2 font-medium text-slate-500 xl:hidden 2xl:block">Segundo apellido</label>
                                    <label for="segundo_apellido" class="pl-2 font-medium text-slate-500 hidden xl:block 2xl:hidden">2<sup class="font-medium">do</sup> apellido</label>
                                    <input type="text" name="segundo_apellido" id="segundo_apellido" class="w-full p-2 border text-slate-500 font-bold border-slate-100 bg-slate-0 rounded" value="{{ $usuario->persona->segundo_apellido }}">
                                </div>
                            </div>
                            <div class="flex space-x-4">
                                <div class="w-1/2">
                                    <label for="dni" class="pl-2 font-medium text-slate-500">DNI</label>
                                    <input type="text" name="dni" id="dni" class="w-full p-2 border text-slate-500 font-bold border-slate-100 bg-slate-0 rounded" value="{{ $usuario->persona->dni }}">
                                </div>
                                <div class="w-1/2">
                                    <label for="telefono" class="pl-2 font-medium text-slate-500">Teléfono</label>
                                    <input type="text" name="telefono" id="telefono" class="w-full p-2 border text-slate-500 font-bold border-slate-100 bg-slate-0 rounded" value="{{ $usuario->persona->telefono }}">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="block space-y-4 xl:flex xl:space-x-4 xl:space-y-0">
                    <div class="flex-col w-full p-4 bg-slate-100 rounded-lg space-y-4 shadow-lg">
                        <div class="text-center">
                            <span class="text-xl font-bold text-slate-700">Dirección de envío</span>
                        </div>
                        <div class="mb-4">
                            <div class="space-y-4 w-full">
                                <div class="flex space-x-4 w-full">
                                    <div class="w-3/5 flex flex-col">
                                        <label for="calle_envio" class="text-slate-500 font-medium pl-2">Calle</label>
                                        <input type="text" name="calle_envio" id="calle_envio" class="w-full p-2 border text-slate-500 font-bold border-slate-100 bg-slate-0 rounded" value="{{$usuario->persona->calle_envio}}">
                                    </div>
                                    <div class="w-1/5 flex flex-col">
                                        <label for="numero_envio" class="text-slate-500 font-medium pl-2">Número</label>
                                        <input type="text" name="numero_envio" id="numero_envio" class="w-full p-2 border text-slate-500 font-bold border-slate-100 bg-slate-0 rounded" value="{{$usuario->persona->numero_envio}}">
                                    </div>
                                    <div class="w-1/5 flex flex-col">
                                        <label for="piso_envio" class="text-slate-500 font-medium pl-2">Piso</label>
                                        <input type="text" name="piso_envio" id="piso_envio" class="w-full p-2 border text-slate-500 font-bold border-slate-100 bg-slate-0 rounded" value="{{$usuario->persona->piso_envio}}">
                                    </div>
                                </div>
                                <div class="flex space-x-4">
                                    <div class="w-1/4 flex flex-col">
                                        <label for="ciudad_envio" class="text-slate-500 font-medium pl-2">Ciudad</label>
                                        <input type="text" name="ciudad_envio" id="ciudad_envio" class="w-full p-2 border text-slate-500 font-bold border-slate-100 bg-slate-0 rounded" value="{{$usuario->persona->ciudad_envio}}">
                                    </div>
                                    <div class="w-1/4 flex flex-col">
                                        <label for="codigo_postal_envio" class="text-slate-500 font-medium pl-2 xl:hidden 2xl:block">Código Postal</label>
                                        <label for="codigo_postal_envio" class="text-slate-500 font-medium pl-2 hidden xl:block 2xl:hidden">C.P.</label>
                                        <input type="text" name="codigo_postal_envio" id="codigo_postal_envio" class="w-full p-2 border text-slate-500 font-bold border-slate-100 bg-slate-0 rounded" value="{{$usuario->persona->codigo_postal_envio}}">
                                    </div>
                                    <div class="w-1/4 flex flex-col">
                                        <label for="estado_envio" class="text-slate-500 font-medium pl-2">Estado</label>
                                        <input type="text" name="estado_envio" id="estado_envio" class="w-full p-2 border text-slate-500 font-bold border-slate-100 bg-slate-0 rounded" value="{{$usuario->persona->estado_envio}}">
                                    </div>
                                    <div class="w-1/4 flex flex-col">
                                        <label for="pais_envio" class="text-slate-500 font-medium pl-2">País</label>
                                        <input type="text" name="pais_envio" id="pais_envio" class="w-full p-2 border text-slate-500 font-bold border-slate-100 bg-slate-0 rounded" value="{{$usuario->persona->pais_envio}}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flex-col w-full p-4 bg-slate-100 rounded-lg space-y-4 shadow-lg">
                        <div class="text-center">
                            <span class="text-xl font-bold text-slate-700">Dirección de facturación</span>
                        </div>
                        <div class="mb-4">
                            <div class="space-y-4 w-full">
                                <div class="flex space-x-4 w-full">
                                    <div class="w-3/5 flex flex-col">
                                        <label for="calle_facturacion" class="text-slate-500 font-medium pl-2">Calle</label>
                                        <input type="text" name="calle_facturacion" id="calle_facturacion" class="w-full p-2 border text-slate-500 font-bold border-slate-100 bg-slate-0 rounded" value="{{$usuario->persona->calle_facturacion}}">
                                    </div>
                                    <div class="w-1/5 flex flex-col">
                                        <label for="numero_facturacion" class="text-slate-500 font-medium pl-2">Número</label>
                                        <input type="text" name="numero_facturacion" id="numero_facturacion" class="w-full p-2 border text-slate-500 font-bold border-slate-100 bg-slate-0 rounded" value="{{$usuario->persona->numero_facturacion}}">
                                    </div>
                                    <div class="w-1/5 flex flex-col">
                                        <label for="piso_facturacion" class="text-slate-500 font-medium pl-2">Piso</label>
                                        <input type="text" name="piso_facturacion" id="piso_facturacion" class="w-full p-2 border text-slate-500 font-bold border-slate-100 bg-slate-0 rounded" value="{{$usuario->persona->piso_facturacion}}">
                                    </div>
                                </div>
                                <div class="flex space-x-4">
                                    <div class="w-1/4 flex flex-col">
                                        <label for="ciudad_facturacion" class="text-slate-500 font-medium pl-2">Ciudad</label>
                                        <input type="text" name="ciudad_facturacion" id="ciudad_facturacion" class="w-full p-2 border text-slate-500 font-bold border-slate-100 bg-slate-0 rounded" value="{{$usuario->persona->ciudad_facturacion}}">
                                    </div>
                                    <div class="w-1/4 flex flex-col">
                                        <label for="codigo_postal_facturacion" class="text-slate-500 font-medium pl-2 xl:hidden 2xl:block">Código Postal</label>
                                        <label for="codigo_postal_facturacion" class="text-slate-500 font-medium pl-2 hidden xl:block 2xl:hidden">C.P.</label>
                                        <input type="text" name="codigo_postal_facturacion" id="codigo_postal_facturacion" class="w-full p-2 border text-slate-500 font-bold border-slate-0 bg-slate-0 rounded" value="{{$usuario->persona->codigo_postal_facturacion}}">
                                    </div>
                                    <div class="w-1/4 flex flex-col">
                                        <label for="estado_facturacion" class="text-slate-500 font-medium pl-2">Estado</label>
                                        <input type="text" name="estado_facturacion" id="estado_facturacion" class="w-full p-2 border text-slate-500 font-bold border-slate-100 bg-slate-0 rounded" value="{{$usuario->persona->estado_facturacion}}">
                                    </div>
                                    <div class="w-1/4 flex flex-col">
                                        <label for="pais_facturacion" class="text-slate-500 font-medium pl-2">País</label>
                                        <input type="text" name="pais_facturacion" id="pais_facturacion" class="w-full p-2 border text-slate-500 font-bold border-slate-100 bg-slate-0 rounded" value="{{$usuario->persona->pais_facturacion}}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex space-x-4">
                    <button type="submit" class="w-full p-4 bg-teal-500 text-slate-50 text-xl font-bold rounded-md shadow-lg hover:bg-slate-800">
                        <span>Actualizar</span>    
                    </button>
                </div>
            </div>
        </form>

        <div class="flex-1 bg-slate-200 p-10 space-y-4 rounded-md shadow-md">
            <div class="text-center">
                <span class="text-3xl font-bold text-slate-700">Carrito de compras</span>
            </div>
            <div class="p-4 bg-slate-100 rounded-lg shadow-lg">
                <table class="w-full border border-gray-300 table-auto">
                    <thead>
                        <tr class="bg-slate-500 text-slate-50">
                            <th class="p-2 text-left">Id</th>    
                            <th class="p-2 text-left">Nombre del producto</th>
                            <th class="p-2 text-left">Precio</th>
                            <th class="p-2 text-left">Cantidad</th>
                            <th class="p-2 text-left">Subtotal</th>
                            <th class="p-2 text-left"></th>
                        </tr>
                    </thead>
                    <tbody id="datosCarrito">
                        @foreach ($carrito as $linea)
                            <tr>
                                <td class="p-2 border text-center bg-slate-50">{{ $linea->producto->id_producto }}</td>
                                <td class="p-2 border text-center bg-slate-50">{{ $linea->producto->nombre }}</td>
                                <td class="p-2 border text-center bg-slate-50">{{ $linea->producto->precio }} €</td>
                                <td class="p-2 border text-center bg-slate-50">{{ $linea->cantidad }}</td>
                                <td class="p-2 border text-center bg-slate-50">{{ $linea->producto->precio * $linea->cantidad  }} €</td>
                                <td class="p-2 border text-center bg-slate-50">
                                    <form action="{{ route('carrito.delete', $linea->id_linea_carrito) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="origen" value="datos">
                                        <button type="submit" class="text-red-500 hover:text-slate-50 bg-slate-100 hover:bg-red-500 p-2 px-4 flex space-x-2 rounded-lg">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                            </svg>
                                            <span>Eliminar</span>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="flex-1 bg-slate-200 p-10 space-y-4 rounded-md shadow-md">
            <div class="text-center">
                <span class="text-3xl font-bold text-slate-700">Pedidos</span>
            </div>
            <div class="p-4 bg-slate-100 rounded-lg shadow-lg">
            <table class="w-full border border-gray-300 table-auto">
                    <thead>
                        <tr class="bg-slate-500 text-slate-50">
                            <th class="p-2 text-center">Id</th>    
                            <th class="p-2 text-center">Fecha</th>
                            <th class="p-2 text-center">Estado</th>
                            <th class="p-2 text-center">Total</th>
                            <th class="p-2 text-center"></th>
                        </tr>
                    </thead>
                    <tbody id="datosPedidos">
                        @foreach ($pedidos as $pedido)
                            <tr>
                                <td class="p-2 border text-center bg-slate-50">{{ $pedido->id_pedido }}</td>
                                <td class="p-2 border text-center bg-slate-50">{{ $pedido->created_at->format('H:i d/m/Y') }}</td>
                                <td class="p-2 border text-center bg-slate-50">{{ $pedido->estado }}</td>
                                <td class="p-2 border text-center bg-slate-50">
                                    @php
                                        $total = 0;
                                        foreach ($pedido->lineasPedido as $linea) {
                                            $total += $linea->producto->precio * $linea->cantidad;
                                        }
                                        echo $total;
                                    @endphp
                                     €
                                </td>
                                <td class="p-2 border text-center bg-slate-50">
                                    <div class="flex space-x-4">
                                        <a href="{{ route('pedido.detalles', $pedido->id_pedido) }}" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                                            <div class="flex space-x-2">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                                                    <path fill-rule="evenodd" d="M2.625 6.75a1.125 1.125 0 1 1 2.25 0 1.125 1.125 0 0 1-2.25 0Zm4.875 0A.75.75 0 0 1 8.25 6h12a.75.75 0 0 1 0 1.5h-12a.75.75 0 0 1-.75-.75ZM2.625 12a1.125 1.125 0 1 1 2.25 0 1.125 1.125 0 0 1-2.25 0ZM7.5 12a.75.75 0 0 1 .75-.75h12a.75.75 0 0 1 0 1.5h-12A.75.75 0 0 1 7.5 12Zm-4.875 5.25a1.125 1.125 0 1 1 2.25 0 1.125 1.125 0 0 1-2.25 0Zm4.875 0a.75.75 0 0 1 .75-.75h12a.75.75 0 0 1 0 1.5h-12a.75.75 0 0 1-.75-.75Z" clip-rule="evenodd" />
                                                </svg>
                                                <span>
                                                    Ver Pedido
                                                </span>
                                            </div>
                                        </a>
                                        <a href="{{ route('pedido.factura', $pedido->id_pedido) }}" class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600">
                                            <div class="flex space-x-2">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                                                    <path fill-rule="evenodd" d="M5.478 5.559A1.5 1.5 0 0 1 6.912 4.5H9A.75.75 0 0 0 9 3H6.912a3 3 0 0 0-2.868 2.118l-2.411 7.838a3 3 0 0 0-.133.882V18a3 3 0 0 0 3 3h15a3 3 0 0 0 3-3v-4.162c0-.299-.045-.596-.133-.882l-2.412-7.838A3 3 0 0 0 17.088 3H15a.75.75 0 0 0 0 1.5h2.088a1.5 1.5 0 0 1 1.434 1.059l2.213 7.191H17.89a3 3 0 0 0-2.684 1.658l-.256.513a1.5 1.5 0 0 1-1.342.829h-3.218a1.5 1.5 0 0 1-1.342-.83l-.256-.512a3 3 0 0 0-2.684-1.658H3.265l2.213-7.191Z" clip-rule="evenodd" />
                                                    <path fill-rule="evenodd" d="M12 2.25a.75.75 0 0 1 .75.75v6.44l1.72-1.72a.75.75 0 1 1 1.06 1.06l-3 3a.75.75 0 0 1-1.06 0l-3-3a.75.75 0 0 1 1.06-1.06l1.72 1.72V3a.75.75 0 0 1 .75-.75Z" clip-rule="evenodd" />
                                                </svg>
                                                <span>
                                                    Descargar Factura
                                                </span>
                                            </div>    
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    
@endpush