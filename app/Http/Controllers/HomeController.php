<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
}