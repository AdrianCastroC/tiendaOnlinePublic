@extends('dashboard')

@section('title', 'Usuarios - Computer Warehouse')

@section('contenido-dinamico')

    <div id="usuarios">
        <div class="flex flex-row space-x-10">
        <div class="flex-1 bg-slate-50 p-10 space-y-4 rounded-md shadow-md">
                <div class="flex justify-center p-4 pt-0">
                    <span class="text-center text-3xl">Usuarios</span>
                </div>
                <div>
                    <table class="w-full border border-gray-300 table-auto">
                        <thead>
                            <tr class="bg-slate-500 text-slate-50">
                                <th class="p-2 text-left">Id</th>    
                                <th class="p-2 text-left">Nombre</th>
                                <th class="p-2 text-left">Primer apellido</th>
                                <th class="p-2 text-left">Segundo apellido</th>
                                <th class="p-2 text-left">Email</th>
                                <th class="p-2 text-left">Rol</th>
                                <th class="p-2 text-left">Telefono</th>
                                <th class="p-2 text-left"></th>
                            </tr>
                        </thead>
                        <tbody id="datosUsuarios">
                            @foreach ($usuarios as $usuario)
                                <tr>
                                    <td class="p-2 border">{{ $usuario->id }}</td>
                                    <td class="p-2 border">{{ $usuario->name }}</td>
                                    <td class="p-2 border">{{ $usuario->persona->primer_apellido }}</td>
                                    <td class="p-2 border">{{ $usuario->persona->segundo_apellido }}</td>
                                    <td class="p-2 border space-x-2">
                                        @if($usuario->email_verified_at)
                                            <span class="text-teal-500 inline-flex">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                                                    <path fill-rule="evenodd" d="M8.603 3.799A4.49 4.49 0 0 1 12 2.25c1.357 0 2.573.6 3.397 1.549a4.49 4.49 0 0 1 3.498 1.307 4.491 4.491 0 0 1 1.307 3.497A4.49 4.49 0 0 1 21.75 12a4.49 4.49 0 0 1-1.549 3.397 4.491 4.491 0 0 1-1.307 3.497 4.491 4.491 0 0 1-3.497 1.307A4.49 4.49 0 0 1 12 21.75a4.49 4.49 0 0 1-3.397-1.549 4.49 4.49 0 0 1-3.498-1.306 4.491 4.491 0 0 1-1.307-3.498A4.49 4.49 0 0 1 2.25 12c0-1.357.6-2.573 1.549-3.397a4.49 4.49 0 0 1 1.307-3.497 4.49 4.49 0 0 1 3.497-1.307Zm7.007 6.387a.75.75 0 1 0-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 0 0-1.06 1.06l2.25 2.25a.75.75 0 0 0 1.14-.094l3.75-5.25Z" clip-rule="evenodd" />
                                                </svg>
                                            </span>
                                        @else
                                            <span class="text-slate-200 inline-flex">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                                                    <path fill-rule="evenodd" d="M8.603 3.799A4.49 4.49 0 0 1 12 2.25c1.357 0 2.573.6 3.397 1.549a4.49 4.49 0 0 1 3.498 1.307 4.491 4.491 0 0 1 1.307 3.497A4.49 4.49 0 0 1 21.75 12a4.49 4.49 0 0 1-1.549 3.397 4.491 4.491 0 0 1-1.307 3.497 4.491 4.491 0 0 1-3.497 1.307A4.49 4.49 0 0 1 12 21.75a4.49 4.49 0 0 1-3.397-1.549 4.49 4.49 0 0 1-3.498-1.306 4.491 4.491 0 0 1-1.307-3.498A4.49 4.49 0 0 1 2.25 12c0-1.357.6-2.573 1.549-3.397a4.49 4.49 0 0 1 1.307-3.497 4.49 4.49 0 0 1 3.497-1.307Zm7.007 6.387a.75.75 0 1 0-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 0 0-1.06 1.06l2.25 2.25a.75.75 0 0 0 1.14-.094l3.75-5.25Z" clip-rule="evenodd" />
                                                </svg>
                                            </span>
                                        @endif
                                        <span>{{ $usuario->email }}</span>
                                    </td>
                                    <td class="p-2 border">{{ $usuario->rol }}</td>
                                    <td class="p-2 border">{{ $usuario->persona->telefono }}</td>
                                    <td class="p-2 border text-center">

                                        {{-- Botón para ver usuario --}}
                                        <form action="{{ url('/usuarios/' . $usuario->id) }}" method="GET" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="text-blue-500 hover:text-slate-50 hover:bg-blue-500 p-2 rounded" data-id="${usuario.id}" onclick="verUsuario(${usuario.id})">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                                                    <path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" />
                                                    <path fill-rule="evenodd" d="M1.323 11.447C2.811 6.976 7.028 3.75 12.001 3.75c4.97 0 9.185 3.223 10.675 7.69.12.362.12.752 0 1.113-1.487 4.471-5.705 7.697-10.677 7.697-4.97 0-9.186-3.223-10.675-7.69a1.762 1.762 0 0 1 0-1.113ZM17.25 12a5.25 5.25 0 1 1-10.5 0 5.25 5.25 0 0 1 10.5 0Z" clip-rule="evenodd" />
                                                </svg>
                                            </button>
                                        </form>

                                        {{-- Botón para eliminar usuario --}}
                                        <form action="/usuarios/{{ $usuario->id }}" method="POST" class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:text-slate-50 hover:bg-red-500 p-2 rounded" onclick="return confirm('¿Estás seguro de eliminar este usuario?')">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                                                    <path fill-rule="evenodd" d="M16.5 4.478v.227a48.816 48.816 0 0 1 3.878.512.75.75 0 1 1-.256 1.478l-.209-.035-1.005 13.07a3 3 0 0 1-2.991 2.77H8.084a3 3 0 0 1-2.991-2.77L4.087 6.66l-.209.035a.75.75 0 0 1-.256-1.478A48.567 48.567 0 0 1 7.5 4.705v-.227c0-1.564 1.213-2.9 2.816-2.951a52.662 52.662 0 0 1 3.369 0c1.603.051 2.815 1.387 2.815 2.951Zm-6.136-1.452a51.196 51.196 0 0 1 3.273 0C14.39 3.05 15 3.684 15 4.478v.113a49.488 49.488 0 0 0-6 0v-.113c0-.794.609-1.428 1.364-1.452Zm-.355 5.945a.75.75 0 1 0-1.5.058l.347 9a.75.75 0 1 0 1.499-.058l-.346-9Zm5.48.058a.75.75 0 1 0-1.498-.058l-.347 9a.75.75 0 0 0 1.5.058l.345-9Z" clip-rule="evenodd" />
                                                </svg>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <!-- Enlaces de paginación -->
                    <div class="mt-4">
                        {{ $usuarios->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    
@endpush