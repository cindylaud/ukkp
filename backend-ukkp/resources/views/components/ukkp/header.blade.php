<div class="p-4 p-md-5 mb-4 rounded-3" style="background: var(--primary-gradient); color: var(--ukkp-dark); box-shadow: 0 12px 32px rgba(255, 217, 61, 0.25)">
  <div class="container">
    <h1 class="fw-bold mb-1">{{ $title ?? 'Light of Generation' }}</h1>
    @isset($subtitle)
      <p class="lead mb-0" style="color: color-mix(in oklab, var(--ukkp-dark), white 25%)">{{ $subtitle }}</p>
    @endisset
  </div>
</div>
