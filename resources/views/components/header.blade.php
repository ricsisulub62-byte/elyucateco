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

     
        <nav class="hidden md:flex items-center space-x-10 font-bold text-base tracking-wide">
            <a href="{{ route('elyucateco') }}"
               class="{{ request()->routeIs('elyucateco') || request()->routeIs('home') ? 'text-red-600' : 'text-gray-900 hover:text-red-600' }} transition">
                {{ $textos['header_nav_inicio'] ?? 'INICIO' }}
            </a>
            <a href="{{ route('nosotros') }}"
               class="{{ request()->routeIs('nosotros') ? 'text-red-600' : 'text-gray-900 hover:text-red-600' }} transition">
                {{ $textos['header_nav_nosotros'] ?? 'NOSOTROS' }}
            </a>
            <a href="{{ route('tienda') }}"
               class="{{ request()->routeIs('tienda') ? 'text-red-600' : 'text-gray-900 hover:text-red-600' }} transition">
                {{ $textos['header_nav_tienda'] ?? 'TIENDA' }}
            </a>
            <a href="{{ route('recetas') }}"
               class="{{ request()->routeIs('recetas') ? 'text-red-600' : 'text-gray-900 hover:text-red-600' }} transition">
                {{ $textos['header_nav_recetas'] ?? 'RECETAS' }}
            </a>
            <a href="{{ route('contacto') }}"
               class="{{ request()->routeIs('contacto') ? 'text-red-600' : 'text-gray-900 hover:text-red-600' }} transition">
                {{ $textos['header_nav_contacto'] ?? 'CONTACTO' }}
            </a>
            <a href="{{ route('login') }}"
               style="background-color: #ea580c;"
               onmouseover="this.style.backgroundColor='#c2410c'"
               onmouseout="this.style.backgroundColor='#ea580c'"
               class="inline-block bg-orange-600 hover:bg-orange-700 text-white font-bold text-xs tracking-wide px-4 py-1.5 rounded-full shadow-sm transition">
                {{ $textos['header_btn_login'] ?? 'INICIAR SESIÓN' }}
            </a>
        </nav>

      
        <button type="button"
                onclick="toggleMobileMenu()"
                aria-label="{{ $textos['header_aria_menu_movil'] ?? 'Abrir menú' }}"
                class="md:hidden inline-flex items-center justify-center p-2.5 rounded-xl text-gray-900 bg-white/40 hover:bg-white/60 backdrop-blur-sm border border-white/50 focus:outline-none transition">
            <span class="text-2xl sm:text-3xl leading-none">&#9776;</span>
        </button>
    </div>

  
    <div id="mobile-menu" class="hidden md:hidden bg-white/80 backdrop-blur-lg border-t border-white/50 px-5 py-5 space-y-3.5 shadow-lg">
        <a href="{{ route('elyucateco') }}"
           class="block font-bold text-base {{ request()->routeIs('elyucateco') || request()->routeIs('home') ? 'text-red-600' : 'text-gray-900 hover:text-red-600' }} transition">
            {{ $textos['header_nav_inicio'] ?? 'INICIO' }}
        </a>
        <a href="{{ route('nosotros') }}"
           class="block font-bold text-base {{ request()->routeIs('nosotros') ? 'text-red-600' : 'text-gray-900 hover:text-red-600' }} transition">
            {{ $textos['header_nav_nosotros'] ?? 'NOSOTROS' }}
        </a>
        <a href="{{ route('tienda') }}"
           class="block font-bold text-base {{ request()->routeIs('tienda') ? 'text-red-600' : 'text-gray-900 hover:text-red-600' }} transition">
            {{ $textos['header_nav_tienda'] ?? 'TIENDA' }}
        </a>
        <a href="{{ route('recetas') }}"
           class="block font-bold text-base {{ request()->routeIs('recetas') ? 'text-red-600' : 'text-gray-900 hover:text-red-600' }} transition">
            {{ $textos['header_nav_recetas'] ?? 'RECETAS' }}
        </a>
        <a href="{{ route('contacto') }}"
           class="block font-bold text-base {{ request()->routeIs('contacto') ? 'text-red-600' : 'text-gray-900 hover:text-red-600' }} transition">
            {{ $textos['header_nav_contacto'] ?? 'CONTACTO' }}
        </a>
        <a href="{{ route('login') }}"
           style="background-color: #ea580c;"
           onmouseover="this.style.backgroundColor='#c2410c'"
           onmouseout="this.style.backgroundColor='#ea580c'"
           class="inline-block bg-orange-600 hover:bg-orange-700 text-white font-bold text-xs tracking-wide px-4 py-1.5 rounded-full shadow-sm transition">
            {{ $textos['header_btn_login'] ?? 'INICIAR SESIÓN' }}
        </a>
    </div>
</header>

<script>
    function toggleMobileMenu() {
        const menu = document.getElementById('mobile-menu');
        if (menu) {
            menu.classList.toggle('hidden');
        }
    }
</script>

</body>
</html>