@extends('layouts.app')

@section('titulopagina', $textos['login_titulo_pagina'] ?? 'Iniciar Sesión - El Yucateco')

@push('css')
<style>
    .login-card-shadow {
        box-shadow: 0 18px 40px -12px rgba(20, 67, 23, 0.22);
    }
</style>
@endpush

@section('content')
@php
    $usuarioRecordado = $recordarUsuario
        ?? request()->cookie('ultimo_usuario_login', request()->cookie('login_usuario_intento', ''));
    $recordarMarcado = old('recordar')
        || (request()->isMethod('get') && empty(old()) && request()->hasCookie('ultimo_usuario_login'));
@endphp

<div class="min-h-[75vh] flex items-center justify-center bg-gradient-to-br from-[#f7f5ef] via-[#fdfbf7] to-[#eef5ee] py-12 px-4 sm:px-6 lg:px-8">
    <div class="w-full max-w-md bg-[#fdfbf7] rounded-2xl login-card-shadow border-t-4 border-[#d32f2f] overflow-hidden">

        <div class="px-8 pt-8 pb-4 text-center">
            <span class="inline-block bg-[#d32f2f] text-white text-xs font-bold uppercase tracking-wider px-3.5 py-1 rounded-full mb-3">
                <i class="fa-solid fa-pepper-hot mr-1"></i> {{ $textos['login_badge'] ?? 'El Rey del Sabor' }}
            </span>
            <h1 class="text-2xl font-extrabold text-[#1b5e20] tracking-tight">
                {{ $textos['login_marca'] ?? 'El Yucateco' }}
            </h1>
            <p class="text-sm text-gray-600 mt-1">
                {{ $textos['login_subtitulo'] ?? 'Inicia sesión en tu cuenta' }}
            </p>
        </div>

        <!-- Formulario conectado a HomeController@login -->
        <form id="formLogin" class="px-8 pb-8 space-y-5" method="POST" action="{{ route('login.submit') }}">
            @csrf
            <!-- Campo oculto donde se guardará el token de reCAPTCHA v3 -->
            <input type="hidden" name="g-recaptcha-response" id="g-recaptcha-response">

            <!-- Alerta de éxito (desde RegistroController o HomeController) -->
            <x-alert.status type="success" title="¡Listo!" class="text-center" />

            <!-- Usuario o Correo -->
            <div>
                <label for="usuario" class="block text-sm font-semibold text-gray-800 mb-1.5">
                    {{ $textos['login_lbl_usuario'] ?? 'Correo electrónico o Usuario' }}
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-gray-400">
                        <i class="fa-solid fa-envelope"></i>
                    </span>
                    <input
                        type="text"
                        id="usuario"
                        name="usuario"
                        value="{{ old('usuario', $usuarioRecordado) }}"
                        placeholder="{{ $textos['login_ph_usuario'] ?? 'ej. admin@elyucateco.com' }}"
                        required
                        class="w-full pl-10 pr-4 py-2.5 bg-white border border-gray-300 rounded-lg text-gray-900 placeholder-gray-400 focus:outline-none focus:border-[#1b5e20] focus:ring-2 focus:ring-[#1b5e20]/20 transition"
                    >
                </div>
            </div>

            <!-- Contraseña -->
            <div>
                <label for="password" class="block text-sm font-semibold text-gray-800 mb-1.5">
                    {{ $textos['login_lbl_password'] ?? 'Contraseña' }}
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-gray-400">
                        <i class="fa-solid fa-lock"></i>
                    </span>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="{{ $textos['login_ph_password'] ?? '••••••••' }}"
                        required
                        class="w-full pl-10 pr-11 py-2.5 bg-white border border-gray-300 rounded-lg text-gray-900 placeholder-gray-400 focus:outline-none focus:border-[#1b5e20] focus:ring-2 focus:ring-[#1b5e20]/20 transition"
                    >
                    <button
                        type="button"
                        id="togglePassword"
                        aria-label="{{ $textos['login_aria_toggle_password'] ?? 'Mostrar u ocultar contraseña' }}"
                        class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-gray-500 hover:text-[#1b5e20] transition"
                    >
                        <i id="iconoPassword" class="fa-solid fa-eye"></i>
                    </button>
                </div>
            </div>

            <!-- Recordar y Recuperar -->
            <div class="flex items-center justify-between text-sm">
                <label class="inline-flex items-center gap-2 text-gray-600 cursor-pointer select-none">
                    <input
                        type="checkbox"
                        id="recordar"
                        name="recordar"
                        {{ $recordarMarcado ? 'checked' : '' }}
                        class="rounded border-gray-300 text-[#1b5e20] focus:ring-[#1b5e20]"
                    >
                    <span>{{ $textos['login_recordarme'] ?? 'Recordarme' }}</span>
                </label>

                <a href="#" class="font-semibold text-[#d32f2f] hover:underline">
                    {{ $textos['login_olvide_password'] ?? '¿Olvidaste tu contraseña?' }}
                </a>
            </div>

            <button
                type="submit"
                class="w-full py-3 px-4 bg-[#1b5e20] hover:bg-[#144317] active:scale-[0.99] text-white font-bold rounded-lg shadow-sm transition flex items-center justify-center gap-2"
            >
                <i class="fa-solid fa-right-to-bracket"></i>
                <span>{{ $textos['login_btn_submit'] ?? 'Iniciar Sesión' }}</span>
            </button>

            <!-- Mensajes de error -->
            @if (session('error'))
                <x-alert.status type="danger" class="text-center">{{ session('error') }}</x-alert.status>
            @endif

            @if ($errors->any())
                <x-alert.status type="danger" class="text-center">{{ $errors->first() }}</x-alert.status>
            @endif
        </form>

        <div class="bg-[#f4f1ea] px-8 py-4 text-center text-sm text-gray-600 border-t border-[#e8e3d9]">
            {{ $textos['login_sin_cuenta'] ?? '¿Aún no tienes cuenta?' }}
            <a href="{{ route('registro') }}" class="font-bold text-[#1b5e20] hover:underline ml-1">
                {{ $textos['login_registro_link'] ?? 'Regístrate aquí' }}
            </a>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<!-- Script de Google reCAPTCHA v3 -->
<script src="https://www.google.com/recaptcha/api.js?render={{ config('services.recaptcha.site_key') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggleBtn = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const iconoPassword = document.getElementById('iconoPassword');
        const formLogin = document.getElementById('formLogin');
        const recaptchaInput = document.getElementById('g-recaptcha-response');

        if (toggleBtn && passwordInput) {
            toggleBtn.addEventListener('click', function () {
                const esPassword = passwordInput.type === 'password';
                passwordInput.type = esPassword ? 'text' : 'password';
                iconoPassword.classList.toggle('fa-eye', !esPassword);
                iconoPassword.classList.toggle('fa-eye-slash', esPassword);
            });
        }

        if (formLogin && recaptchaInput) {
            formLogin.addEventListener('submit', function (e) {
                e.preventDefault();

                if (typeof grecaptcha === 'undefined') {
                    formLogin.submit();
                    return;
                }

                grecaptcha.ready(function () {
                    grecaptcha.execute('{{ config('services.recaptcha.site_key') }}', { action: 'login' }).then(function (token) {
                        recaptchaInput.value = token;
                        formLogin.submit();
                    });
                });
            });
        }
    });
</script>
@endpush