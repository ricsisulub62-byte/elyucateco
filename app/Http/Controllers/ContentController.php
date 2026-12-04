<?php

namespace App\Http\Controllers;

use App\Models\Content;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ContentController extends Controller
{
    public function index(Request $request)
    {
        $section = $request->query('section', 'todas');

        $sections = Content::select('seccion')
            ->whereNotNull('seccion')
            ->distinct()
            ->orderBy('seccion')
            ->pluck('seccion');

        $query = Content::orderBy('seccion')->orderBy('id');

        if ($section !== 'todas' && $section !== '') {
            $query->where('seccion', $section);
        }

        $contentList = $query->get();

        return view('content.index', compact('contentList', 'sections', 'section'));
    }

    public function edit($id)
    {
        $content = Content::findOrFail($id);

        return view('content.edit', compact('content'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'value' => ['nullable', 'string'],
        ]);

        $content = Content::findOrFail($id);
        $content->valor = $request->input('value') ?? '';
        $content->activo = $request->has('active') ? 1 : 0;
        $content->save();

        Cache::forget('site_texts_all');

        return redirect()
            ->route('content.index', ['section' => $content->seccion])
            ->with('status', 'Texto actualizado correctamente.');
    }

    public function saveAll(Request $request)
    {
        $request->validate([
            'values' => ['required', 'array'],
            'values.*' => ['nullable', 'string'],
        ]);

        $contentsById = Content::whereIn('id', array_keys($request->values))
            ->get()
            ->keyBy('id');

        foreach ($request->values as $id => $value) {
            if ($contentsById->has((int) $id)) {
                $content = $contentsById->get((int) $id);
                $content->valor = $value ?? '';
                $content->save();
            }
        }

        Cache::forget('site_texts_all');

        return redirect()
            ->route('content.index')
            ->with('status', 'Todos los textos se guardaron correctamente.');
    }
}