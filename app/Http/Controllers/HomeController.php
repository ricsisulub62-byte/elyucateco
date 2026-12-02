<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;

class HomeController extends Controller
{
    public function index(ProductController $productController)
    {
        $productos = $productController->destacados(10);

        $banner = DB::table('Image')->where('Ruta', 'Banner/banner.jpg')->first();
        $tipico = DB::table('Image')->where('Ruta', 'Body/tipico.jpeg')->first();
        $tacos  = DB::table('Image')->where('Ruta', 'Recetas/tacos.jpeg')->first();
        $ajo    = DB::table('Image')->where('Ruta', 'Recetas/ajo.jpeg')->first();
        $pollo  = DB::table('Image')->where('Ruta', 'Recetas/pollo.jpeg')->first();

        return view('elyucateco', compact(
            'productos',
            'banner',
            'tipico',
            'tacos',
            'ajo',
            'pollo'
        ));
    }

    public function login(Request $request)
    {
        $request->validate([
            'usuario' => ['required', 'string'],
            'password' => ['required', 'string'],
            'g-recaptcha-response' => ['required', 'string'],
        ]);

        // 1. Verificación de Google reCAPTCHA v3
        $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret' => config('services.recaptcha.secret_key'),
            'response' => $request->input('g-recaptcha-response'),
            'remoteip' => $request->ip(),
        ]);

        $resultado = $response->json();

        if (! ($resultado['success'] ?? false) || ($resultado['score'] ?? 0) < 0.5) {
            return back()
                ->withInput($request->only('usuario', 'recordar'))
                ->with('error', 'No se pudo verificar el reCAPTCHA v3. Inténtalo de nuevo.');
        }

        // 2. Buscar el usuario en dbo.users por correo o nombre
        $usuarioInput = $request->input('usuario');
        $passwordInput = $request->input('password');

        $user = User::where('email', $usuarioInput)
            ->orWhere('name', $usuarioInput)
            ->first();

        // 3. Verificar contraseña cifrada con Hash::check
        if ($user && Hash::check($passwordInput, $user->password)) {
            Auth::login($user, $request->boolean('recordar'));
            $request->session()->regenerate();

            return redirect()
                ->intended(route('home'))
                ->with('exito', '¡Bienvenido a El Yucateco, ' . $user->name . '!');
        }

        return back()
            ->withInput($request->only('usuario', 'recordar'))
            ->with('error', 'Credenciales incorrectas.');
    }
    public function logout(Request $request)
{
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('home');
}
}