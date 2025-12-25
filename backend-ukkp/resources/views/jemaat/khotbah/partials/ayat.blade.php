@php
  $title = $title ?? 'Ayat Referensi';
  $extraClasses = $extraClasses ?? '';
  $style = $style ?? '';
  $emptyText = $emptyText ?? 'Belum ada ayat.';
@endphp

<div class="content-card {{ $extraClasses }}" @if($style) style="{{ $style }}" @endif>
  <h6 class="section-title">
    <i class="bi bi-bookmark"></i> {{ $title }}
  </h6>
  @forelse($ayatReferensis as $ar)
    <div class="ayat-box">
      <strong>
        {{ \App\Helpers\KitabHelper::getNamaLengkap($ar->kitab) }}
        {{ $ar->pasal }}:{{ $ar->ayat }}
      </strong>
      <div class="small">"{{ $ar->firman }}"</div>
    </div>
  @empty
    <p class="text-muted small">{{ $emptyText }}</p>
  @endforelse
</div>
