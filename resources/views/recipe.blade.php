@extends('layouts.app')

@section('titulopagina', $textos['recetas_titulo_pagina'] ?? 'Recetas - El Yucateco')

@push('css')
@endpush

@section('content')

<!-- Hero banner -->
<section class="relative w-full min-h-[70vh] sm:h-screen overflow-hidden flex items-center justify-center">
    <video
        class="absolute inset-0 w-full h-full object-cover z-0"
        autoplay
        loop
        muted
        playsinline
        poster="{{ asset('Imagenes/banner.jpg') }}"
    >
        <source src="{{ asset('Imagenes/VideoBanner/Video_Chile.mp4') }}" type="video/mp4">
        {{ $textos['recetas_video_no_soportado'] ?? 'Tu navegador no soporta el formato de video.' }}
    </video>

    <div class="absolute inset-0 bg-black/40 z-10"></div>

    <div class="relative z-20 flex flex-col items-center justify-center text-center text-white px-4 py-16">
        <h1 class="text-3xl sm:text-5xl md:text-6xl font-extrabold mb-3 leading-tight">
            {{ $textos['recetas_banner_titulo'] ?? 'Dale vida a tu comida.' }}
        </h1>
        <p class="text-sm sm:text-lg md:text-xl font-semibold tracking-wider uppercase">
            {{ $textos['recetas_banner_subtitulo'] ?? 'EL YUCATECO, EL REY DEL SABOR DESDE 1968®' }}
        </p>
    </div>
</section>

<!-- Section heading -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 sm:pt-16 pb-8 sm:pb-12 text-center">
    <h2 class="text-2xl sm:text-3xl md:text-4xl font-black text-gray-900 tracking-tight">
        {{ $textos['recetas_encabezado'] ?? 'Nuestras recetas más destacadas' }}
    </h2>
</div>

