@props([
    'type' => 'success',
    'title' => null,
])

@php
    $mensaje = trim($slot ?? '') !== '' ? $slot : session('status');

    $estilos = match ($type) {
        'danger', 'error' => 'bg-red-100 text-red-800 border-red-300',
        'warning' => 'bg-amber-100 text-amber-900 border-amber-300',
        'info' => 'bg-blue-100 text-blue-800 border-blue-300',
        default => 'bg-green-100 text-green-800 border-green-300',
    };
@endphp

@if($mensaje)
    <div
        {{ $attributes->merge(['class' => "alert alert-$type rounded-lg border px-4 py-3 text-sm $estilos"]) }}
        role="alert"
        title="{{ $title ?? 'Aviso' }}"
    >
        @if(!empty($title))
            <span class="font-medium"><strong>{{ $title }}</strong>&nbsp;</span>
        @endif
        <span>{{ $mensaje }}</span>
    </div>
@endif