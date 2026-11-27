@props(['producto'])

@php
    $rutaImagen = $producto->imagen->Ruta ?? 'Logo/logo.png';
    $stockTexto = str_replace(
        ':stock',
        $producto->stock ?? 0,
        $textos['card_stock_disponible'] ?? 'Stock disponible: :stock'
    );
@endphp

<div class="item-producto bg-white rounded-2xl p-4 shadow-sm hover:shadow-lg border border-gray-100 flex flex-col justify-between transition-all duration-300 h-full">
    <div>
       
        @if(!empty($producto->category))
            <div class="flex justify-between items-center mb-2">
                <span class="text-[10px] font-black uppercase tracking-wider px-2.5 py-0.5 rounded-full bg-emerald-50 text-[#1b5e20]">
                    {{ $producto->category }}
                </span>
            </div>
        @endif

    
        <div class="relative flex justify-center items-center h-44 sm:h-52 mb-3 sm:mb-4">
            <img src="{{ asset(config('constant.ruta_imagen') . ltrim($rutaImagen, '/')) }}" 
                 class="h-36 sm:h-44 w-auto max-w-full object-contain drop-shadow transition hover:scale-105 duration-300" 
                 alt="{{ $producto->name }}">
        </div>

      
        <h3 class="font-black text-gray-900 text-sm uppercase leading-snug mb-1 min-h-[2.5rem] line-clamp-2">
            {{ $producto->name }}
        </h3>
        <p class="text-xs text-gray-500 line-clamp-2 mb-3">
            {{ $producto->description }}
        </p>
    </div>

    <div>
      
        <div class="flex items-baseline gap-2 mb-2">
            <span class="text-base sm:text-lg font-black text-red-600">
                ${{ number_format((float) $producto->price, 2) }}
            </span>
        </div>

      
        <p class="text-[11px] {{ $producto->stock <= 5 ? 'text-amber-600' : 'text-emerald-600' }} font-semibold mb-3 flex items-center gap-1">
            <i class="fa-solid fa-boxes-stacked"></i>
            <span>{{ $stockTexto }}</span>
        </p>

      
        @auth
            <form action="{{ route('carrito.agregar', $producto->id) }}" method="POST">
                @csrf
                <button type="submit"
                        class="w-full bg-[#1b1928] hover:bg-black text-white font-bold py-2.5 px-4 rounded-xl text-xs uppercase tracking-wider transition flex items-center justify-center gap-2">
                    <i class="fa-solid fa-cart-shopping"></i> {{ $textos['card_btn_agregar_corto'] ?? 'Agregar' }}
                </button>
            </form>
        @endauth

        @guest
            <a href="{{ route('login') }}"
               style="background-color: #ea580c;"
               class="w-full hover:bg-[#c2410c] text-white font-bold py-2.5 px-4 rounded-xl text-xs uppercase tracking-wider transition flex items-center justify-center gap-2">
                <i class="fa-solid fa-bag-shopping"></i> {{ $textos['card_btn_comprar'] ?? 'Comprar' }}
            </a>
        @endguest
    </div>
</div>