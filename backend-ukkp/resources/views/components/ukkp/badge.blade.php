@props(['variant' => 'highlight'])
@php
  $class = 'badge-ukkp';
  if ($variant === 'accent') { $class .= ' ukkp-soft-accent'; }
  if ($variant === 'secondary') { $class .= ' ukkp-soft-secondary'; }
@endphp
<span {{ $attributes->merge(['class' => $class]) }}>{{ $slot }}</span>
