@props(['name'])
<svg {{ $attributes->merge(['class' => 'icon']) }} aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><use href="#i-{{ $name }}"></use></svg>
