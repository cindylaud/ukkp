<div {{ $attributes->merge(['class' => 'card card-ukkp']) }}>
  @isset($title)
    <div class="card-header bg-white border-0 fw-bold" style="color:var(--ukkp-dark)">
      {{ $title }}
    </div>
  @endisset
  <div class="card-body">
    {{ $slot }}
  </div>
</div>
