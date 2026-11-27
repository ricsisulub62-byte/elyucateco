@extends('layouts.app')

@section('titulopagina', $textos['home_titulo_pagina'] ?? 'Empresa ElYucateco')

@push('css')
@endpush

@section('content')

<x-banner />

<section id="acerca" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-16">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-12 items-center">
        <div class="text-center md:text-left">
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-gray-900 mb-3 sm:mb-4 tracking-tight">
                {{ $textos['home_nosotros_titulo'] ?? 'Sobre nosotros' }}
            </h2>
            <p class="text-gray-600 leading-relaxed text-sm sm:text-base lg:text-lg">
                {{ $textos['home_nosotros_texto'] ?? 'Somos una empresa enfocada en llevar nuestros sabores a todos los consumidores sin importar en qué parte del mundo se encuentren. Nuestros condimentos y salsas están elaborados de forma tradicional, cuidando su calidad y sabor único que caracteriza a la auténtica gastronomía.' }}
            </p>
        </div>
        <div class="flex justify-center">
            <div class="w-full max-w-sm sm:max-w-md aspect-[16/10] rounded-2xl sm:rounded-3xl overflow-hidden shadow-xl border-4 border-amber-500">
                @php
                    $rutaTipico = data_get($tipico, 'Ruta') ?? data_get($tipico, 'ruta') ?? 'Body/tipico.jpeg';
                    $baseRutaImg = rtrim((string) config('constant.ruta_imagen', ''), '/');
                    $srcTipico = $baseRutaImg !== ''
                        ? $baseRutaImg . '/' . ltrim((string) $rutaTipico, '/')
                        : ltrim((string) $rutaTipico, '/');
                @endphp
                <img src="{{ asset($srcTipico) }}"
                     class="w-full h-full object-cover object-center"
                     alt="{{ $textos['home_nosotros_img_alt'] ?? 'Típico' }}">
            </div>
        </div>
    </div>
</section>

<section class="bg-gray-50 py-10 sm:py-16 border-y border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8 text-center md:text-left">
            <div class="bg-white p-6 sm:p-8 rounded-2xl shadow-sm border border-gray-200">
                <h3 class="text-lg sm:text-xl font-black text-gray-900 border-b pb-3 mb-3 sm:mb-4 flex items-center justify-center md:justify-start gap-2">
                    <i class="fa-solid fa-eye text-amber-600"></i> {{ $textos['home_vision_titulo'] ?? 'Visión' }}
                </h3>
                <p class="text-gray-600 text-sm sm:text-base leading-relaxed">
                    {{ $textos['home_vision_texto'] ?? 'Ser la marca global preferida de salsas y condimentos tradicionales, ofreciendo productos de la más alta calidad y pureza que llenen de sabor y experiencias únicas cada momento en la mesa.' }}
                </p>
            </div>
            <div class="bg-white p-6 sm:p-8 rounded-2xl shadow-sm border border-gray-200">
                <h3 class="text-lg sm:text-xl font-black text-gray-900 border-b pb-3 mb-3 sm:mb-4 flex items-center justify-center md:justify-start gap-2">
                    <i class="fa-solid fa-bullseye text-amber-600"></i> {{ $textos['home_mision_titulo'] ?? 'Misión' }}
                </h3>
                <p class="text-gray-600 text-sm sm:text-base leading-relaxed">
                    {{ $textos['home_mision_texto'] ?? 'Ser reconocidos mundialmente por promover el uso sustentable y creativo de nuestros productos, impulsando la innovación y el desarrollo compartido con nuestros socios, colaboradores e inversionistas.' }}
                </p>
            </div>
        </div>
    </div>
</section>

