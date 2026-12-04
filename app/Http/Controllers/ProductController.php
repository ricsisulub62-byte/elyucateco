<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('image')
            ->where('activo', 1)
            ->where('existencia', '>', 0);

        if ($request->filled('category')) {
            $query->whereIn('categoria', $request->input('category', []));
        }

        if ($request->filled('price')) {
            $query->where(function ($q) use ($request) {
                foreach ($request->input('price', []) as $range) {
                    if ($range == '0-50') {
                        $q->orWhere('precio', '<', 50);
                    } elseif ($range == '50-200') {
                        $q->orWhereBetween('precio', [50, 200]);
                    } elseif ($range == '200-plus') {
                        $q->orWhere('precio', '>', 200);
                    }
                }
            });
        }

        if ($request->filled('ml')) {
            $query->where(function ($q) use ($request) {
                foreach ($request->input('ml', []) as $milliliters) {
                    $q->orWhere('descripcion', 'LIKE', '%' . $milliliters . 'ml%')
                      ->orWhere('descripcion', 'LIKE', '%' . $milliliters . ' ml%')
                      ->orWhere('nombre', 'LIKE', '%' . $milliliters . 'ml%');
                }
            });
        }

        $products = $query->get();

        return view('store', compact('products'));
    }

    public function home()
    {
        $products = Product::with('image')
            ->where('activo', 1)
            ->take(10)
            ->get();

        return view('elyucateco', compact('products'));
    }

    public function featured(int $limit = 10)
    {
        return Product::with('image')
            ->where('activo', 1)
            ->take($limit)
            ->get();
    }
}