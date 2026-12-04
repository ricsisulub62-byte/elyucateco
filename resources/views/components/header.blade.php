<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $textos['header_titulo_documento'] ?? 'El Yucateco - Salsas y Condimentos' }}</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"/>
    <style>
        .fakeimg {
            height: 200px;
            background: #aaa;
        }
    </style>
</head>
<body class="bg-white text-gray-800 antialiased">

<header class="sticky top-0 z-50 w-full bg-white/45 backdrop-blur-md border-b border-white/40 shadow-sm transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-24 flex items-center justify-between">
        {{-- Logo --}}
        <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0">
            <img src="{{ asset('Imagenes/Logo/logo.png') }}"
                 alt="{{ $textos['header_logo_alt'] ?? 'El Yucateco' }}"
                 class="h-16 sm:h-20 w-auto object-contain drop-shadow-sm">
        </a>

        {{-- Desktop navigation --}}
        <nav class="hidden md:flex items-center space-x-8 font-bold text-base tracking-wide">
            <a href="{{ route('elyucateco') }}"
               class="{{ request()->routeIs('elyucateco') || request()->routeIs('home') ? 'text-red-600' : 'text-gray-900 hover:text-red-600' }} transition">
                {{ $textos['header_nav_inicio'] ?? 'INICIO' }}
            </a>
            <a href="{{ route('about') }}"
               class="{{ request()->routeIs('about') ? 'text-red-600' : 'text-gray-900 hover:text-red-600' }} transition">
                {{ $textos['header_nav_nosotros'] ?? 'NOSOTROS' }}
            </a>
            <a href="{{ route('store') }}"
               class="{{ request()->routeIs('store') ? 'text-red-600' : 'text-gray-900 hover:text-red-600' }} transition">
                {{ $textos['header_nav_tienda'] ?? 'TIENDA' }}
            </a>
            <a href="{{ route('recipe') }}"
               class="{{ request()->routeIs('recipe') ? 'text-red-600' : 'text-gray-900 hover:text-red-600' }} transition">
                {{ $textos['header_nav_recetas'] ?? 'RECETAS' }}
            </a>
            <a href="{{ route('contact') }}"
               class="{{ request()->routeIs('contact') ? 'text-red-600' : 'text-gray-900 hover:text-red-600' }} transition">
                {{ $textos['header_nav_contacto'] ?? 'CONTACTO' }}
            </a>

            @guest
                <a href="{{ route('login') }}"
                   style="background-color: #ea580c;"
                   onmouseover="this.style.backgroundColor='#c2410c'"
                   onmouseout="this.style.backgroundColor='#ea580c'"
                   class="inline-block bg-orange-600 hover:bg-orange-700 text-white font-bold text-xs tracking-wide px-4 py-1.5 rounded-full shadow-sm transition">
                    {{ $textos['header_btn_login'] ?? 'INICIAR SESIÓN' }}
                </a>
            @endguest

            @auth
                @php
                    $user = auth()->user();
                    $displayName = $user->name ?? $user->nombre ?? 'Usuario';
                    $nameParts = preg_split('/\s+/', trim($displayName));
                    $initials = strtoupper(
                        substr($nameParts[0] ?? 'U', 0, 1) .
                        (isset($nameParts[1]) ? substr($nameParts[1], 0, 1) : '')
                    );
                @endphp

                <div class="flex items-center gap-3">
                    {{-- Cart button --}}
                    <a href="{{ route('cart') }}"
                       style="background-color: #1b5e20;"
                       onmouseover="this.style.backgroundColor='#144317'"
                       onmouseout="this.style.backgroundColor='#1b5e20'"
                       class="inline-flex items-center gap-2 bg-[#1b5e20] hover:bg-[#144317] text-white font-bold text-xs tracking-wide px-4 py-1.5 rounded-full shadow-sm transition">
                        <i class="fa-solid fa-cart-shopping"></i>
                        <span>{{ $textos['header_btn_carrito'] ?? 'CARRITO' }}</span>
                    </a>

                    {{-- Profile dropdown --}}
                    <div class="relative" id="profile-dropdown-desktop">
                        <button type="button"
                                id="profile-btn-desktop"
                                aria-expanded="false"
                                class="inline-flex items-center gap-2 bg-white hover:bg-gray-50 text-gray-900 font-bold text-xs tracking-wide pl-1.5 pr-3 py-1 rounded-full border border-gray-200 shadow-sm transition cursor-pointer">
                            <span class="w-7 h-7 rounded-full bg-[#1b5e20] text-white text-xs font-extrabold flex items-center justify-center">
                                {{ $initials }}
                            </span>
                            <span class="max-w-[120px] truncate">{{ $displayName }}</span>
                            <i class="fa-solid fa-chevron-down text-[10px] text-gray-500"></i>
                        </button>

                        <div id="profile-menu-desktop"
                             class="hidden absolute right-0 mt-2 w-64 bg-white rounded-2xl shadow-xl border border-gray-100 py-2 z-50 text-left font-normal">
                            <div class="px-4 py-3 border-b border-gray-100 flex items-center gap-3">
                                <span class="w-10 h-10 rounded-full bg-[#1b5e20]/10 text-[#1b5e20] font-extrabold text-sm flex items-center justify-center shrink-0">
                                    {{ $initials }}
                                </span>
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-gray-900 truncate">{{ $displayName }}</p>
                                    @if(!empty($user->email))
                                        <p class="text-xs text-gray-500 truncate">{{ $user->email }}</p>
                                    @endif
                                </div>
                            </div>

                            <div class="py-1">
                                @if($user->email === 'admin@elyucateco.com')
                                    <a href="{{ route('content.index') }}"
                                       class="flex items-center gap-2.5 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">
                                        <i class="fa-solid fa-pen-to-square text-[#1b5e20] w-4 text-center"></i>
                                        <span>{{ $textos['header_menu_editar_pagina'] ?? 'Editar página' }}</span>
                                    </a>
                                @endif

                                <a href="{{ route('cart') }}"
                                   class="flex items-center gap-2.5 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">
                                    <i class="fa-solid fa-cart-shopping text-gray-400 w-4 text-center"></i>
                                    <span>{{ $textos['header_btn_carrito'] ?? 'Carrito de compras' }}</span>
                                </a>
                            </div>

                            <div class="border-t border-gray-100 pt-1">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                            class="w-full flex items-center gap-2.5 px-4 py-2 text-sm font-bold text-red-600 hover:bg-red-50 transition cursor-pointer">
                                        <i class="fa-solid fa-right-from-bracket w-4 text-center"></i>
                                        <span>{{ $textos['header_btn_logout'] ?? 'Salir' }}</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endauth
        </nav>

        {{-- Mobile menu button --}}
        <button type="button"
                onclick="toggleMobileMenu()"
                aria-label="{{ $textos['header_aria_menu_movil'] ?? 'Abrir menú' }}"
                class="md:hidden inline-flex items-center justify-center p-2.5 rounded-xl text-gray-900 bg-white/40 hover:bg-white/60 backdrop-blur-sm border border-white/50 focus:outline-none transition">
            <span class="text-2xl sm:text-3xl leading-none">&#9776;</span>
        </button>
    </div>

    {{-- Mobile menu --}}
    <div id="mobile-menu" class="hidden md:hidden bg-white/85 backdrop-blur-lg border-t border-white/50 px-5 py-5 space-y-3.5 shadow-lg">
        <a href="{{ route('elyucateco') }}"
           class="block font-bold text-base {{ request()->routeIs('elyucateco') || request()->routeIs('home') ? 'text-red-600' : 'text-gray-900 hover:text-red-600' }} transition">
            {{ $textos['header_nav_inicio'] ?? 'INICIO' }}
        </a>
        <a href="{{ route('about') }}"
           class="block font-bold text-base {{ request()->routeIs('about') ? 'text-red-600' : 'text-gray-900 hover:text-red-600' }} transition">
            {{ $textos['header_nav_nosotros'] ?? 'NOSOTROS' }}
        </a>
        <a href="{{ route('store') }}"
           class="block font-bold text-base {{ request()->routeIs('store') ? 'text-red-600' : 'text-gray-900 hover:text-red-600' }} transition">
            {{ $textos['header_nav_tienda'] ?? 'TIENDA' }}
        </a>
        <a href="{{ route('recipe') }}"
           class="block font-bold text-base {{ request()->routeIs('recipe') ? 'text-red-600' : 'text-gray-900 hover:text-red-600' }} transition">
            {{ $textos['header_nav_recetas'] ?? 'RECETAS' }}
        </a>
        <a href="{{ route('contact') }}"
           class="block font-bold text-base {{ request()->routeIs('contact') ? 'text-red-600' : 'text-gray-900 hover:text-red-600' }} transition">
            {{ $textos['header_nav_contacto'] ?? 'CONTACTO' }}
        </a>

        @guest
            <a href="{{ route('login') }}"
               style="background-color: #ea580c;"
               onmouseover="this.style.backgroundColor='#c2410c'"
               onmouseout="this.style.backgroundColor='#ea580c'"
               class="inline-block bg-orange-600 hover:bg-orange-700 text-white font-bold text-xs tracking-wide px-4 py-1.5 rounded-full shadow-sm transition">
                {{ $textos['header_btn_login'] ?? 'INICIAR SESIÓN' }}
            </a>
        @endguest

        @auth
            @php
                $mobileUser = auth()->user();
                $mobileDisplayName = $mobileUser->name ?? $mobileUser->nombre ?? 'Usuario';
                $mobileNameParts = preg_split('/\s+/', trim($mobileDisplayName));
                $mobileInitials = strtoupper(
                    substr($mobileNameParts[0] ?? 'U', 0, 1) .
                    (isset($mobileNameParts[1]) ? substr($mobileNameParts[1], 0, 1) : '')
                );
            @endphp

            <div class="pt-2 border-t border-gray-200/80 space-y-2.5" id="profile-dropdown-mobile">
                <a href="{{ route('cart') }}"
                   style="background-color: #1b5e20;"
                   onmouseover="this.style.backgroundColor='#144317'"
                   onmouseout="this.style.backgroundColor='#1b5e20'"
                   class="w-full inline-flex items-center justify-center gap-2 bg-[#1b5e20] hover:bg-[#144317] text-white font-bold text-xs tracking-wide px-4 py-2 rounded-full shadow-sm transition">
                    <i class="fa-solid fa-cart-shopping"></i>
                    <span>{{ $textos['header_btn_carrito'] ?? 'CARRITO' }}</span>
                </a>

                <button type="button"
                        id="profile-btn-mobile"
                        aria-expanded="false"
                        class="w-full flex items-center justify-between bg-white px-3.5 py-2 rounded-xl border border-gray-200 shadow-sm text-left">
                    <span class="flex items-center gap-2.5 min-w-0">
                        <span class="w-8 h-8 rounded-full bg-[#1b5e20] text-white text-xs font-extrabold flex items-center justify-center shrink-0">
                            {{ $mobileInitials }}
                        </span>
                        <span class="text-sm font-bold text-gray-900 truncate">{{ $mobileDisplayName }}</span>
                    </span>
                    <i class="fa-solid fa-chevron-down text-xs text-gray-500"></i>
                </button>

                <div id="profile-menu-mobile" class="hidden bg-white rounded-xl border border-gray-200 divide-y divide-gray-100 shadow-sm">
                    <div class="px-3.5 py-2.5">
                        <p class="text-xs font-bold text-gray-900 truncate">{{ $mobileDisplayName }}</p>
                        @if(!empty($mobileUser->email))
                            <p class="text-[11px] text-gray-500 truncate">{{ $mobileUser->email }}</p>
                        @endif
                    </div>

                    <div>
                        @if($mobileUser->email === 'admin@elyucateco.com')
                            <a href="{{ route('content.index') }}"
                               class="flex items-center gap-2.5 px-3.5 py-2 text-xs font-bold text-gray-700 hover:bg-gray-50">
                                <i class="fa-solid fa-pen-to-square text-[#1b5e20] w-4 text-center"></i>
                                <span>{{ $textos['header_menu_editar_pagina'] ?? 'Editar página' }}</span>
                            </a>
                        @endif

                        <a href="{{ route('cart') }}"
                           class="flex items-center gap-2.5 px-3.5 py-2 text-xs font-bold text-gray-700 hover:bg-gray-50">
                            <i class="fa-solid fa-cart-shopping text-gray-400 w-4 text-center"></i>
                            <span>{{ $textos['header_btn_carrito'] ?? 'Carrito de compras' }}</span>
                        </a>
                    </div>

                    <div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="w-full flex items-center gap-2.5 px-3.5 py-2 text-xs font-bold text-red-600 hover:bg-red-50 text-left">
                                <i class="fa-solid fa-right-from-bracket w-4 text-center"></i>
                                <span>{{ $textos['header_btn_logout'] ?? 'SALIR' }}</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endauth
    </div>
</header>

<script>
    function toggleMobileMenu() {
        const menu = document.getElementById('mobile-menu');
        if (menu) {
            menu.classList.toggle('hidden');
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const setupDropdown = (btnId, menuId, wrapperId) => {
            const btn = document.getElementById(btnId);
            const menu = document.getElementById(menuId);
            const wrapper = document.getElementById(wrapperId);

            if (!btn || !menu || !wrapper) return;

            btn.addEventListener('click', function (e) {
                e.stopPropagation();
                const isHidden = menu.classList.contains('hidden');
                menu.classList.toggle('hidden', !isHidden);
                btn.setAttribute('aria-expanded', String(isHidden));
            });

            document.addEventListener('click', function (e) {
                if (!wrapper.contains(e.target)) {
                    menu.classList.add('hidden');
                    btn.setAttribute('aria-expanded', 'false');
                }
            });
        };

        setupDropdown('profile-btn-desktop', 'profile-menu-desktop', 'profile-dropdown-desktop');
        setupDropdown('profile-btn-mobile', 'profile-menu-mobile', 'profile-dropdown-mobile');
    });
</script>

</body>
</html>