<div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-gray-900 mb-4 sm:mb-6 tracking-tight text-center sm:text-left">
        {{ $textos['home_destacados_titulo'] ?? 'Nuestros productos destacados' }}
    </h2>

    <div class="relative">
        <button type="button"
                onclick="document.getElementById('simple-slider').scrollBy({left: -300, behavior: 'smooth'})"
                aria-label="{{ $textos['home_slider_anterior'] ?? 'Anterior' }}"
                class="hidden sm:flex absolute left-1 lg:left-2 top-1/2 -translate-y-1/2 z-10 bg-white/95 shadow-md hover:bg-gray-100 text-gray-800 w-10 h-10 rounded-full items-center justify-center font-bold border border-gray-200">
            ❮
        </button>

        <div id="simple-slider" class="flex gap-4 sm:gap-6 overflow-x-auto no-scrollbar px-1 sm:px-8 py-4 sm:py-6 snap-x snap-mandatory">
            @isset($productos)
                @forelse($productos as $producto)
                    @php
                        $rutaArchivo = data_get($producto, 'imagen.Ruta')
                            ?? data_get($producto, 'imagen.ruta')
                            ?? data_get($producto, 'image')
                            ?? '';

                        $baseRutaProd = rtrim((string) config('constant.ruta_imagen', ''), '/');
                        $archivoLimpio = ltrim((string) $rutaArchivo, '/');

                        $imagenCard = $baseRutaProd !== ''
                            ? $baseRutaProd . '/' . $archivoLimpio
                            : $archivoLimpio;

                        $nivelPicor = $producto->picor ?? ($textos['home_picor_default'] ?? 'Alto');
                        $textoPicor = ($textos['home_picor_prefijo'] ?? 'Picor: ') . $nivelPicor;
                        $textoPrecio = '$' . number_format((float) ($producto->price ?? 0), 2);
                    @endphp

                    <div class="snap-start shrink-0 w-64 sm:w-72 md:w-80 transition-all duration-300 ease-out hover:scale-105 hover:-translate-y-1 hover:z-20">
                        @auth
                            @include('components.card', [
                                'imagen' => $imagenCard,
                                'title' => $producto->name,
                                'texto_tarjeta' => $producto->description,
                                'texto_picor' => $textoPicor,
                                'texto_precio' => $textoPrecio,
                                'texto_boton' => $textos['home_btn_agregar'] ?? 'AGREGAR AL CARRITO',
                                'url_boton' => route('carrito', $producto->id),
                                'es_form' => true
                            ])
                        @endauth

                        @guest
                            @include('components.card', [
                                'imagen' => $imagenCard,
                                'title' => $producto->name,
                                'texto_tarjeta' => $producto->description,
                                'texto_picor' => $textoPicor,
                                'texto_precio' => $textoPrecio,
                                'texto_boton' => $textos['home_btn_comprar'] ?? 'COMPRAR',
                                'url_boton' => route('login'),
                                'es_form' => false
                            ])
                        @endguest
                    </div>
                @empty
                    <p class="text-gray-500 text-sm py-4">
                        {{ $textos['home_sin_productos'] ?? 'No hay productos para mostrar.' }}
                    </p>
                @endforelse
            @endisset
        </div>

        <button type="button"
                onclick="document.getElementById('simple-slider').scrollBy({left: 300, behavior: 'smooth'})"
                aria-label="{{ $textos['home_slider_siguiente'] ?? 'Siguiente' }}"
                class="hidden sm:flex absolute right-1 lg:right-2 top-1/2 -translate-y-1/2 z-10 bg-white/95 shadow-md hover:bg-gray-100 text-gray-800 w-10 h-10 rounded-full items-center justify-center font-bold border border-gray-200">
            ❯
        </button>
    </div>
