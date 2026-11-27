<div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-4 flex flex-col items-center text-center w-full h-full">

    <div class="h-48 w-full flex items-center justify-center p-2 mb-4 bg-gray-50 rounded-xl overflow-hidden">
        <img src="{{ asset($imagen) }}" alt="{{ $title }}" class="max-h-full max-w-full object-contain">
    </div>

    <h3 class="text-lg font-black text-gray-800 mb-2">{{ $title }}</h3>

    <p class="text-gray-500 text-sm mb-2 flex-grow">{{ $texto_tarjeta }}</p>
    <p class="text-gray-500 text-sm mb-2">{{ $texto_picor }}</p>
    <p class="text-gray-900 text-base mb-3 font-bold">{{ $texto_precio }}</p>

    @if(!empty($es_form) && $es_form)
        <form action="{{ $url_boton }}" method="POST" class="w-full">
            @csrf
            <button type="submit"
                    class="w-full bg-[#1b1e2f] hover:bg-gray-800 text-white font-bold py-2.5 px-4 rounded-full shadow transition uppercase tracking-wider text-sm">
                {{ $texto_boton ?? ($textos['card_btn_agregar'] ?? 'AGREGAR AL CARRITO') }}
            </button>
        </form>
    @else
        <a href="{{ $url_boton ?? route('login') }}"
           class="w-full bg-[#1b1e2f] hover:bg-gray-800 text-white font-bold py-2.5 px-4 rounded-full shadow transition uppercase tracking-wider text-sm">
            {{ $texto_boton ?? ($textos['card_btn_comprar'] ?? 'COMPRAR') }}
        </a>
    @endif

</div>