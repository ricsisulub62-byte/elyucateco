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
    $products  = $productController->featured(10);
    $productos = $products;

    $banner  = DB::table('imagenes')->where('Ruta', 'Banner/banner.jpg')->first();
    $typical = DB::table('imagenes')->where('Ruta', 'Body/tipico.jpeg')->first();
    $tipico  = $typical;

    $tacos   = DB::table('imagenes')->where('Ruta', 'Recetas/tacos.jpeg')->first();
    $garlic  = DB::table('imagenes')->where('Ruta', 'Recetas/ajo.jpeg')->first();
    $ajo     = $garlic;

    $chicken = DB::table('imagenes')->where('Ruta', 'Recetas/pollo.jpeg')->first();
    $pollo   = $chicken;

    return view('elyucateco', compact(
        'products',
        'productos',
        'banner',
        'typical',
        'tipico',
        'tacos',
        'garlic',
        'ajo',
        'chicken',
        'pollo'
    ));
}

    public function showLogin(Request $request)
    {
        $rememberedUser = $request->cookie(
            'last_login_user',
            $request->cookie('login_user_attempt', '')
        );

        return view('login', compact('rememberedUser'));
    }

    public function login(Request $request)
    {
        $request->validate([
            'user'                 => ['required', 'string'],
            'password'             => ['required', 'string'],
            'g-recaptcha-response' => ['required', 'string'],
        ]);

        $userInput     = $request->input('user');
        $passwordInput = $request->input('password');
        $remember      = $request->boolean('remember');

        // 1. Verify Google reCAPTCHA v3
        $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret'   => config('services.recaptcha.secret_key'),
            'response' => $request->input('g-recaptcha-response'),
            'remoteip' => $request->ip(),
        ]);

        $result = $response->json();

        if (! ($result['success'] ?? false) || ($result['score'] ?? 0) < 0.5) {
            return back()
                ->withInput($request->only('user', 'remember'))
                ->with('error', 'No se pudo verificar el reCAPTCHA v3. Inténtalo de nuevo.')
                ->withCookie(cookie('login_user_attempt', $userInput, 60));
        }

        // 2. Find user by email or name
        $user = User::where('email', $userInput)
            ->orWhere('name', $userInput)
            ->first();

        // 3. Verify encrypted password
        if ($user && Hash::check($passwordInput, $user->password)) {
            Auth::login($user, $remember);
            $request->session()->regenerate();

            $responseRedirect = redirect()
                ->intended(route('home'))
                ->with('success', '¡Bienvenido a El Yucateco, ' . ($user->name ?? $user->nombre) . '!')
                ->withoutCookie('login_user_attempt');

            if ($remember) {
                $responseRedirect->withCookie(cookie('last_login_user', $userInput, 10080));
            } else {
                $responseRedirect->withCookie(cookie('last_login_user', $userInput, 1440));
            }

            return $responseRedirect;
        }

        return back()
            ->withInput($request->only('user', 'remember'))
            ->with('error', 'Credenciales incorrectas.')
            ->withCookie(cookie('login_user_attempt', $userInput, 60));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}