</div>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-16">
    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-center text-gray-900 mb-8 sm:mb-12 tracking-tight">
        {{ $textos['home_recomendaciones_titulo'] ?? 'Recomendaciones' }}
    </h2>

    @php
        $baseRutaReceta = rtrim((string) config('constant.ruta_imagen', ''), '/');
        $rutaTacos = data_get($tacos, 'Ruta') ?? data_get($tacos, 'ruta') ?? 'Recetas/tacos.jpeg';
        $rutaCalabazas = data_get($ajo, 'Ruta') ?? data_get($ajo, 'ruta') ?? 'Recetas/ajo.jpeg';
        $rutaPollo = data_get($pollo, 'Ruta') ?? data_get($pollo, 'ruta') ?? 'Recetas/pollo.jpeg';

        $srcTacos = $baseRutaReceta !== '' ? $baseRutaReceta . '/' . ltrim((string) $rutaTacos, '/') : ltrim((string) $rutaTacos, '/');
        $srcCalabazas = $baseRutaReceta !== '' ? $baseRutaReceta . '/' . ltrim((string) $rutaCalabazas, '/') : ltrim((string) $rutaCalabazas, '/');
        $srcPollo = $baseRutaReceta !== '' ? $baseRutaReceta . '/' . ltrim((string) $rutaPollo, '/') : ltrim((string) $rutaPollo, '/');
    @endphp

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-10 sm:mb-12">
      
        <div class="flex flex-col">
            <div class="rounded-xl overflow-hidden shadow-md mb-4 aspect-[4/3]">
                <img src="{{ asset($srcTacos) }}"
                     class="w-full h-full object-cover"
                     alt="{{ $textos['home_receta1_img_alt'] ?? 'Tacos al pastor' }}">
            </div>
            <p class="font-bold text-gray-900 text-sm sm:text-base uppercase leading-snug mb-1">
                {{ $textos['home_receta1_titulo'] ?? 'TACOS AL PASTOR CON ACHIOTE EN PASTA' }}
            </p>
            <p class="text-gray-600 text-xs sm:text-sm leading-relaxed">
                {{ $textos['home_receta1_texto'] ?? 'Disfruta de unos auténticos tacos al pastor marinados a la perfección y acompañados con el toque ahumado y sutilmente picante de nuestra Salsa Chipotle. La combinación ideal para resaltar cada bocado con un sazón profundo e irresistible.' }}
            </p>
        </div>

       
        <div class="flex flex-col">
            <div class="rounded-xl overflow-hidden shadow-md mb-4 aspect-[4/3]">
                <img src="{{ asset($srcCalabazas) }}"
                     class="w-full h-full object-cover"
                     alt="{{ $textos['home_receta2_img_alt'] ?? 'Calabazas con salsa' }}">
            </div>
            <p class="font-bold text-gray-900 text-sm sm:text-base uppercase leading-snug mb-1">
                {{ $textos['home_receta2_titulo'] ?? 'CALABAZAS CON SALSA CARIBBEAN' }}
            </p>
            <p class="text-gray-600 text-xs sm:text-sm leading-relaxed">
                {{ $textos['home_receta2_texto'] ?? 'Eleva tus entradas con estas crujientes calabazas empanizadas, acompañadas con la intensidad y el carácter audaz de la salsa Kut Habanero. Una mezcla perfecta de especias y picor para darle una chispa vibrante a tus platillos.' }}
            </p>
        </div>

        <!-- Receta 3: Pollo -->
        <div class="flex flex-col">
            <div class="rounded-xl overflow-hidden shadow-md mb-4 aspect-[4/3]">
                <img src="{{ asset($srcPollo) }}"
                     class="w-full h-full object-cover"
                     alt="{{ $textos['home_receta3_img_alt'] ?? 'Pollo' }}">
            </div>
            <p class="font-bold text-gray-900 text-sm sm:text-base uppercase leading-snug mb-1">
                {{ $textos['home_receta3_titulo'] ?? 'POLLO' }}
            </p>
            <p class="text-gray-600 text-xs sm:text-sm leading-relaxed">
                {{ $textos['home_receta3_texto'] ?? 'Baña tus piezas de pollo doraditas con el sabor auténtico y la picante frescura de nuestra tradicional Salsa Habanero. Logra ese glaseado suave y lleno de sazón que transforma una comida cotidiana en una experiencia inolvidable.' }}
            </p>
        </div>
    </div>

    
    <div class="max-w-xl mx-auto bg-purple-50 border border-purple-200 rounded-2xl sm:rounded-full p-3 sm:p-2 flex flex-col sm:flex-row items-center justify-between gap-3 shadow-sm">
        <div class="px-2 sm:px-4 text-xs sm:text-sm font-semibold text-gray-700 flex items-center justify-center sm:justify-start gap-2 text-center">
            <span class="text-purple-600">✓</span> {{ $textos['home_recetario_texto'] ?? 'Encuéntralos en nuestro recetario' }}
        </div>
        <a href="#" class="w-full sm:w-auto text-center bg-white hover:bg-gray-50 text-gray-900 font-bold px-6 py-2 rounded-full text-xs sm:text-sm shadow transition border border-gray-100">
            {{ $textos['home_recetario_btn'] ?? 'Descarga aquí' }}
        </a>
    </div>
