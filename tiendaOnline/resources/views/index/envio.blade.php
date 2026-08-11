@extends('index')

@section('title', 'Envío - Computer Warehouse')

@section('contenido')
<div class="py-8">
        <div class="bg-slate-100 rounded-lg shadow-lg flex flex-col h-full p-4 mx-8">
            <div class="flex flex-col justify-center px-4 py-4 space-y-2">
                <span class="text-center text-3xl font-bold uppercase tracking-wide text-slate-600">Direcciones</span>
                <span class="text-center text-lg font-mediumuppercase tracking-wide text-slate-600">Revise los datos de envio y facturación antes de proceder con el pago</span>
            </div>
            @if(count($lineasCarrito) > 0)
                <div class="flex flex-row space-x-4">
                    <div class="flex basis-4/6">
                        <div class="flex-col w-full">
                            <form action="{{route('persona.updateDirecciones', $persona->id_persona)}}" method="post" class="w-full">
                                @csrf
                                @method('PUT')
                                <div class="space-y-4">
                                    <div class="bg-white rounded-lg shadow-lg flex flex-col p-4 space-x-8">
                                        <div class="flex flex-row justify-center mb-4 font-bold text-2xl text-slate-600">
                                            <span>Datos de cliente</span>
                                        </div>
                                        <div class="mb-4">
                                            <div class="space-y-4 w-full">
                                                <div class="flex space-x-4 w-full">
                                                    <div>
                                                        <label for="nombre" class="text-slate-500 font-medium pl-2">Nombre</label>
                                                        <input type="text" name="nombre" id="nombre" class="w-full p-2 border text-slate-500 font-bold border-slate-100 bg-slate-100 rounded" value="{{$persona->nombre}}">
                                                    </div>
                                                    <div>
                                                        <label for="primer_apellido" class="text-slate-500 font-medium pl-2">Primer apellido</label>
                                                        <input type="text" name="primer_apellido" id="primer_apellido" class="w-full p-2 border text-slate-500 font-bold border-slate-100 bg-slate-100 rounded" value="{{$persona->primer_apellido}}">
                                                    </div>
                                                    <div>
                                                        <label for="segundo_apellido" class="text-slate-500 font-medium pl-2">Segundo apellido</label>
                                                        <input type="text" name="segundo_apellido" id="segundo_apellido" class="w-full p-2 border text-slate-500 font-bold border-slate-100 bg-slate-100 rounded" value="{{$persona->segundo_apellido}}">
                                                    </div>
                                                    <div>
                                                        <label for="dni" class="text-slate-500 font-medium pl-2">DNI</label>
                                                        <input type="text" name="dni" id="dni" class="w-full p-2 border text-slate-500 font-bold border-slate-100 bg-slate-100 rounded" value="{{$persona->dni}}">
                                                    </div>
                                                    <div>
                                                        <label for="telefono" class="text-slate-500 font-medium pl-2">Teléfono</label>
                                                        <input type="text" name="telefono" id="telefono" class="w-full p-2 border text-slate-500 font-bold border-slate-100 bg-slate-100 rounded" value="{{$persona->telefono}}">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="bg-white rounded-lg shadow-lg flex flex-col p-4 space-x-8">
                                        <div class="flex flex-row justify-center mb-4 font-bold text-2xl text-slate-600">
                                            <span>Datos de envío</span>
                                        </div>
                                        <div class="mb-4">
                                            <div class="space-y-4 w-full">
                                                <div class="flex space-x-4 w-full">
                                                    <div class="w-3/5 flex flex-col">
                                                        <label for="calle_envio" class="text-slate-500 font-medium pl-2">Calle</label>
                                                        <input type="text" name="calle_envio" id="calle_envio" class="w-full p-2 border text-slate-500 font-bold border-slate-100 bg-slate-100 rounded" value="{{$persona->calle_envio}}">
                                                    </div>
                                                    <div class="w-1/5 flex flex-col">
                                                        <label for="numero_envio" class="text-slate-500 font-medium pl-2">Número</label>
                                                        <input type="text" name="numero_envio" id="numero_envio" class="w-full p-2 border text-slate-500 font-bold border-slate-100 bg-slate-100 rounded" value="{{$persona->numero_envio}}">
                                                    </div>
                                                    <div class="w-1/5 flex flex-col">
                                                        <label for="piso_envio" class="text-slate-500 font-medium pl-2">Piso</label>
                                                        <input type="text" name="piso_envio" id="piso_envio" class="w-full p-2 border text-slate-500 font-bold border-slate-100 bg-slate-100 rounded" value="{{$persona->piso_envio}}">
                                                    </div>
                                                </div>
                                                <div class="flex space-x-4">
                                                    <div class="w-1/4 flex flex-col">
                                                        <label for="ciudad_envio" class="text-slate-500 font-medium pl-2">Ciudad</label>
                                                        <input type="text" name="ciudad_envio" id="ciudad_envio" class="w-full p-2 border text-slate-500 font-bold border-slate-100 bg-slate-100 rounded" value="{{$persona->ciudad_envio}}">
                                                    </div>
                                                    <div class="w-1/4 flex flex-col">
                                                        <label for="codigo_postal_envio" class="text-slate-500 font-medium pl-2">Código Postal</label>
                                                        <input type="text" name="codigo_postal_envio" id="codigo_postal_envio" class="w-full p-2 border text-slate-500 font-bold border-slate-100 bg-slate-100 rounded" value="{{$persona->codigo_postal_envio}}">
                                                    </div>
                                                    <div class="w-1/4 flex flex-col">
                                                        <label for="estado_envio" class="text-slate-500 font-medium pl-2">Estado</label>
                                                        <input type="text" name="estado_envio" id="estado_envio" class="w-full p-2 border text-slate-500 font-bold border-slate-100 bg-slate-100 rounded" value="{{$persona->estado_envio}}">
                                                    </div>
                                                    <div class="w-1/4 flex flex-col">
                                                        <label for="pais_envio" class="text-slate-500 font-medium pl-2">País</label>
                                                        <input type="text" name="pais_envio" id="pais_envio" class="w-full p-2 border text-slate-500 font-bold border-slate-100 bg-slate-100 rounded" value="{{$persona->pais_envio}}">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="bg-white rounded-lg shadow-lg flex flex-col p-4 space-x-8">
                                        <div class="flex flex-row justify-center mb-4 font-bold text-2xl text-slate-600">
                                            <span>Datos de facturación</span>
                                        </div>
                                        <div class="mb-4">
                                            <div class="space-y-4 w-full">
                                                <div class="flex space-x-4 w-full">
                                                    <div class="w-3/5 flex flex-col">
                                                        <label for="calle_facturacion" class="text-slate-500 font-medium pl-2">Calle</label>
                                                        <input type="text" name="calle_facturacion" id="calle_facturacion" class="w-full p-2 border text-slate-500 font-bold border-slate-100 bg-slate-100 rounded" value="{{$persona->calle_facturacion}}">
                                                    </div>
                                                    <div class="w-1/5 flex flex-col">
                                                        <label for="numero_facturacion" class="text-slate-500 font-medium pl-2">Número</label>
                                                        <input type="text" name="numero_facturacion" id="numero_facturacion" class="w-full p-2 border text-slate-500 font-bold border-slate-100 bg-slate-100 rounded" value="{{$persona->numero_facturacion}}">
                                                    </div>
                                                    <div class="w-1/5 flex flex-col">
                                                        <label for="piso_facturacion" class="text-slate-500 font-medium pl-2">Piso</label>
                                                        <input type="text" name="piso_facturacion" id="piso_facturacion" class="w-full p-2 border text-slate-500 font-bold border-slate-100 bg-slate-100 rounded" value="{{$persona->piso_facturacion}}">
                                                    </div>
                                                </div>
                                                <div class="flex space-x-4">
                                                    <div class="w-1/4 flex flex-col">
                                                        <label for="ciudad_facturacion" class="text-slate-500 font-medium pl-2">Ciudad</label>
                                                        <input type="text" name="ciudad_facturacion" id="ciudad_facturacion" class="w-full p-2 border text-slate-500 font-bold border-slate-100 bg-slate-100 rounded" value="{{$persona->ciudad_facturacion}}">
                                                    </div>
                                                    <div class="w-1/4 flex flex-col">
                                                        <label for="codigo_postal_facturacion" class="text-slate-500 font-medium pl-2">Código Postal</label>
                                                        <input type="text" name="codigo_postal_facturacion" id="codigo_postal_facturacion" class="w-full p-2 border text-slate-500 font-bold border-slate-100 bg-slate-100 rounded" value="{{$persona->codigo_postal_facturacion}}">
                                                    </div>
                                                    <div class="w-1/4 flex flex-col">
                                                        <label for="estado_facturacion" class="text-slate-500 font-medium pl-2">Estado</label>
                                                        <input type="text" name="estado_facturacion" id="estado_facturacion" class="w-full p-2 border text-slate-500 font-bold border-slate-100 bg-slate-100 rounded" value="{{$persona->estado_facturacion}}">
                                                    </div>
                                                    <div class="w-1/4 flex flex-col">
                                                        <label for="pais_facturacion" class="text-slate-500 font-medium pl-2">País</label>
                                                        <input type="text" name="pais_facturacion" id="pais_facturacion" class="w-full p-2 border text-slate-500 font-bold border-slate-100 bg-slate-100 rounded" value="{{$persona->pais_facturacion}}">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="bg-white rounded-lg shadow-lg flex flex-col p-4 space-x-8">
                                        <button type="submit" class="w-full bg-teal-500 text-white font-bold p-2 rounded">
                                            <div class="flex space-x-2 justify-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                                                    <path fill-rule="evenodd" d="M5.478 5.559A1.5 1.5 0 0 1 6.912 4.5H9A.75.75 0 0 0 9 3H6.912a3 3 0 0 0-2.868 2.118l-2.411 7.838a3 3 0 0 0-.133.882V18a3 3 0 0 0 3 3h15a3 3 0 0 0 3-3v-4.162c0-.299-.045-.596-.133-.882l-2.412-7.838A3 3 0 0 0 17.088 3H15a.75.75 0 0 0 0 1.5h2.088a1.5 1.5 0 0 1 1.434 1.059l2.213 7.191H17.89a3 3 0 0 0-2.684 1.658l-.256.513a1.5 1.5 0 0 1-1.342.829h-3.218a1.5 1.5 0 0 1-1.342-.83l-.256-.512a3 3 0 0 0-2.684-1.658H3.265l2.213-7.191Z" clip-rule="evenodd" />
                                                    <path fill-rule="evenodd" d="M12 2.25a.75.75 0 0 1 .75.75v6.44l1.72-1.72a.75.75 0 1 1 1.06 1.06l-3 3a.75.75 0 0 1-1.06 0l-3-3a.75.75 0 0 1 1.06-1.06l1.72 1.72V3a.75.75 0 0 1 .75-.75Z" clip-rule="evenodd" />
                                                </svg>
                                                <span>
                                                    Actualizar datos de envío
                                                </span>
                                            </div>
                                        </button>
                                    </div>
                                </div>
                            </form>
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
                                    <div class="w-1/12">

                                    </div>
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
                            <div class="flex mt-4">
                                <a href="/pago" class="flex space-x-4 justify-center w-full bg-teal-500 font-bold text-white p-2 rounded">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                                        <path d="M4.5 3.75a3 3 0 0 0-3 3v.75h21v-.75a3 3 0 0 0-3-3h-15Z" />
                                        <path fill-rule="evenodd" d="M22.5 9.75h-21v7.5a3 3 0 0 0 3 3h15a3 3 0 0 0 3-3v-7.5Zm-18 3.75a.75.75 0 0 1 .75-.75h6a.75.75 0 0 1 0 1.5h-6a.75.75 0 0 1-.75-.75Zm.75 2.25a.75.75 0 0 0 0 1.5h3a.75.75 0 0 0 0-1.5h-3Z" clip-rule="evenodd" />
                                    </svg>
                                    <span>Continuar con el pago</span>    
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="text-center py-4 text-gray-500">
                    <p>No hay artículos en la cesta.</p>
                </div>
            @endif
        </div>
    </div>
@endsection