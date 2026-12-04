<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel - El Yucateco')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800 min-h-screen flex flex-col">

    <!-- Admin top bar -->
    <header class="bg-white border-b border-gray-200 sticky top-0 z-30">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('content.index') }}" class="font-black text-red-600 tracking-tight text-lg">
                    EL YUCATECO <span class="text-xs font-semibold text-gray-500 uppercase ml-1">Admin</span>
                </a>
            </div>

            <nav class="flex items-center gap-4 text-sm font-medium">
                <a href="{{ route('content.index') }}" class="text-gray-600 hover:text-gray-900 transition">
                    Textos
                </a>
                <a href="{{ url('/') }}" target="_blank" class="text-gray-500 hover:text-red-600 transition">
                    Ver sitio ↗
                </a>
            </nav>
        </div>
    </header>

    <!-- Main content -->
    <main class="flex-1 max-w-5xl w-full mx-auto px-4 sm:px-6 py-8">
        @if (session('status'))
            <div class="mb-6 p-4 rounded-xl bg-green-50 border border-green-200 text-green-800 text-sm font-medium">
                {{ session('status') }}
            </div>
        @endif

        @yield('content')
    </main>

</body>
</html>