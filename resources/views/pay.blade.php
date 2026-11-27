@extends('layouts.app')

@section('titulopagina', $textos['pago_titulo_pagina'] ?? 'Finalizar Compra - El Yucateco')

@section('content')
<div class="min-h-[75vh] bg-[#fdfbf7] py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-6xl mx-auto">

       
        <div class="mb-8">
            <a href="{{ route('carrito') }}" class="text-sm font-bold text-[#1b5e20] hover:underline">
                <i class="fa-solid fa-arrow-left mr-1"></i> {{ $textos['pago_volver_carrito'] ?? 'Volver al carrito' }}
            </a>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 mt-2">
                {{ $textos['pago_encabezado'] ?? 'Finalizar Compra' }}
            </h1>
        </div>

        <form action="#" method="POST" id="formPago" class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            @csrf

        
            <div class="lg:col-span-7 space-y-6">
                
             
                <div class="bg-white rounded-2xl p-6 sm:p-8 shadow-sm border border-gray-100">
                    <h2 class="text-lg font-extrabold text-[#1b5e20] mb-4 flex items-center gap-2">
                        <span class="w-7 h-7 rounded-full bg-[#1b5e20] text-white text-xs flex items-center justify-center">1</span>
                        {{ $textos['pago_paso1_titulo'] ?? 'Dirección de Envío' }}
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-semibold text-gray-700 mb-1">
                                {{ $textos['pago_lbl_nombre'] ?? 'Nombre completo' }}
                            </label>
                            <input type="text" name="nombre" value="{{ auth()->user()->name ?? '' }}" required
                                   placeholder="{{ $textos['pago_ph_nombre'] ?? 'Ej. Juan Pérez' }}"
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:outline-none focus:border-[#1b5e20]">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">
                                {{ $textos['pago_lbl_telefono'] ?? 'Teléfono' }}
                            </label>
                            <input type="tel" name="telefono" required
                                   placeholder="{{ $textos['pago_ph_telefono'] ?? '999 123 4567' }}"
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:outline-none focus:border-[#1b5e20]">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">
                                {{ $textos['pago_lbl_cp'] ?? 'Código Postal' }}
                            </label>
                            <input type="text" name="cp" required
                                   placeholder="{{ $textos['pago_ph_cp'] ?? '97000' }}"
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:outline-none focus:border-[#1b5e20]">
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-sm font-semibold text-gray-700 mb-1">
                                {{ $textos['pago_lbl_direccion'] ?? 'Calle y número' }}
                            </label>
                            <input type="text" name="direccion" required
                                   placeholder="{{ $textos['pago_ph_direccion'] ?? 'Calle 60 #123 x 45 y 47' }}"
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:outline-none focus:border-[#1b5e20]">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">
                                {{ $textos['pago_lbl_colonia'] ?? 'Colonia' }}
                            </label>
                            <input type="text" name="colonia" required
                                   placeholder="{{ $textos['pago_ph_colonia'] ?? 'Centro' }}"
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:outline-none focus:border-[#1b5e20]">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">
                                {{ $textos['pago_lbl_ciudad'] ?? 'Ciudad / Estado' }}
                            </label>
                            <input type="text" name="ciudad"
                                   value="{{ $textos['pago_val_ciudad'] ?? 'Mérida, Yucatán' }}" required
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:outline-none focus:border-[#1b5e20]">
                        </div>
                    </div>
                </div>

             
                <div class="bg-white rounded-2xl p-6 sm:p-8 shadow-sm border border-gray-100">
                    <h2 class="text-lg font-extrabold text-[#1b5e20] mb-4 flex items-center gap-2">
                        <span class="w-7 h-7 rounded-full bg-[#1b5e20] text-white text-xs flex items-center justify-center">2</span>
                        {{ $textos['pago_paso2_titulo'] ?? 'Método de Pago' }}
                    </h2>

                    <div class="space-y-3 mb-5">
                        <label class="flex items-center justify-between p-3.5 border border-gray-300 rounded-xl cursor-pointer hover:border-[#1b5e20]">
                            <div class="flex items-center gap-3">
                                <input type="radio" name="metodo_pago" value="tarjeta" checked onchange="toggleTarjeta(true)" class="text-[#1b5e20]">
                                <span class="font-bold text-sm text-gray-900">
                                    {{ $textos['pago_metodo_tarjeta'] ?? 'Tarjeta de Crédito o Débito' }}
                                </span>
                            </div>
                            <div class="flex gap-2 text-lg text-gray-600">
                                <i class="fa-brands fa-cc-visa"></i>
                                <i class="fa-brands fa-cc-mastercard"></i>
                            </div>
                        </label>

                        <label class="flex items-center justify-between p-3.5 border border-gray-300 rounded-xl cursor-pointer hover:border-[#1b5e20]">
                            <div class="flex items-center gap-3">
                                <input type="radio" name="metodo_pago" value="transferencia" onchange="toggleTarjeta(false)" class="text-[#1b5e20]">
                                <span class="font-bold text-sm text-gray-900">
                                    {{ $textos['pago_metodo_spei'] ?? 'Transferencia Bancaria (SPEI)' }}
                                </span>
                            </div>
                            <i class="fa-solid fa-building-columns text-gray-600"></i>
                        </label>
                    </div>

            
                    <div id="datosTarjeta" class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-3 border-t border-gray-100">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold uppercase text-gray-600 mb-1">
                                {{ $textos['pago_lbl_num_tarjeta'] ?? 'Número de tarjeta' }}
                            </label>
                            <input type="text"
                                   placeholder="{{ $textos['pago_ph_num_tarjeta'] ?? '0000 0000 0000 0000' }}" maxlength="19"
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:outline-none focus:border-[#1b5e20]">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-gray-600 mb-1">
                                {{ $textos['pago_lbl_expiracion'] ?? 'Fecha de expiración' }}
                            </label>
                            <input type="text"
                                   placeholder="{{ $textos['pago_ph_expiracion'] ?? 'MM/AA' }}" maxlength="5"
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:outline-none focus:border-[#1b5e20]">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-gray-600 mb-1">
                                {{ $textos['pago_lbl_cvv'] ?? 'CVV' }}
                            </label>
                            <input type="password"
                                   placeholder="{{ $textos['pago_ph_cvv'] ?? '123' }}" maxlength="4"
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:outline-none focus:border-[#1b5e20]">
                        </div>
                    </div>
                </div>

            </div>

       
            <div class="lg:col-span-5">
                <div class="bg-white rounded-2xl p-6 sm:p-8 shadow-md border-t-4 border-[#1b5e20] sticky top-28">
                    <h2 class="text-lg font-extrabold text-gray-900 mb-4">
                        {{ $textos['pago_resumen_titulo'] ?? 'Tu Pedido' }}
                    </h2>

                    <div class="space-y-3 border-b border-gray-200 pb-4 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-700">
                                {{ $textos['pago_item1_nombre'] ?? '2x Salsa Habanera Verde 120ml' }}
                            </span>
                            <span class="font-bold">
                                {{ $textos['pago_item1_precio'] ?? '$90.00' }}
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-700">
                                {{ $textos['pago_item2_nombre'] ?? '1x Salsa Kutbil-Ik 120ml' }}
                            </span>
                            <span class="font-bold">
                                {{ $textos['pago_item2_precio'] ?? '$52.00' }}
                            </span>
                        </div>
                    </div>

                    <div class="space-y-2 border-b border-gray-200 py-4 text-sm">
                        <div class="flex justify-between text-gray-600">
                            <span>{{ $textos['pago_lbl_subtotal'] ?? 'Subtotal' }}</span>
                            <span>{{ $textos['pago_val_subtotal'] ?? '$142.00 MXN' }}</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>{{ $textos['pago_lbl_envio'] ?? 'Envío' }}</span>
                            <span>{{ $textos['pago_val_envio'] ?? '$60.00 MXN' }}</span>
                        </div>
                    </div>

                    <div class="flex justify-between items-center py-4">
                        <span class="text-base font-bold text-gray-900">
                            {{ $textos['pago_lbl_total'] ?? 'Total' }}
                        </span>
                        <span class="text-2xl font-extrabold text-[#1b5e20]">
                            {{ $textos['pago_val_total'] ?? '$202.00 MXN' }}
                        </span>
                    </div>

                    <button type="submit"
                            style="background-color: #ea580c;"
                            class="w-full py-3.5 px-6 rounded-full text-white font-bold text-sm uppercase tracking-wider shadow-md hover:bg-[#c2410c] transition flex items-center justify-center gap-2">
                        <i class="fa-solid fa-lock"></i>
                        <span>{{ $textos['pago_btn_confirmar'] ?? 'Confirmar y Pagar' }}</span>
                    </button>
                </div>
            </div>

        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function toggleTarjeta(mostrar) {
        const divTarjeta = document.getElementById('datosTarjeta');
        if (divTarjeta) {
            divTarjeta.style.display = mostrar ? 'grid' : 'none';
        }
    }
</script>
@endpush