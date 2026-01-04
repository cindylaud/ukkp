@php
  $title = $title ?? 'Ayat Referensi';
  $extraClasses = $extraClasses ?? '';
  $style = $style ?? '';
  $emptyText = $emptyText ?? 'Belum ada ayat.';
@endphp

<div class="content-card ayat-card {{ $extraClasses }}" @if($style) style="{{ $style }}" @endif>
  <div class="section-header firman ayat-header">
    <div class="icon"><i class="bi bi-book"></i></div>
    <span>{{ $title }}</span>
  </div>
  <div class="ayat-list-wrapper">
    @forelse($ayatReferensis as $ar)
      <div class="ayat-item">
        <div class="ayat-ref">
          {{ \App\Helpers\KitabHelper::getNamaLengkap($ar->kitab) }} {{ $ar->pasal }}:{{ $ar->ayat }}
        </div>
        <div class="ayat-text">{{ $ar->firman }}</div>
      </div>
    @empty
      <p class="text-muted small m-0" style="padding: 1rem;">{{ $emptyText }}</p>
    @endforelse
  </div>
</div>
