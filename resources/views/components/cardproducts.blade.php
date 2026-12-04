@props(['product'])

@php
    $rutaImagen = $product->image->Ruta ?? 'Logo/logo.png';
    $urlImagen  = asset(config('constant.ruta_imagen') . ltrim($rutaImagen, '/'));
    $stock      = $product->existencia ?? 0;
@endphp

<div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-4 flex flex-col items-center text-center w-full h-full">

    <div class="h-48 w-full flex items-center justify-center p-2 mb-4 bg-gray-50 rounded-xl overflow-hidden">
        <img src="{{ $urlImagen }}" alt="{{ $product->nombre }}" class="max-h-full max-w-full object-contain">
    </div>

    <h3 class="text-lg font-black text-gray-800 mb-2">{{ $product->nombre }}</h3>

    <p class="text-gray-500 text-sm mb-2 flex-grow">{{ $product->descripcion }}</p>

    <p class="text-xs {{ $stock <= 5 ? 'text-amber-600' : 'text-emerald-600' }} font-semibold mb-2">
        Stock disponible: {{ $stock }}
    </p>

    <p class="text-gray-900 text-base mb-3 font-bold">
        ${{ number_format((float) $product->precio, 2) }}
    </p>

    @auth
        <form action="{{ route('carrito.agregar', $product->getKey()) }}" method="POST" class="w-full">
            @csrf
            <button type="submit"
                    class="w-full bg-[#1b1e2f] hover:bg-gray-800 text-white font-bold py-2.5 px-4 rounded-full shadow transition uppercase tracking-wider text-sm">
                {{ $textos['card_btn_agregar'] ?? 'AGREGAR AL CARRITO' }}
            </button>
        </form>
    @else
        <a href="{{ route('login') }}"
           class="block w-full bg-[#1b1e2f] hover:bg-gray-800 text-white font-bold py-2.5 px-4 rounded-full shadow transition uppercase tracking-wider text-sm">
            {{ $textos['card_btn_comprar'] ?? 'COMPRAR' }}
        </a>
    @endauth

</div>