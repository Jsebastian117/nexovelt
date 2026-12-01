<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Usuario;

class SesionController extends Controller
{
    public function mostrarRegistro()
    {
        return view('auth.registro');
    }

    public function registrar(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:100',
            'correo' => 'required|email|max:100|unique:usuario,correo',
            'contrasena' => 'required|string|min:6|confirmed',
        ]);

        // Todo el que se registra por la página es cliente
        $usuario = Usuario::create([
            'nombre' => $datos['nombre'],
            'correo' => $datos['correo'],
            'contrasena' => $datos['contrasena'],
            'rol' => 'cliente',
        ]);

        Auth::login($usuario);
        $request->session()->regenerate();

        return redirect()->intended('/');
    }

    public function mostrarLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $datos = $request->validate([
            'correo' => 'required|email',
            'contrasena' => 'required',
        ]);

        // Laravel espera la clave "password", aunque tu columna sea "contrasena"
        $credenciales = [
            'correo' => $datos['correo'],
            'password' => $datos['contrasena'],
        ];

        if (Auth::attempt($credenciales)) {
            $request->session()->regenerate();

            if (Auth::user()->esAdmin()) {
                return redirect('/admin/productos');
            }

            return redirect()->intended('/');
        }

        return back()
            ->withErrors(['correo' => 'Correo o contraseña incorrectos.'])
            ->onlyInput('correo');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->intended(route('inicio'));
    }
}