</section>

<section id="contacto" class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-16">
    <h2 class="text-xl sm:text-2xl lg:text-3xl font-black text-center text-red-600 mb-6 sm:mb-8 tracking-tight">
        {{ $textos['home_contacto_titulo'] ?? 'ATENCIÓN AL CONSUMIDOR' }}
    </h2>

    <form id="contact-form" onsubmit="handleFormSubmit(event)" class="bg-gray-50 border border-gray-200 p-5 sm:p-8 rounded-2xl shadow-sm space-y-4">
        <div>
            <label class="block text-xs font-black text-gray-700 mb-1">
                {{ $textos['home_contacto_lbl_nombre'] ?? 'NOMBRE' }}
            </label>
            <input type="text" class="w-full border border-gray-300 rounded-lg p-2.5 sm:p-3 text-sm focus:outline-none focus:ring-2 focus:ring-amber-500 bg-white" required>
        </div>
        <div>
            <label class="block text-xs font-black text-gray-700 mb-1">
                {{ $textos['home_contacto_lbl_correo'] ?? 'CORREO ELECTRÓNICO' }}
            </label>
            <input type="email" class="w-full border border-gray-300 rounded-lg p-2.5 sm:p-3 text-sm focus:outline-none focus:ring-2 focus:ring-amber-500 bg-white" required>
        </div>
        <div>
            <label class="block text-xs font-black text-gray-700 mb-1">
                {{ $textos['home_contacto_lbl_celular'] ?? 'CELULAR' }}
            </label>
            <input type="tel" class="w-full border border-gray-300 rounded-lg p-2.5 sm:p-3 text-sm focus:outline-none focus:ring-2 focus:ring-amber-500 bg-white" required>
        </div>
        <div>
            <label class="block text-xs font-black text-gray-700 mb-1">
                {{ $textos['home_contacto_lbl_mensaje'] ?? 'DESCRIBE TU SOLICITUD O COMENTARIO' }}
            </label>
            <textarea rows="4" class="w-full border border-gray-300 rounded-lg p-2.5 sm:p-3 text-sm focus:outline-none focus:ring-2 focus:ring-amber-500 bg-white" required></textarea>
        </div>
        <button type="submit" class="w-full bg-[#f97316] hover:bg-[#ea580c] text-white font-bold py-3 sm:py-3.5 rounded-lg shadow transition uppercase tracking-wider text-xs sm:text-sm">
            {{ $textos['home_contacto_btn_enviar'] ?? 'ENVIAR' }}
        </button>
        <div id="form-success" class="hidden text-center text-green-600 font-bold text-sm mt-2">
            {{ $textos['home_contacto_exito'] ?? '¡Mensaje enviado con éxito! Nos pondremos en contacto pronto.' }}
        </div>
    </form>
</section>

@endsection

@push('scripts')
<script>
    function handleFormSubmit(event) {
        event.preventDefault();
        document.getElementById('form-success').classList.remove('hidden');
    }
</script>
@endpush