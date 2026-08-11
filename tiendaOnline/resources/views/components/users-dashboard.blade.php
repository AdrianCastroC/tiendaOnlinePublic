<!-- resources/views/components/users-dashboard.blade.php -->
 
<div id="usuarios-principal">
    <div class="flex flex-row space-x-10">
    <div class="flex-1 bg-slate-50 p-10 space-y-4 rounded-md shadow-md">
            <div class="flex justify-center p-4 pt-0">
                <span class="text-center text-3xl">Usuarios</span>
            </div>
            <div>
                <table class="w-full border border-gray-300 table-auto">
                    <thead>
                        <tr class="bg-slate-500 text-slate-50">
                            <th class="p-2 text-left">Nombre</th>
                            <th class="p-2 text-left">Apellidos</th>
                            <th class="p-2 text-left">DNI</th>
                            <th class="p-2 text-left">Email</th>
                            <th class="p-2 text-left">Email verificado</th>
                            <th class="p-2 text-left">Rol</th>
                            <th class="p-2 text-left">Telefono</th>
                            <th class="p-2 text-left">Direccion envio</th>
                            <th class="p-2 text-left">Direccion facturacion</th>
                            <th class="p-2 text-left"></th>
                        </tr>
                    </thead>
                    <tbody id="datosUsuarios">
                        <!-- Los datos de los usuarios se cargarán aquí -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
