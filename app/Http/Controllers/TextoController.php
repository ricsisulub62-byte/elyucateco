<?php

namespace App\Http\Controllers;

use App\Models\Texto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class TextoController extends Controller
{
    public function index(Request $request)
    {
        $seccion = $request->query('seccion', 'todas');

        $secciones = Texto::select('seccion')
            ->whereNotNull('seccion')
            ->distinct()
            ->orderBy('seccion')
            ->pluck('seccion');

        $query = Texto::orderBy('seccion')->orderBy('id');

        if ($seccion !== 'todas' && $seccion !== '') {
            $query->where('seccion', $seccion);
        }

        $listaTextos = $query->get();

return view('index', compact('listaTextos', 'secciones', 'seccion'));
    }

    public function edit($id)
    {
        $texto = Texto::findOrFail($id);

        return view('edit', compact('texto'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'valor' => ['nullable', 'string'],
        ]);

        $texto = Texto::findOrFail($id);
        $texto->valor = $request->valor ?? '';
        $texto->activo = $request->has('activo') ? 1 : 0;
        $texto->save();

        Cache::forget('site_texts_all');

        return redirect()
            ->route('textos.index', ['seccion' => $texto->seccion])
            ->with('status', 'Texto actualizado correctamente.');
    }

    public function guardarTodos(Request $request)
    {
        $request->validate([
            'valores' => ['required', 'array'],
            'valores.*' => ['nullable', 'string'],
        ]);

        $textosPorId = Texto::whereIn('id', array_keys($request->valores))
            ->get()
            ->keyBy('id');

        foreach ($request->valores as $id => $valor) {
            if ($textosPorId->has((int) $id)) {
                $texto = $textosPorId->get((int) $id);
                $texto->valor = $valor ?? '';
                $texto->save();
            }
        }

        Cache::forget('site_texts_all');

        return redirect()
            ->route('textos.index')
            ->with('status', 'Todos los textos se guardaron correctamente.');
    }
}