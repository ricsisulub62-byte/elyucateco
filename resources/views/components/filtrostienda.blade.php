<aside class="lg:col-span-1 bg-white p-4 sm:p-6 rounded-2xl shadow-sm border border-gray-100 h-fit lg:sticky lg:top-28">
    <form method="GET" action="{{ route('tienda') }}" id="form-filtros" class="space-y-4 lg:space-y-6">
        
        <div class="flex justify-between items-center pb-3 border-b border-gray-100">
            <div class="flex items-center gap-3">
                <h2 class="text-sm sm:text-base font-black text-gray-900 uppercase tracking-wide">
                    {{ $textos['filtro_titulo'] ?? 'Filtrar' }}
                </h2>
                <button type="button"
                        onclick="document.getElementById('contenedor-filtros').classList.toggle('hidden')"
                        class="lg:hidden text-xs font-bold bg-gray-100 hover:bg-gray-200 text-gray-700 px-2.5 py-1 rounded-lg transition">
                    {{ $textos['filtro_toggle'] ?? 'Mostrar / Ocultar' }}
                </button>
            </div>
            <a href="{{ route('tienda') }}" class="text-xs font-bold text-red-600 hover:underline">
                {{ $textos['filtro_limpiar'] ?? 'Limpiar todo' }}
            </a>
        </div>

        <div id="contenedor-filtros" class="{{ request()->hasAny(['categoria', 'precio', 'ml']) ? 'grid' : 'hidden' }} lg:grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-1 gap-6">
            
            <div class="space-y-3">
                <h3 class="text-xs font-black text-gray-800 uppercase tracking-wider">
                    {{ $textos['filtro_categoria_titulo'] ?? 'Categoría' }}
                </h3>
                <div class="space-y-2 text-sm text-gray-600">
                    <label class="flex items-center gap-2 cursor-pointer hover:text-gray-900">
                        <input type="checkbox" name="categoria[]" value="salsas" onchange="this.form.submit()" 
                            {{ in_array('salsas', request('categoria', [])) ? 'checked' : '' }}
                            class="rounded border-gray-300 text-red-600 focus:ring-red-500">
                        <span>{{ $textos['filtro_cat_salsas'] ?? 'Salsas' }}</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer hover:text-gray-900">
                        <input type="checkbox" name="categoria[]" value="paquetes" onchange="this.form.submit()" 
                            {{ in_array('paquetes', request('categoria', [])) ? 'checked' : '' }}
                            class="rounded border-gray-300 text-red-600 focus:ring-red-500">
                        <span>{{ $textos['filtro_cat_paquetes'] ?? 'Paquetes' }}</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer hover:text-gray-900">
                        <input type="checkbox" name="categoria[]" value="merch" onchange="this.form.submit()" 
                            {{ in_array('merch', request('categoria', [])) ? 'checked' : '' }}
                            class="rounded border-gray-300 text-red-600 focus:ring-red-500">
                        <span>{{ $textos['filtro_cat_merch'] ?? 'Merch' }}</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer hover:text-gray-900">
                        <input type="checkbox" name="categoria[]" value="condimentos" onchange="this.form.submit()" 
                            {{ in_array('condimentos', request('categoria', [])) ? 'checked' : '' }}
                            class="rounded border-gray-300 text-red-600 focus:ring-red-500">
                        <span>{{ $textos['filtro_cat_condimentos'] ?? 'Condimentos' }}</span>
                    </label>
                </div>
            </div>

            <hr class="hidden lg:block border-gray-100">

            <div class="space-y-3">
                <h3 class="text-xs font-black text-gray-800 uppercase tracking-wider">
                    {{ $textos['filtro_precio_titulo'] ?? 'Precio' }}
                </h3>
                <div class="space-y-2 text-sm text-gray-600">
                    <label class="flex items-center gap-2 cursor-pointer hover:text-gray-900">
                        <input type="checkbox" name="precio[]" value="0-50" onchange="this.form.submit()" 
                            {{ in_array('0-50', request('precio', [])) ? 'checked' : '' }}
                            class="rounded border-gray-300 text-red-600 focus:ring-red-500">
                        <span>{{ $textos['filtro_precio_0_50'] ?? 'Menos de $50' }}</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer hover:text-gray-900">
                        <input type="checkbox" name="precio[]" value="50-200" onchange="this.form.submit()" 
                            {{ in_array('50-200', request('precio', [])) ? 'checked' : '' }}
                            class="rounded border-gray-300 text-red-600 focus:ring-red-500">
                        <span>{{ $textos['filtro_precio_50_200'] ?? '$50 - $200' }}</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer hover:text-gray-900">
                        <input type="checkbox" name="precio[]" value="200-plus" onchange="this.form.submit()" 
                            {{ in_array('200-plus', request('precio', [])) ? 'checked' : '' }}
                            class="rounded border-gray-300 text-red-600 focus:ring-red-500">
                        <span>{{ $textos['filtro_precio_200_plus'] ?? 'Más de $200 (Merch/Kits)' }}</span>
                    </label>
                </div>
            </div>

            <hr class="hidden lg:block border-gray-100">

            <div class="space-y-3">
                <h3 class="text-xs font-black text-gray-800 uppercase tracking-wider">
                    {{ $textos['filtro_ml_titulo'] ?? 'Contenido (ml)' }}
                </h3>
                <div class="space-y-2 text-sm text-gray-600">
                    <label class="flex items-center gap-2 cursor-pointer hover:text-gray-900">
                        <input type="checkbox" name="ml[]" value="120" onchange="this.form.submit()" 
                            {{ in_array('120', request('ml', [])) ? 'checked' : '' }}
                            class="rounded border-gray-300 text-red-600 focus:ring-red-500">
                        <span>{{ $textos['filtro_ml_120'] ?? '120 ml' }}</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer hover:text-gray-900">
                        <input type="checkbox" name="ml[]" value="150" onchange="this.form.submit()" 
                            {{ in_array('150', request('ml', [])) ? 'checked' : '' }}
                            class="rounded border-gray-300 text-red-600 focus:ring-red-500">
                        <span>{{ $textos['filtro_ml_150'] ?? '150 ml' }}</span>
                    </label>
                </div>
            </div>

        </div>
    </form>
</aside>