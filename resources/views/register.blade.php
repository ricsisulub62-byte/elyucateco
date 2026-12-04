@extends('layouts.app')

@section('titulopagina', $textos['registro_titulo_pagina'] ?? 'Crear Cuenta - El Yucateco')

@push('css')
<style>
    .register-card-shadow {
        box-shadow: 0 18px 40px -12px rgba(20, 67, 23, 0.22);
    }
</style>
@endpush

@section('content')
@php
    $rememberedName = $rememberedData['name']
        ?? request()->cookie('registro_name', '');
    $rememberedEmail = $rememberedData['email']
        ?? request()->cookie('registro_email', '');
@endphp

<div class="min-h-[75vh] flex items-center justify-center bg-gradient-to-br from-[#f7f5ef] via-[#fdfbf7] to-[#eef5ee] py-12 px-4 sm:px-6 lg:px-8">
    <div class="w-full max-w-md bg-[#fdfbf7] rounded-2xl register-card-shadow border-t-4 border-[#1b5e20] overflow-hidden">

        <div class="px-8 pt-8 pb-4 text-center">
            <span class="inline-block bg-[#1b5e20] text-white text-xs font-bold uppercase tracking-wider px-3.5 py-1 rounded-full mb-3">
                <i class="fa-solid fa-pepper-hot mr-1"></i> {{ $textos['registro_badge'] ?? 'Únete a la familia' }}
            </span>
            <h1 class="text-2xl font-extrabold text-[#1b5e20] tracking-tight">
                {{ $textos['registro_titulo'] ?? 'Crear Cuenta' }}
            </h1>
            <p class="text-sm text-gray-600 mt-1">
                {{ $textos['registro_subtitulo'] ?? 'Regístrate en El Yucateco' }}
            </p>
        </div>

        <form id="registerForm" class="px-8 pb-8 space-y-4" method="POST" action="{{ route('register.submit') }}">
            @csrf
            <!-- Hidden input for reCAPTCHA v3 token -->
            <input type="hidden" name="g-recaptcha-response" id="g-recaptcha-response-register">

            <!-- Status, error or validation messages -->
            <x-alert.status type="success" title="¡Listo!" class="text-center" />

            @if (session('error'))
                <x-alert.status type="danger" class="text-center">{{ session('error') }}</x-alert.status>
            @endif

            @if ($errors->any())
                <x-alert.status type="danger" class="text-center">{{ $errors->first() }}</x-alert.status>
            @endif

            <!-- Name -->
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-800 mb-1">
                    {{ $textos['registro_lbl_name'] ?? 'Nombre completo' }}
                </label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $rememberedName) }}"
                    placeholder="{{ $textos['registro_ph_name'] ?? 'Tu nombre' }}"
                    required
                    class="w-full px-4 py-2.5 bg-white border border-gray-300 rounded-lg text-gray-900 placeholder-gray-400 focus:outline-none focus:border-[#1b5e20] focus:ring-2 focus:ring-[#1b5e20]/20 transition"
                >
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-semibold text-gray-800 mb-1">
                    {{ $textos['registro_lbl_email'] ?? 'Correo electrónico' }}
                </label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email', $rememberedEmail) }}"
                    placeholder="{{ $textos['registro_ph_email'] ?? 'correo@ejemplo.com' }}"
                    required
                    class="w-full px-4 py-2.5 bg-white border border-gray-300 rounded-lg text-gray-900 placeholder-gray-400 focus:outline-none focus:border-[#1b5e20] focus:ring-2 focus:ring-[#1b5e20]/20 transition"
                >
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-sm font-semibold text-gray-800 mb-1">
                    {{ $textos['registro_lbl_password'] ?? 'Contraseña' }}
                </label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="{{ $textos['registro_ph_password'] ?? '••••••••' }}"
                    required
                    class="w-full px-4 py-2.5 bg-white border border-gray-300 rounded-lg text-gray-900 placeholder-gray-400 focus:outline-none focus:border-[#1b5e20] focus:ring-2 focus:ring-[#1b5e20]/20 transition"
                >
            </div>

            <!-- Confirm password -->
            <div>
                <label for="password_confirmation" class="block text-sm font-semibold text-gray-800 mb-1">
                    {{ $textos['registro_lbl_password_confirm'] ?? 'Confirmar contraseña' }}
                </label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="{{ $textos['registro_ph_password_confirm'] ?? '••••••••' }}"
                    required
                    class="w-full px-4 py-2.5 bg-white border border-gray-300 rounded-lg text-gray-900 placeholder-gray-400 focus:outline-none focus:border-[#1b5e20] focus:ring-2 focus:ring-[#1b5e20]/20 transition"
                >
            </div>

            <button
                type="submit"
                class="w-full py-3 px-4 bg-[#1b5e20] hover:bg-[#144317] active:scale-[0.99] text-white font-bold rounded-lg shadow-sm transition flex items-center justify-center gap-2 cursor-pointer"
            >
                <i class="fa-solid fa-user-plus"></i>
                <span>{{ $textos['registro_btn_submit'] ?? 'Registrarse' }}</span>
            </button>
        </form>

        <div class="bg-[#f4f1ea] px-8 py-4 text-center text-sm text-gray-600 border-t border-[#e8e3d9]">
            {{ $textos['registro_ya_tienes_cuenta'] ?? '¿Ya tienes cuenta?' }}
            <a href="{{ route('login') }}" class="font-bold text-[#d32f2f] hover:underline ml-1">
                {{ $textos['registro_login_link'] ?? 'Inicia sesión' }}
            </a>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script src="https://www.google.com/recaptcha/api.js?render={{ config('services.recaptcha.site_key') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const registerForm = document.getElementById('registerForm');
        const recaptchaInput = document.getElementById('g-recaptcha-response-register');

        if (registerForm && recaptchaInput) {
            registerForm.addEventListener('submit', function (e) {
                e.preventDefault();

                if (typeof grecaptcha === 'undefined') {
                    registerForm.submit();
                    return;
                }

                grecaptcha.ready(function () {
                    grecaptcha.execute('{{ config('services.recaptcha.site_key') }}', { action: 'register' }).then(function (token) {
                        recaptchaInput.value = token;
                        registerForm.submit();
                    });
                });
            });
        }
    });
</script>
@endpush