@extends('layouts.admin')

@section('title', 'Administrar Textos - El Yucateco')

@push('css')
    <style>
        .yucateco-panel {
            background: #fdfbf7;
            border-top: 4px solid #d32f2f;
        }
    </style>
@endpush

@section('content')
<div class="max-w-6xl mx-auto my-10 px-4">
    <div class="yucateco-panel rounded-2xl shadow-md p-6 sm:p-8">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-6 border-b border-gray-200">
            <div>
                <span class="inline-block bg-[#1b5e20] text-white text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full mb-2">
                    Panel Administrador
                </span>
                <h1 class="text-2xl font-extrabold text-[#1b5e20]">
                    Gestión de Textos del Sitio
                </h1>
                <p class="text-sm text-gray-600 mt-1">
                    Edita los textos registrados en la tabla <code>textos</code> por sección.
                </p>
            </div>

            <form action="{{ route('content.index') }}" method="GET" class="flex items-center gap-2">
                <label for="section" class="text-sm font-bold text-gray-700 mb-0">Sección:</label>
                <select name="section" id="section" onchange="this.form.submit()" class="form-control">
                    <option value="todas" {{ $section === 'todas' ? 'selected' : '' }}>Todas</option>
                    @foreach($sections as $sec)
                        <option value="{{ $sec }}" {{ $section === $sec ? 'selected' : '' }}>
                            {{ ucfirst($sec) }}
                        </option>
                    @endforeach
                </select>
            </form>
        </div>

        <div class="mt-5">
            <x-alert.status type="success" title="¡Listo!" />
        </div>

        <form action="{{ route('content.saveAll') }}" method="POST" class="mt-6">
            @csrf
            @method('PUT')

            <div class="table-responsive">
                <table class="table table-bordered table-hover bg-white">
                    <thead class="thead-light">
                        <tr>
                            <th>ID</th>
                            <th>Clave</th>
                            <th>Sección</th>
                            <th>Valor</th>
                            <th>Estado</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($contentList as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td><code>{{ $item->clave }}</code></td>
                                <td>{{ $item->seccion }}</td>
                                <td>
                                    <input
                                        type="text"
                                        name="values[{{ $item->id }}]"
                                        value="{{ old("values.{$item->id}", $item->valor) }}"
                                        class="form-control"
                                    >
                                </td>
                                <td>
                                    @if($item->activo)
                                        <span class="badge badge-success">Activo</span>
                                    @else
                                        <span class="badge badge-secondary">Inactivo</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('content.edit', $item->id) }}" class="btn btn-sm btn-primary">
                                        Editar
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    No hay textos registrados para esta sección.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4 flex justify-end">
                <button type="submit" class="btn btn-success font-weight-bold px-4">
                    <i class="fa-solid fa-floppy-disk mr-1"></i> Guardar todos los cambios
                </button>
            </div>
        </form>

    </div>
</div>
@endsection