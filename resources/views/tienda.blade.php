@extends('layouts.app')

@section('titulopagina', 'Tienda - El Yucateco')

@push('css')
@endpush

@section('content')

<x-banner />

<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10 pb-16 overflow-x-hidden">
    
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 lg:gap-8">
        
        <x-filtrostienda />

        <div class="lg:col-span-3 space-y-4 sm:space-y-6">
            
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2 bg-white p-3.5 sm:p-4 rounded-2xl border border-gray-100 shadow-sm">
                <span class="text-xs sm:text-sm font-bold text-gray-500">
                    Mostrando {{ count($productos) }} producto(s) en inventario
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 sm:gap-6">
                @forelse($productos as $producto)
                    <x-cardproducts :producto="$producto" />
                @empty
                    <div class="col-span-full text-center py-12 sm:py-16 px-4 bg-white rounded-2xl border border-dashed border-gray-200">
                        <i class="fa-solid fa-box-open text-3xl sm:text-4xl text-gray-300 mb-3"></i>
                        <p class="text-sm sm:text-base font-bold text-gray-600">
                            No hay productos en inventario que coincidan con los filtros seleccionados.
                        </p>
                    </div>
                @endforelse
            </div>

        </div>

    </div>

</main>

@endsection

@push('scripts')
@endpush