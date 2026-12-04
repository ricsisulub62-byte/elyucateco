@extends('layouts.app')

@section('titulopagina', $textos['nosotros_titulo_pagina'] ?? 'Nosotros - El Yucateco')

@push('css')
@endpush

@section('content')
<div class="bg-[#f2f4f7] min-h-screen pt-24 sm:pt-28 pb-12 sm:pb-16 px-4 sm:px-6 lg:px-8">
    <div class="max-w-6xl mx-auto space-y-6 sm:space-y-8">

        <!-- About us section -->
        <section class="bg-[#4d6658] rounded-3xl md:rounded-[2.5rem] p-6 sm:p-8 md:p-10 shadow-xl">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-6 md:gap-10 items-center">

                <div class="md:col-span-5">
                    <img
                        src="{{ asset('Imagenes/Body/nosotros.png') }}"
                        alt="{{ $textos['nosotros_quienes_titulo'] ?? '¿Quiénes somos?' }}"
                        class="w-full max-w-sm md:max-w-full h-auto object-cover rounded-2xl md:rounded-[1.8rem] shadow-md mx-auto"
                    >
                </div>

                <div class="md:col-span-7 text-center md:text-left">
                    <h2 class="text-2xl sm:text-3xl font-bold text-white mb-4">
                        {{ $textos['nosotros_quienes_titulo'] ?? '¿Quiénes somos?' }}
                    </h2>
                    <p class="text-white/90 text-sm sm:text-base leading-relaxed mb-6">
                        {{ $textos['nosotros_quienes_texto'] ?? 'Somos una empresa fundada en 1968 por el Sr. Priamo J. Gamboa, que comenzó como un pequeño negocio familiar dedicado a la elaboración de salsas caseras de chile habanero en Mérida Yucatán. Con el paso de los años, gracias a su calidad y sabor auténtico, la empresa ha crecido hasta convertirse en una marca reconocida a nivel mundial. Actualmente, EL YUCATECO SALSAS Y CONDIMENTOS es pionera en la producción y exportación de salsas picantes de chile habanero, además de una amplia variedad de productos tradicionales mexicanos. Sus productos han conquistado los mercados de Estados Unidos, Europa, Asia y Oceanía, llevando el auténtico sabor de México a distintos rincones del mundo. El compromiso de la empresa con la innovación y la calidad ha permitido que sus salsas sean apreciadas tanto por consumidores habituales como por chefs y amantes de la gastronomía picante. A través de su constante expansión y desarrollo de nuevos sabores, EL YUCATECO SALSAS Y CONDIMENTOS continúa posicionándose como una de las marcas líderes en el mercado de salsas y condimentos de origen mexicano.' }}
                    </p>

                    <a href="#contacto" class="inline-block w-full sm:w-auto text-center bg-[#ff0000] hover:bg-red-700 transition-colors text-white uppercase font-bold text-sm sm:text-base px-8 py-3 rounded-xl shadow-md tracking-wider">
                        {{ $textos['nosotros_btn_contacto'] ?? 'Contáctanos' }}
                    </a>
                </div>

            </div>
        </section>

        <!-- Vision section -->
        <section class="bg-[#4d6658] rounded-3xl md:rounded-[2.5rem] p-6 sm:p-8 md:p-10 shadow-xl">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-6 md:gap-10 items-center">

                <div class="md:col-span-5">
                    <img
                        src="{{ asset('Imagenes/Body/vision.png') }}"
                        alt="{{ $textos['nosotros_vision_titulo'] ?? 'Visión' }}"
                        class="w-full max-w-sm md:max-w-full h-auto object-cover rounded-2xl md:rounded-[1.8rem] shadow-md mx-auto"
                    >
                </div>

                <div class="md:col-span-7 text-center md:text-left">
                    <h2 class="text-2xl sm:text-3xl font-bold text-white mb-4">
                        {{ $textos['nosotros_vision_titulo'] ?? 'Visión' }}
                    </h2>
                    <p class="text-white/90 text-sm sm:text-base leading-relaxed">
                        {{ $textos['nosotros_vision_texto'] ?? 'Ofrecer productos alimenticios con sabores tradicionales con calidad y pureza, que aporten experiencias únicas a tus momentos de consumo.' }}
                    </p>
                </div>

            </div>
        </section>

        <!-- Mission section -->
        <section class="bg-[#4d6658] rounded-3xl md:rounded-[2.5rem] p-6 sm:p-8 md:p-10 shadow-xl">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-6 md:gap-10 items-center">

                <div class="md:col-span-5">
                    <img
                        src="{{ asset('Imagenes/Body/mision.png') }}"
                        alt="{{ $textos['nosotros_mision_titulo'] ?? 'Misión' }}"
                        class="w-full max-w-sm md:max-w-full h-auto object-cover rounded-2xl md:rounded-[1.8rem] shadow-md mx-auto"
                    >
                </div>

                <div class="md:col-span-7 text-center md:text-left">
                    <h2 class="text-2xl sm:text-3xl font-bold text-white mb-4">
                        {{ $textos['nosotros_mision_titulo'] ?? 'Misión' }}
                    </h2>
                    <p class="text-white/90 text-sm sm:text-base leading-relaxed">
                        {{ $textos['nosotros_mision_texto'] ?? 'Que nuestra marca sea reconocida a nivel mundial fomentando los diversos usos de nuestros productos en los consumidores de modo sustentable a través de la innovación, desarrollo de sus socios comerciales, colaboradores e inversionistas.' }}
                    </p>
                </div>

            </div>
        </section>

    </div>
</div>
@endsection

@push('scripts')
@endpush