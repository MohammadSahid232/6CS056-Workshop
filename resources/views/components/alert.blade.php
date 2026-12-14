@props(['type' => 'success'])

@php
    $styles = match ($type) {
        'error' => 'border-red-200 bg-red-50 text-red-800',
        'warning' => 'border-amber-200 bg-amber-50 text-amber-800',
        default => 'border-green-200 bg-green-50 text-green-800',
    };
@endphp

@if (session($type))
    <div role="alert" class="mb-6 rounded-lg border px-4 py-3 text-sm {{ $styles }}">
        <strong class="font-medium">{{ session($type) }}</strong>
    </div>
@endif