<!-- Recipe cards -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16 space-y-8 sm:space-y-12">

    <article class="bg-[#4d6658] rounded-3xl md:rounded-[2.5rem] p-6 sm:p-8 md:p-12 shadow-2xl">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-6 md:gap-8 items-center">
            <div class="md:col-span-5 flex justify-center">
                <img
                    src="{{ asset('Imagenes/Recetas/pollo.png') }}"
                    class="w-full max-w-sm md:max-w-full h-56 sm:h-64 md:h-72 rounded-2xl md:rounded-[1.8rem] shadow-md object-cover"
                    alt="{{ $textos['receta1_alt'] ?? 'Pollo con chabacano y habanero' }}"
                >
            </div>

            <div class="md:col-span-7 text-center md:text-left">
                <h3 class="text-xl sm:text-2xl md:text-3xl font-extrabold text-white mb-3 sm:mb-4">
                    {{ $textos['receta1_titulo'] ?? 'POLLO CON CHABACANO Y HABANERO' }}
                </h3>
                <p class="text-white/90 text-sm sm:text-base mb-6 leading-relaxed">
                    {{ $textos['receta1_texto'] ?? 'Calienta la mermelada, una vez que se haga líquida añade la salsa soya, el vinagre, el jengibre, el ajo y la Salsa Habanera Caribbean de El Yucateco...' }}
                </p>
                <a href="{{ asset('pdfs/pollo.pdf') }}" download class="inline-block w-full sm:w-auto text-center bg-red-600 hover:bg-red-700 text-white font-bold uppercase tracking-wider px-6 py-3 rounded-xl shadow-md transition text-xs sm:text-sm">
                    <i class="fa-solid fa-file-pdf mr-2"></i> {{ $textos['recetas_btn_pdf'] ?? 'Descargar PDF' }}
                </a>
            </div>
        </div>
    </article>

    <article class="bg-[#4d6658] rounded-3xl md:rounded-[2.5rem] p-6 sm:p-8 md:p-12 shadow-2xl">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-6 md:gap-8 items-center">
            <div class="md:col-span-5 flex justify-center">
                <img
                    src="{{ asset('Imagenes/Recetas/lomo.png') }}"
                    class="w-full max-w-sm md:max-w-full h-56 sm:h-64 md:h-72 rounded-2xl md:rounded-[1.8rem] shadow-md object-cover"
                    alt="{{ $textos['receta2_alt'] ?? 'Lomo a la crema con achiote' }}"
                >
            </div>

            <div class="md:col-span-7 text-center md:text-left">
                <h3 class="text-xl sm:text-2xl md:text-3xl font-extrabold text-white mb-3 sm:mb-4">
                    {{ $textos['receta2_titulo'] ?? 'LOMO A LA CREMA CON ACHIOTE' }}
                </h3>
                <p class="text-white/90 text-sm sm:text-base mb-6 leading-relaxed">
                    {{ $textos['receta2_texto'] ?? 'Combina en la licuadora el achiote, jugo de naranja, el vinagre, la cebolla y el ajo...' }}
                </p>
                <a href="{{ asset('pdfs/pollo.pdf') }}" download class="inline-block w-full sm:w-auto text-center bg-red-600 hover:bg-red-700 text-white font-bold uppercase tracking-wider px-6 py-3 rounded-xl shadow-md transition text-xs sm:text-sm">
                    <i class="fa-solid fa-file-pdf mr-2"></i> {{ $textos['recetas_btn_pdf'] ?? 'Descargar PDF' }}
                </a>
            </div>
        </div>
    </article>

    <article class="bg-[#4d6658] rounded-3xl md:rounded-[2.5rem] p-6 sm:p-8 md:p-12 shadow-2xl">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-6 md:gap-8 items-center">
            <div class="md:col-span-5 flex justify-center">
                <img
                    src="{{ asset('Imagenes/Recetas/costilla.png') }}"
                    class="w-full max-w-sm md:max-w-full h-56 sm:h-64 md:h-72 rounded-2xl md:rounded-[1.8rem] shadow-md object-cover"
                    alt="{{ $textos['receta3_alt'] ?? 'Rack de costillas con achiote' }}"
                >
            </div>

            <div class="md:col-span-7 text-center md:text-left">
                <h3 class="text-xl sm:text-2xl md:text-3xl font-extrabold text-white mb-3 sm:mb-4">
                    {{ $textos['receta3_titulo'] ?? 'RACK DE COSTILLAS CON ACHIOTE' }}
                </h3>
                <p class="text-white/90 text-sm sm:text-base mb-6 leading-relaxed">
                    {{ $textos['receta3_texto'] ?? 'Combina el achiote, el jugo de piña, el vinagre, la sal, el ajo, la pimienta, mezcla todo muy bien con un batidor de globo...' }}
                </p>
                <a href="{{ asset('pdfs/pollo.pdf') }}" download class="inline-block w-full sm:w-auto text-center bg-red-600 hover:bg-red-700 text-white font-bold uppercase tracking-wider px-6 py-3 rounded-xl shadow-md transition text-xs sm:text-sm">
                    <i class="fa-solid fa-file-pdf mr-2"></i> {{ $textos['recetas_btn_pdf'] ?? 'Descargar PDF' }}
                </a>
            </div>
        </div>
    </article>

    <article class="bg-[#4d6658] rounded-3xl md:rounded-[2.5rem] p-6 sm:p-8 md:p-12 shadow-2xl">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-6 md:gap-8 items-center">
            <div class="md:col-span-5 flex justify-center">
                <img
                    src="{{ asset('Imagenes/Recetas/camaron.png') }}"
                    class="w-full max-w-sm md:max-w-full h-56 sm:h-64 md:h-72 rounded-2xl md:rounded-[1.8rem] shadow-md object-cover"
                    alt="{{ $textos['receta4_alt'] ?? 'Camarones con habanero' }}"
                >
            </div>

            <div class="md:col-span-7 text-center md:text-left">
                <h3 class="text-xl sm:text-2xl md:text-3xl font-extrabold text-white mb-3 sm:mb-4">
                    {{ $textos['receta4_titulo'] ?? 'CAMARONES CON HABANERO' }}
                </h3>
                <p class="text-white/90 text-sm sm:text-base mb-6 leading-relaxed">
                    {{ $textos['receta4_texto'] ?? 'Calienta el aceite, fríe los ajos hasta que se doren, pásalos a la licuadora o a un procesador con todo y el aceite, añade la salsa picante, el cilantro, el jugo de limón...' }}
                </p>
                <a href="{{ asset('pdfs/pollo.pdf') }}" download class="inline-block w-full sm:w-auto text-center bg-red-600 hover:bg-red-700 text-white font-bold uppercase tracking-wider px-6 py-3 rounded-xl shadow-md transition text-xs sm:text-sm">
                    <i class="fa-solid fa-file-pdf mr-2"></i> {{ $textos['recetas_btn_pdf'] ?? 'Descargar PDF' }}
                </a>
            </div>
        </div>
    </article>

</div>
@endsection

@push('scripts')
@endpush