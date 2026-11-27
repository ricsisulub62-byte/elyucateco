@extends('layouts.app')

@section('titulopagina', $textos['registro_titulo_pagina'] ?? 'Registrarse - El Yucateco')

@push('css')
<style>
    .registro-card-shadow {
        box-shadow: 0 18px 40px -12px rgba(20, 67, 23, 0.22);
    }
</style>
@endpush

@section('content')
<div class="min-h-[75vh] flex items-center justify-center bg-gradient-to-br from-[#f7f5ef] via-[#fdfbf7] to-[#eef5ee] py-12 px-4 sm:px-6 lg:px-8">
    <div class="w-full max-w-md bg-[#fdfbf7] rounded-2xl registro-card-shadow border-t-4 border-[#d32f2f] overflow-hidden">
        
    
        <div class="px-8 pt-8 pb-4 text-center">
            <span class="inline-block bg-[#d32f2f] text-white text-xs font-bold uppercase tracking-wider px-3.5 py-1 rounded-full mb-3">
                <i class="fa-solid fa-pepper-hot mr-1"></i> {{ $textos['registro_badge'] ?? 'El Rey del Sabor' }}
            </span>
            <h1 class="text-2xl font-extrabold text-[#1b5e20] tracking-tight">
                {{ $textos['registro_marca'] ?? 'El Yucateco' }}
            </h1>
            <p class="text-sm text-gray-600 mt-1">
                {{ $textos['registro_subtitulo'] ?? 'Crea tu cuenta para comprar en línea' }}
            </p>
        </div>

   
        <form id="formRegistro" class="px-8 pb-8 space-y-4" method="POST" action="{{ route('registro.store') }}">
            @csrf

        
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-800 mb-1.5">
                    {{ $textos['registro_lbl_nombre'] ?? 'Nombre completo' }}
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-gray-400">
                        <i class="fa-solid fa-user"></i>
                    </span>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="{{ $textos['registro_ph_nombre'] ?? 'Ej. Juan Pérez' }}"
                        required
                        class="w-full pl-10 pr-4 py-2.5 bg-white border border-gray-300 rounded-lg text-gray-900 placeholder-gray-400 focus:outline-none focus:border-[#1b5e20] focus:ring-2 focus:ring-[#1b5e20]/20 transition"
                    >
                </div>
            </div>

          
            <div>
                <label for="email" class="block text-sm font-semibold text-gray-800 mb-1.5">
                    {{ $textos['registro_lbl_correo'] ?? 'Correo electrónico' }}
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-gray-400">
                        <i class="fa-solid fa-envelope"></i>
                    </span>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="{{ $textos['registro_ph_correo'] ?? 'correo@ejemplo.com' }}"
                        required
                        class="w-full pl-10 pr-4 py-2.5 bg-white border border-gray-300 rounded-lg text-gray-900 placeholder-gray-400 focus:outline-none focus:border-[#1b5e20] focus:ring-2 focus:ring-[#1b5e20]/20 transition"
                    >
                </div>
            </div>

          
            <div>
                <label for="password" class="block text-sm font-semibold text-gray-800 mb-1.5">
                    {{ $textos['registro_lbl_password'] ?? 'Contraseña' }}
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-gray-400">
                        <i class="fa-solid fa-lock"></i>
                    </span>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="{{ $textos['registro_ph_password'] ?? '••••••••' }}"
                        required
                        class="w-full pl-10 pr-11 py-2.5 bg-white border border-gray-300 rounded-lg text-gray-900 placeholder-gray-400 focus:outline-none focus:border-[#1b5e20] focus:ring-2 focus:ring-[#1b5e20]/20 transition"
                    >
                    <button
                        type="button"
                        id="togglePassword"
                        aria-label="{{ $textos['registro_aria_toggle_password'] ?? 'Mostrar u ocultar contraseña' }}"
                        class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-gray-500 hover:text-[#1b5e20] transition"
                    >
                        <i id="iconoPassword" class="fa-solid fa-eye"></i>
                    </button>
                </div>
            </div>

          
            <div>
                <label for="password_confirmation" class="block text-sm font-semibold text-gray-800 mb-1.5">
                    {{ $textos['registro_lbl_confirmar'] ?? 'Confirmar contraseña' }}
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-gray-400">
                        <i class="fa-solid fa-lock"></i>
                    </span>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="{{ $textos['registro_ph_confirmar'] ?? '••••••••' }}"
                        required
                        class="w-full pl-10 pr-4 py-2.5 bg-white border border-gray-300 rounded-lg text-gray-900 placeholder-gray-400 focus:outline-none focus:border-[#1b5e20] focus:ring-2 focus:ring-[#1b5e20]/20 transition"
                    >
                </div>
            </div>

           
            @if($errors->any())
                <div class="rounded-lg bg-red-100 text-red-700 border border-red-200 px-4 py-3 text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

          
            <button
                type="submit"
                class="w-full py-3 px-4 bg-[#1b5e20] hover:bg-[#144317] active:scale-[0.99] text-white font-bold rounded-lg shadow-sm transition flex items-center justify-center gap-2 mt-2"
            >
                <i class="fa-solid fa-user-plus"></i>
                <span>{{ $textos['registro_btn_submit'] ?? 'Crear Cuenta' }}</span>
            </button>
        </form>

        <!-- Pie de tarjeta -->
        <div class="bg-[#f4f1ea] px-8 py-4 text-center text-sm text-gray-600 border-t border-[#e8e3d9]">
            {{ $textos['registro_ya_tienes_cuenta'] ?? '¿Ya tienes una cuenta?' }}
            <a href="{{ route('login') }}" class="font-bold text-[#1b5e20] hover:underline ml-1">
                {{ $textos['registro_login_link'] ?? 'Inicia sesión aquí' }}
            </a>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggleBtn = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const iconoPassword = document.getElementById('iconoPassword');

        if (toggleBtn && passwordInput) {
            toggleBtn.addEventListener('click', function () {
                const esPassword = passwordInput.type === 'password';
                passwordInput.type = esPassword ? 'text' : 'password';
                iconoPassword.classList.toggle('fa-eye', !esPassword);
                iconoPassword.classList.toggle('fa-eye-slash', esPassword);
            });
        }
    });
</script>
@endpush