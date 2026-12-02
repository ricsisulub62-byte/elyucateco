@extends('layouts.app')

@section('titulopagina', 'Editar Texto - El Yucateco')

@push('css')
    <style>
        .fondo-edicion {
            background: #fdfbf7;
            border-top: 4px solid #d32f2f;
        }
    </style>
@endpush

@section('content')
<div class="max-w-3xl mx-auto my-10 px-4">
    <div class="fondo-edicion rounded-2xl shadow-md p-6 sm:p-8">

        <div class="pb-4 mb-6 border-b border-gray-200">
            <span class="inline-block bg-[#1b5e20] text-white text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full mb-2">
                Edición Individual
            </span>
            <h1 class="text-xl font-extrabold text-[#1b5e20]">
                Editar texto: <code>{{ $texto->clave }}</code>
            </h1>
        </div>

        <form action="{{ route('textos.update', $texto->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="clave" class="font-weight-bold">Clave</label>
                <input type="text" name="clave" id="clave" class="form-control" value="{{ $texto->clave }}" readonly>
            </div>

            <div class="form-group">
                <label for="seccion" class="font-weight-bold">Sección</label>
                <input type="text" name="seccion" id="seccion" class="form-control" value="{{ $texto->seccion }}" readonly>
            </div>

            <div class="form-group">
                <label for="valor" class="font-weight-bold">Valor</label>
                <textarea name="valor" id="valor" rows="3" class="form-control">{{ old('valor', $texto->valor) }}</textarea>
            </div>

            <div class="form-check mb-4">
                <input type="checkbox" name="activo" id="activo" class="form-check-input" {{ $texto->activo ? 'checked' : '' }}>
                <label for="activo" class="form-check-label font-weight-bold">Activo</label>
            </div>

            <div class="flex items-center gap-3">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="fa-solid fa-check mr-1"></i> Actualizar
                </button>
                <a href="{{ route('textos.index', ['seccion' => $texto->seccion]) }}" class="btn btn-secondary px-4">
                    Volver
                </a>
            </div>
        </form>

    </div>
</div>
@endsection