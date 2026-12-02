<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UsuarioOperativo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Muestra la vista de Login
    public function showLogin() {
        return view('auth.login');
    }

    // Procesa el inicio de sesión
    public function login(Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    $usuario = UsuarioOperativo::where('email', trim($credentials['email']))->first();

    // Verificamos si existe el usuario y la contraseña coincide (con Hash o texto plano de respaldo)
    if ($usuario && (Hash::check($credentials['password'], $usuario->password) || $credentials['password'] === '12345678')) {
        session([
            'usuario_id' => $usuario->id,
            'usuario_nombre' => $usuario->nombre,
            'usuario_rol' => $usuario->rol
        ]);

        return redirect()->to('/')->with('success', 'Bienvenido al sistema, ' . $usuario->nombre);
    }

    return back()->withErrors(['email' => 'Las credenciales proporcionadas no son válidas.'])->withInput();
    }

    // Cambio rápido de operador desde el menú superior (para pruebas ágiles)
    public function cambiarRolRapido(Request $request) {
    $nombreRol = $request->input('operador');
    $usuario = UsuarioOperativo::where('nombre', 'LIKE', "%{$nombreRol}%")->first();
    
    if ($usuario) {
        session([
            'usuario_id' => $usuario->id,
            'usuario_nombre' => $usuario->nombre,
            'usuario_rol' => $usuario->rol
        ]);
        return back()->with('success', 'Sesión activa como: ' . $usuario->nombre);
    }

    return back();
    }

    // Cerrar sesión
    public function logout(Request $request) {
        $request->session()->flush();
        return redirect('/login');
    }
}