<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('imagen')
            ->where('is_active', 1)
            ->where('stock', '>', 0);

        if ($request->filled('categoria')) {
            $query->whereIn('category', $request->categoria);
        }

        if ($request->filled('precio')) {
            $query->where(function ($q) use ($request) {
                foreach ($request->precio as $rango) {
                    if ($rango == '0-50') {
                        $q->orWhere('price', '<', 50);
                    } elseif ($rango == '50-200') {
                        $q->orWhereBetween('price', [50, 200]);
                    } elseif ($rango == '200-plus') {
                        $q->orWhere('price', '>', 200);
                    }
                }
            });
        }

        if ($request->filled('ml')) {
            $query->where(function ($q) use ($request) {
                foreach ($request->ml as $mililitros) {
                    $q->orWhere('description', 'LIKE', '%' . $mililitros . 'ml%')
                      ->orWhere('description', 'LIKE', '%' . $mililitros . ' ml%')
                      ->orWhere('name', 'LIKE', '%' . $mililitros . 'ml%');
                }
            });
        }

        $productos = $query->get();

        return view('tienda', compact('productos'));
    }

    public function home()
    {
        // Obtiene los productos activos con su imagen para mostrarlos en el carrusel del home
        $productos = Product::with('imagen')
            ->where('is_active', 1)
            ->take(10)
            ->get();

        return view('elyucateco', compact('productos'));
    }

    public function destacados(int $limite = 10)
    {
        return Product::with('imagen')
            ->where('is_active', 1)
            ->take($limite)
            ->get();
    }
}