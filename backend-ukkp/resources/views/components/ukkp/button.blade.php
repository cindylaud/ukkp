@props([
  'variant' => 'primary', // primary | secondary | accent | highlight | outline
  'size' => 'md', // sm | md | lg
  'gradient' => false,
])

@php
  $base = 'btn fw-semibold';
  $sizes = [
    'sm' => 'btn-sm rounded-2',
    'md' => 'rounded-3',
    'lg' => 'btn-lg rounded-3',
  ];
  $variants = [
    'primary' => $gradient ? 'btn-ukkp ukkp-gradient-primary border-0' : 'btn-ukkp',
    'secondary' => $gradient ? 'btn-ukkp-secondary ukkp-gradient-secondary border-0' : 'btn-ukkp-secondary',
    'accent' => 'btn-ukkp-accent',
    'highlight' => 'btn-outline-ukkp',
    'outline' => 'btn-outline-ukkp',
  ];
  $sizeKey = (is_string($size) && isset($sizes[$size])) ? $size : 'md';
  $variantKey = (is_string($variant) && isset($variants[$variant])) ? $variant : 'primary';
  $class = implode(' ', [$base, $sizes[$sizeKey], $variants[$variantKey]]);
@endphp

<button {{ $attributes->merge(['class' => $class]) }}>
  {{ $slot }}
</button>
