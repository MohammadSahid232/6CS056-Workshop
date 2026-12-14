@props(['name', 'label', 'options' => [], 'selected' => null])

<div>
    <label for="{{ $name }}" class="block text-sm font-medium text-gray-700 mb-1">
        {{ $label }}
    </label>
    <select
        id="{{ $name }}"
        name="{{ $name }}"
        {{ $attributes->merge(['class' => 'block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20']) }}
    >
        @foreach ($options as $optionValue => $optionLabel)
            @php
                $val = is_int($optionValue) ? $optionLabel : $optionValue;
            @endphp
            <option value="{{ $val }}" @selected(old($name, $selected) === $val)>
                {{ $optionLabel }}
            </option>
        @endforeach
        {{ $slot }}
    </select>
    @error($name)
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
