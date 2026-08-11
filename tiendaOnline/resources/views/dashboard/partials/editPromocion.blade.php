@extends('dashboard')

@section('title', 'Editar promoción - Computer Warehouse')

@section('contenido-dinamico')
    <div class="bg-slate-50 py-10 px-20 space-y-4 rounded-md shadow-md">
        <!-- Botón para regresar a la vista de productos -->
        <div class="mb-4">
            <a href="{{ route('dashboard.promociones') }}">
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
        <h2 class="text-3xl text-center">Editar Promoción</h2>
        <form action="{{ route('promocion.update', $promocion->id_promocion) }}" method="POST" class="space-y-4" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div  class="flex flex-row space-x-20 pt-10">
                <div class="flex-1 flex-col space-y-4">
                    <div>
                        <input type="text" name="nombre" id="nombre" class="w-full p-2 border border-gray-300 rounded-md" value="{{$promocion->nombre}}">
                    </div>
                    <div>
                        <input type="number" name="valor" id="valor" class="w-full p-2 border border-gray-300 rounded-md" value="{{$promocion->valor}}">
                    </div>
                </div>
                <div class="flex-1 flex-rowspace-y-2">
                    <div class=" space-y-2">
                        @if ($promocion->url_banner)
                            <img src="{{ asset($promocion->url_banner) }}" alt="Imagen banner" class="mt-2 w-full rounded-lg">
                        @endif
                        <input type="file" name="banner" id="banner" class="w-full p-2 border border-gray-300 rounded-md">
                    </div>
                    <div class="space-y-2">
                    </div>
                    
                </div>
            </div>
            <div class="flex flex-row">                
                <button type="submit" class="w-full p-2 bg-slate-500 hover:bg-slate-800 font-bold text-slate-50 hover:text-teal-400 rounded-lg flex justify-center items-center space-x-2">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                        <path fill-rule="evenodd" d="M12 3.75a.75.75 0 0 1 .75.75v6.75h6.75a.75.75 0 0 1 0 1.5h-6.75v6.75a.75.75 0 0 1-1.5 0v-6.75H4.5a.75.75 0 0 1 0-1.5h6.75V4.5a.75.75 0 0 1 .75-.75Z" clip-rule="evenodd" />
                    </svg>
                    <span>
                        Actualizar promoción
                    </span>
                </button>
            </div>
    </div>
@endsection
