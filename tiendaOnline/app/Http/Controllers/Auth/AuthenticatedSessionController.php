<?php 

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticatedSessionController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Intenta autenticar al usuario usando el modelo Usuario
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            // Regenera la sesión para evitar ataques de fijación de sesión
            $request->session()->regenerate();

            $user = Auth::user(); // Obtén el usuario autenticado
            
            return redirect()->route('productos.index'); // O la ruta que prefieras para usuarios no administradores
            

        }

        // Si la autenticación falla, redirige de nuevo con un error
        return back()->withErrors([
            'email' => 'Las credenciales proporcionadas son incorrectas.',
        ]);
    }

    // Método para cerrar sesión
    public function destroy(Request $request)
    {
        Auth::logout();
        return redirect('/'); // Redirige a la página principal o donde desees
    }
}
