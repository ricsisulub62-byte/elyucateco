@extends('layouts.app')

@section('titulopagina', $textos['carrito_titulo_pagina'] ?? 'Mi Carrito - El Yucateco')

@section('content')
<div class="min-h-[75vh] bg-[#fdfbf7] py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-6xl mx-auto">
        
        <!-- Header -->
        <div class="flex items-center justify-between border-b border-gray-200 pb-5 mb-8">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-[#1b5e20] tracking-tight">
                    <i class="fa-solid fa-cart-shopping mr-2 text-[#ea580c]"></i> {{ $textos['carrito_encabezado'] ?? 'Tu Carrito de Compras' }}
                </h1>
                <p class="text-sm text-gray-600 mt-1">
                    {{ $textos['carrito_subtitulo'] ?? 'Revisa tus salsas y condimentos antes de finalizar tu pedido' }}
                </p>
            </div>
            <a href="{{ route('tienda') }}" class="text-sm font-bold text-[#1b5e20] hover:underline">
                <i class="fa-solid fa-arrow-left mr-1"></i> {{ $textos['carrito_seguir_comprando'] ?? 'Seguir comprando' }}
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <!-- Cart items list -->
            <div class="lg:col-span-8 space-y-4">
                
                <!-- Item 1 -->
                <div class="bg-white rounded-2xl p-4 sm:p-6 shadow-sm border border-gray-100 flex flex-col sm:flex-row items-center gap-4">
                    <img src="{{ asset('Imagenes/Logo/logo.png') }}"
                         alt="{{ $textos['carrito_item1_alt'] ?? 'Salsa Habanera Verde' }}"
                         class="w-20 h-20 object-contain rounded-xl bg-gray-50 p-2">
                    
                    <div class="flex-1 text-center sm:text-left">
                        <h3 class="font-bold text-gray-900 text-lg">
                            {{ $textos['carrito_item1_nombre'] ?? 'Salsa Habanera Verde 120ml' }}
                        </h3>
                        <p class="text-xs text-gray-500">
                            {{ $textos['carrito_item1_desc'] ?? 'Picor medio • Clásica de El Yucateco' }}
                        </p>
                        <p class="font-extrabold text-[#1b5e20] mt-1">
                            {{ $textos['carrito_item1_precio_unit'] ?? '$45.00 MXN' }}
                        </p>
                    </div>

                    <div class="flex items-center border border-gray-300 rounded-full px-3 py-1 bg-gray-50">
                        <button type="button" class="text-gray-600 hover:text-red-600 font-bold px-2">-</button>
                        <span class="px-3 font-bold text-sm text-gray-900">2</span>
                        <button type="button" class="text-gray-600 hover:text-[#1b5e20] font-bold px-2">+</button>
                    </div>

                    <div class="flex items-center gap-4">
                        <span class="font-extrabold text-gray-900">
                            {{ $textos['carrito_item1_subtotal'] ?? '$90.00' }}
                        </span>
                        <button type="button"
                                title="{{ $textos['carrito_btn_eliminar'] ?? 'Eliminar producto' }}"
                                class="text-gray-400 hover:text-red-600 transition">
                            <i class="fa-solid fa-trash-can"></i>
                        </button>
                    </div>
                </div>

                <!-- Item 2 -->
                <div class="bg-white rounded-2xl p-4 sm:p-6 shadow-sm border border-gray-100 flex flex-col sm:flex-row items-center gap-4">
                    <img src="{{ asset('Imagenes/Logo/logo.png') }}"
                         alt="{{ $textos['carrito_item2_alt'] ?? 'Salsa Kutbil-Ik' }}"
                         class="w-20 h-20 object-contain rounded-xl bg-gray-50 p-2">
                    
                    <div class="flex-1 text-center sm:text-left">
                        <h3 class="font-bold text-gray-900 text-lg">
                            {{ $textos['carrito_item2_nombre'] ?? 'Salsa Kutbil-Ik (XXXtra Picante) 120ml' }}
                        </h3>
                        <p class="text-xs text-gray-500">
                            {{ $textos['carrito_item2_desc'] ?? 'Picor intenso • Receta maya tradicional' }}
                        </p>
                        <p class="font-extrabold text-[#1b5e20] mt-1">
                            {{ $textos['carrito_item2_precio_unit'] ?? '$52.00 MXN' }}
                        </p>
                    </div>

                    <div class="flex items-center border border-gray-300 rounded-full px-3 py-1 bg-gray-50">
                        <button type="button" class="text-gray-600 hover:text-red-600 font-bold px-2">-</button>
                        <span class="px-3 font-bold text-sm text-gray-900">1</span>
                        <button type="button" class="text-gray-600 hover:text-[#1b5e20] font-bold px-2">+</button>
                    </div>

                    <div class="flex items-center gap-4">
                        <span class="font-extrabold text-gray-900">
                            {{ $textos['carrito_item2_subtotal'] ?? '$52.00' }}
                        </span>
                        <button type="button"
                                title="{{ $textos['carrito_btn_eliminar'] ?? 'Eliminar producto' }}"
                                class="text-gray-400 hover:text-red-600 transition">
                            <i class="fa-solid fa-trash-can"></i>
                        </button>
                    </div>
                </div>

            </div>

            <!-- Order summary -->
            <div class="lg:col-span-4">
                <div class="bg-white rounded-2xl p-6 shadow-md border-t-4 border-[#ea580c] sticky top-28">
                    <h2 class="text-lg font-extrabold text-gray-900 mb-4">
                        {{ $textos['carrito_resumen_titulo'] ?? 'Resumen del Pedido' }}
                    </h2>
                    
                    <div class="space-y-3 text-sm border-b border-gray-200 pb-4">
                        <div class="flex justify-between text-gray-600">
                            <span>{{ $textos['carrito_lbl_subtotal'] ?? 'Subtotal (3 productos)' }}</span>
                            <span class="font-semibold text-gray-900">
                                {{ $textos['carrito_val_subtotal'] ?? '$142.00 MXN' }}
                            </span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>{{ $textos['carrito_lbl_envio'] ?? 'Envío estimado' }}</span>
                            <span class="font-semibold text-[#1b5e20]">
                                {{ $textos['carrito_val_envio'] ?? '$60.00 MXN' }}
                            </span>
                        </div>
                    </div>

                    <div class="flex justify-between items-center py-4">
                        <span class="text-base font-bold text-gray-900">
                            {{ $textos['carrito_lbl_total'] ?? 'Total a pagar' }}
                        </span>
                        <span class="text-2xl font-extrabold text-[#1b5e20]">
                            {{ $textos['carrito_val_total'] ?? '$202.00 MXN' }}
                        </span>
                    </div>

                    <a href="{{ route('pago') }}"
                       style="background-color: #ea580c;"
                       class="w-full mt-2 inline-flex items-center justify-center gap-2 hover:bg-[#c2410c] text-white font-bold text-sm uppercase tracking-wider py-3.5 px-6 rounded-full shadow-md transition">
                        <span>{{ $textos['carrito_btn_pagar'] ?? 'Proceder al Pago' }}</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                    <p class="text-xs text-gray-400 text-center mt-4">
                        <i class="fa-solid fa-shield-halved mr-1 text-[#1b5e20]"></i> {{ $textos['carrito_seguridad'] ?? 'Pago 100% seguro y protegido' }}
                    </p>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection