<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;

class RegisterController extends Controller
{
    public function create(Request $request)
    {
        $rememberedData = [
            'name'  => $request->cookie('registro_name', ''),
            'email' => $request->cookie('registro_email', ''),
        ];

        return view('register', compact('rememberedData'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'                 => ['required', 'string', 'max:255'],
            'email'                => ['required', 'email', 'max:255', 'unique:usuarios,correo'],
            'password'             => ['required', 'string', 'min:6', 'confirmed'],
            'g-recaptcha-response' => ['required', 'string'],
        ]);

        // 1. Verificación de Google reCAPTCHA v3
        $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret'   => config('services.recaptcha.secret_key'),
            'response' => $request->input('g-recaptcha-response'),
            'remoteip' => $request->ip(),
        ]);

        $resultado = $response->json();

        if (! ($resultado['success'] ?? false) || ($resultado['score'] ?? 0) < 0.5) {
            return back()
                ->withInput($request->only('name', 'email'))
                ->with('error', 'No se pudo verificar el reCAPTCHA v3. Inténtalo de nuevo.')
                ->withCookie(cookie('registro_name', $request->input('name'), 60))
                ->withCookie(cookie('registro_email', $request->input('email'), 60));
        }

        // 2. Crear usuario en la tabla `usuarios` con contraseña cifrada
        User::create([
            'nombre'     => $request->input('name'),
            'correo'     => $request->input('email'),
            'contrasena' => Hash::make($request->input('password')),
        ]);

        // 3. Limpiar cookies temporales del formulario y dejar el correo para el login
        return redirect()
            ->route('login')
            ->with('success', '¡Cuenta creada con éxito! Ya puedes iniciar sesión.')
            ->withCookie(cookie('ultimo_usuario_login', $request->input('email'), 10080))
            ->withoutCookie('registro_name')
            ->withoutCookie('registro_email');
    }
}