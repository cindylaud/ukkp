@props(['variant' => 'accent'])
@php
  $base = 'alert-ukkp';
  $class = $base;
  if ($variant === 'warning') $class .= ' alert-ukkp-warning';
  if ($variant === 'secondary') $class .= ' alert-ukkp-secondary';
@endphp
<div {{ $attributes->merge(['class' => $class]) }}>
  {{ $slot }}
</div>
