@extends('layouts.admin')

@section('title', 'Detail Khotbah')

@section('content')

{{-- ================= PAGE HEADER ================= --}}
<div class="detail-header-card mb-4">
  <div class="detail-header-content">
    <div class="header-left">
      <div class="header-icon-detail">
        <i class="bi bi-journal-text"></i>
      </div>
      <div class="header-text-detail">
        <h1 class="header-title-detail">{{ $khotbah->judul }}</h1>
        <p class="header-subtitle-detail">{{ $khotbah->nama_pengkhotbah }} • {{ \Carbon\Carbon::parse($khotbah->tanggal_khotbah)->format('d F Y') }}</p>
      </div>
    </div>
    <div class="header-actions-desktop">
      <a href="{{ route('admin.khotbah.index') }}" class="btn-back">
        <i class="bi bi-arrow-left"></i>
        <span>Kembali</span>
      </a>
    </div>
  </div>
  {{-- Mobile back button --}}
  <div class="header-actions-mobile">
    <a href="{{ route('admin.khotbah.index') }}" class="btn-back mobile-full">
      <i class="bi bi-arrow-left"></i>
      <span>Kembali ke Daftar</span>
    </a>
  </div>
</div>

{{-- ================= ALERT MESSAGES ================= --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show custom-alert" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- ================= PROCESSING INFO (SIMPLE) ================= --}}
@if(empty($khotbah->transkrip_awal) || empty($khotbah->ringkasan_awal))
    <div class="processing-info-card mb-4">
        <div class="processing-info-content">
            <h5 class="processing-info-title">
                <i class="bi bi-hourglass-split"></i>
                Memproses Audio Khotbah
            </h5>
            <p class="processing-info-text">
                Sistem sedang memproses audio khotbah di background. Silakan tunggu beberapa saat...
            </p>
            <p class="processing-info-helper">
                <i class="bi bi-info-circle"></i>
                Halaman akan diperbarui otomatis setelah proses selesai.
            </p>
        </div>
    </div>
@endif

{{-- ================= INFORMASI KHOTBAH ================= --}}
<div class="info-card mb-4">
  <div class="info-card-header">
    <div class="info-header-icon">
      <i class="bi bi-info-circle"></i>
    </div>
    <h5 class="info-header-title">Informasi Khotbah</h5>
  </div>
  <div class="info-card-body">
    <div class="info-grid">
      {{-- Row 1 --}}
      <div class="info-item">
        <label class="info-label">Judul</label>
        <div class="info-value">{{ $khotbah->judul }}</div>
      </div>
      
      <div class="info-item">
        <label class="info-label">Status</label>
        <div class="info-value">
          @php
              $statusDisplay = $khotbah->getStatusDisplay();
          @endphp
          <span class="badge-status" style="background-color: {{ $statusDisplay['bg'] }}; color: {{ $statusDisplay['text'] }};">
            {{ $statusDisplay['label'] }}
          </span>
        </div>
      </div>

      {{-- Row 2 --}}
      <div class="info-item">
        <label class="info-label">Pengkhotbah</label>
        <div class="info-value">{{ $khotbah->nama_pengkhotbah }}</div>
      </div>

      <div class="info-item">
        <label class="info-label">Estimasi Durasi Membaca</label>
        <div class="info-value">
          @if($khotbah->estimasi)
            <span class="duration-badge duration-badge-estimate">
              <i class="bi bi-book"></i> ± {{ $khotbah->estimasi }} menit membaca
            </span>
          @else
            <span class="text-muted-custom">Belum diisi oleh admin</span>
          @endif
        </div>
      </div>

      {{-- Row 3 --}}
      <div class="info-item">
        <label class="info-label">Tanggal Khotbah</label>
        <div class="info-value">
          <i class="bi bi-calendar3 me-1"></i>
          {{ \Carbon\Carbon::parse($khotbah->tanggal_khotbah)->format('d F Y') }}
        </div>
      </div>

      <div class="info-item">
        <label class="info-label">Topik</label>
        <div class="info-value">
          @if($khotbah->topiks->count() > 0)
            <div class="topics-wrapper">
              @foreach($khotbah->topiks as $topik)
                <span class="badge-topic-detail">{{ $topik->nama_topik }}</span>
              @endforeach
            </div>
          @else
            <span class="text-muted-custom">Belum ada topik</span>
          @endif
        </div>
      </div>

      {{-- Row 4: Media Grid (Audio & Ayat Side-by-Side) --}}
      <div class="media-grid-wrapper">
        <div class="media-grid">
          {{-- Audio Khotbah (Left Column) --}}
          <div class="media-left">
            <label class="info-label">Audio Khotbah</label>
            <div class="info-value">
              @if(!empty($audioUrl))
                <audio controls class="audio-player">
                  <source src="{{ $audioUrl }}" type="audio/mpeg">
                  Browser Anda tidak mendukung audio player.
                </audio>
              @elseif($khotbah->audio_file)
                <span class="text-muted-custom">
                  <i class="bi bi-file-earmark-music"></i> {{ $khotbah->audio_file }}
                </span>
              @else
                <span class="text-muted-custom">Tidak tersedia</span>
              @endif
            </div>
            
            {{-- Source Label (Audio vs Manual) --}}
            <div class="source-label mt-2">
              @if(!empty($khotbah->audio_file))
                <span class="badge-source badge-source-audio">
                  <i class="bi bi-mic-fill"></i> Sumber: Audio
                </span>
              @elseif(!empty($khotbah->transkrip_awal))
                <span class="badge-source badge-source-manual">
                  <i class="bi bi-pencil-square"></i> Sumber: Manual
                </span>
              @else
                <span class="badge-source badge-source-unknown">
                  <i class="bi bi-question-circle"></i> Sumber: Tidak diketahui
                </span>
              @endif
            </div>
          </div>

          {{-- Ayat Referensi (Right Column) --}}
          <div class="media-right">
            <label class="info-label">Ayat Referensi</label>
            <div class="info-value">
              @if($khotbah->ayatReferensis->count() > 0)
                @php
                // Group consecutive verses by kitab and pasal
                $groupedAyats = [];
                foreach($khotbah->ayatReferensis->sortBy(['kitab', 'pasal', 'ayat']) as $ayat) {
                    $key = $ayat->kitab . '|' . $ayat->pasal;
                    if (!isset($groupedAyats[$key])) {
                        $groupedAyats[$key] = [
                            'kitab' => $ayat->kitab,
                            'pasal' => $ayat->pasal,
                            'ayats' => []
                        ];
                    }
                    $groupedAyats[$key]['ayats'][] = (int)$ayat->ayat;
                }

                // Convert to consecutive ranges
                $ranges = [];
                foreach($groupedAyats as $group) {
                    sort($group['ayats']);
                    $ayatRanges = [];
                    $start = $group['ayats'][0];
                    $end = $start;
                    
                    for($i = 1; $i < count($group['ayats']); $i++) {
                        if($group['ayats'][$i] == $end + 1) {
                            $end = $group['ayats'][$i];
                        } else {
                            $ayatRanges[] = $start == $end ? $start : "{$start}–{$end}";
                            $start = $group['ayats'][$i];
                            $end = $start;
                        }
                    }
                    $ayatRanges[] = $start == $end ? $start : "{$start}–{$end}";

                    $kitabName = $kitabMapping[$group['kitab']] ?? $group['kitab'];
                    $ranges[] = "{$kitabName} {$group['pasal']}:" . implode(', ', $ayatRanges);
                }
                @endphp
                <div class="ayat-list">
                  @foreach($ranges as $range)
                    <span class="ayat-badge">
                      <i class="bi bi-book"></i> {{ $range }}
                    </span>
                  @endforeach
                </div>
              @else
                <span class="text-muted-custom">Belum ada ayat referensi</span>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- ================= VALIDASI GEMBALA ================= --}}
@if($latestValidasi)
<div class="validation-card mb-4">
  <div class="validation-header">
    <div class="validation-icon">
      <i class="bi bi-clipboard-check"></i>
    </div>
    <h5 class="validation-title">Validasi Gembala Terbaru</h5>
  </div>
  <div class="validation-body">
    <div class="validation-grid">
      <div class="validation-item">
        <label class="validation-label">Validator</label>
        <div class="validation-value">{{ $latestValidasi->user->nama ?? 'N/A' }}</div>
      </div>
      
      <div class="validation-item">
        <label class="validation-label">Tanggal & Waktu</label>
        <div class="validation-value">
          <i class="bi bi-calendar-check me-1"></i>
          {{ \Carbon\Carbon::parse($latestValidasi->tanggal_validasi)->format('d F Y, H:i') }}
        </div>
      </div>

      <div class="validation-item-full">
        <label class="validation-label">Catatan Validasi</label>
        <div class="validation-value catatan">
          {{ $latestValidasi->catatan ?: 'Tidak ada catatan tambahan' }}
        </div>
      </div>
    </div>
  </div>
</div>
@endif

{{-- ================= TRANSKRIP & RINGKASAN ================= --}}
<div class="content-comparison mb-4">
  <h5 class="section-title mb-3">
    <i class="bi bi-file-text me-2"></i>
    Transkrip & Ringkasan Khotbah
  </h5>
  
  {{-- TRANSKRIP ROW --}}
  <div class="comparison-row">
    <div class="comparison-col">
      <div class="content-box awal">
        <div class="content-box-header">
          <i class="bi bi-file-earmark-text"></i>
          <span>Transkrip Awal</span>
          <span class="badge-version admin">Admin</span>
        </div>
        <div class="content-box-body">
          @if($khotbah->transkrip_awal)
            <div id="transkrip-awal" class="content-text card-filled">{{ $khotbah->transkrip_awal }}</div>
          @else
            <div id="transkrip-awal" class="content-empty card-empty">
              <i class="bi bi-clock-history"></i>
              <p>Belum tersedia</p>
            </div>
          @endif
        </div>
      </div>
    </div>

    <div class="comparison-col">
      <div class="content-box final">
        <div class="content-box-header">
          <i class="bi bi-file-earmark-check"></i>
          <span>Transkrip Final</span>
          <span class="badge-version gembala">Gembala</span>
        </div>
        <div class="content-box-body">
          @if($khotbah->transkrip_final)
            <div id="transkrip-final" class="content-text card-filled">{{ $khotbah->transkrip_final }}</div>
          @else
            <div id="transkrip-final" class="content-empty card-empty">
              <i class="bi bi-clock-history"></i>
              <p>Belum divalidasi oleh gembala</p>
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>

  {{-- RINGKASAN ROW --}}
  <div class="comparison-row">
    <div class="comparison-col">
      <div class="content-box awal">
        <div class="content-box-header">
          <i class="bi bi-file-text"></i>
          <span>Ringkasan Awal</span>
          <span class="badge-version admin">Admin</span>
        </div>
        <div class="content-box-body">
          @if($khotbah->ringkasan_awal)
            <textarea id="ringkasan-awal" class="content-textarea card-filled" readonly>{{ $khotbah->ringkasan_awal }}</textarea>
          @else
            <div id="ringkasan-awal" class="content-empty card-empty">
              <i class="bi bi-clock-history"></i>
              <p>Belum tersedia</p>
            </div>
          @endif
        </div>
      </div>
    </div>

    <div class="comparison-col">
      <div class="content-box final">
        <div class="content-box-header">
          <i class="bi bi-file-text-fill"></i>
          <span>Ringkasan Final</span>
          <span class="badge-version gembala">Gembala</span>
        </div>
        <div class="content-box-body">
          @if($khotbah->ringkasan_final)
            <div id="ringkasan-final" class="content-text card-filled">{{ $khotbah->ringkasan_final }}</div>
          @else
            <div id="ringkasan-final" class="content-empty card-empty">
              <i class="bi bi-clock-history"></i>
              <p>Belum divalidasi oleh gembala</p>
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>

{{-- ================= ACTION BUTTONS ================= --}}
<div class="action-section">
  <div class="action-buttons">
    @if($khotbah->id_status_khotbah == \App\Models\StatusKhotbah::VALIDASI_GEMBALA)
      <form id="formAcceptRevision" action="{{ route('admin.khotbah.accept-revision', $khotbah) }}" method="POST">
        @csrf
        <button type="button" class="btn-action success" data-bs-toggle="modal" data-bs-target="#modalAcceptRevisionConfirm">
          <i class="bi bi-check-circle"></i>
          <span>Setujui & Siapkan Publikasi</span>
        </button>
      </form>
    @endif
    
    @if($khotbah->id_status_khotbah == \App\Models\StatusKhotbah::SIAP_DIPUBLIKASI)
      <form id="formPublish" action="{{ route('admin.khotbah.publish', $khotbah) }}" method="POST">
        @csrf
        <button type="button" class="btn-action primary" data-bs-toggle="modal" data-bs-target="#modalPublishConfirm">
          <i class="bi bi-cloud-upload"></i>
          <span>Publikasikan</span>
        </button>
      </form>
    @endif
    
    <a href="{{ route('admin.khotbah.edit', $khotbah) }}" class="btn-action warning">
      <i class="bi bi-pencil-square"></i>
      <span>Edit Khotbah</span>
    </a>
  </div>
</div>

{{-- ================= MODALS ================= --}}

{{-- Modal Accept Revision --}}
<div class="modal fade" id="modalAcceptRevisionConfirm" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content modern-modal">
      <div class="modal-header success-header">
        <h5 class="modal-title">
          <i class="bi bi-check-circle-fill me-2"></i>
          Konfirmasi Terima Revisi
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="modal-icon-wrapper success">
          <i class="bi bi-check-circle"></i>
        </div>
        <p class="modal-text-main">Anda akan menerima revisi dari gembala dan mengubah status khotbah menjadi <strong>Siap Dipublikasi</strong>.</p>
        <p class="modal-text-sub">Pastikan seluruh isi sudah sesuai sebelum melanjutkan.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn-modal secondary" data-bs-dismiss="modal">
          <i class="bi bi-x-circle"></i> Batal
        </button>
        <button type="button" class="btn-modal success" onclick="document.getElementById('formAcceptRevision').submit();">
          <i class="bi bi-check-circle"></i> Ya, Terima Revisi
        </button>
      </div>
    </div>
  </div>
</div>

{{-- Modal Publish --}}
<div class="modal fade" id="modalPublishConfirm" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content modern-modal">
      <div class="modal-header primary-header">
        <h5 class="modal-title">
          <i class="bi bi-cloud-upload-fill me-2"></i>
          Publikasikan Khotbah
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="modal-icon-wrapper primary">
          <i class="bi bi-cloud-upload"></i>
        </div>
        <p class="modal-text-main">Apakah Anda yakin ingin mempublikasikan khotbah ini untuk jemaat?</p>
        <p class="modal-text-sub">Setelah dipublikasikan, khotbah akan dapat diakses oleh jemaat.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn-modal secondary" data-bs-dismiss="modal">
          <i class="bi bi-x-circle"></i> Batal
        </button>
        <button type="button" class="btn-modal primary" onclick="document.getElementById('formPublish').submit();">
          <i class="bi bi-check-circle"></i> Ya, Publikasikan
        </button>
      </div>
    </div>
  </div>
</div>

@endsection

@push('styles')
<style>
/* ========== COLOR VARIABLES ========== */
:root {
  --teal-primary: #2d6b63;
  --teal-hover: #255a53;
  --teal-light: #e0f2f1;
  --teal-gradient: linear-gradient(135deg, #2d6b63, #3d8b7d);
  --gray-50: #f9fafb;
  --gray-100: #f3f4f6;
  --gray-200: #e5e7eb;
  --gray-300: #d1d5db;
  --gray-400: #9ca3af;
  --gray-500: #6b7280;
  --gray-600: #4b5563;
  --gray-700: #374151;
  --gray-800: #1f2937;
  --warning-soft: #fef3c7;
  --warning-border: #fbbf24;
  --success-soft: #d1fae5;
  --success-border: #10b981;
}

/* ========== DETAIL HEADER ========== */
.detail-header-card {
  background: #ffffff;
  border-radius: 12px;
  box-shadow: 0 1px 3px rgba(0,0,0,0.05);
  padding: 1rem 1.25rem;
  border: 1px solid var(--gray-200);
}

.detail-header-content {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 1rem;
}

.header-left {
  display: flex;
  align-items: center;
  gap: 1rem;
  flex: 1;
}

.header-icon-detail {
  width: 44px;
  height: 44px;
  background: var(--teal-gradient);
  border-radius: 10px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  font-size: 1.35rem;
  flex-shrink: 0;
  box-shadow: 0 2px 6px rgba(45, 107, 99, 0.15);
}

.header-text-detail {
  flex: 1;
}

.header-title-detail {
  font-size: 1.25rem;
  font-weight: 700;
  color: var(--gray-800);
  margin: 0 0 0.25rem 0;
  line-height: 1.3;
}

.header-subtitle-detail {
  font-size: 0.85rem;
  color: var(--gray-500);
  margin: 0;
}

.btn-back {
  display: inline-flex;
  align-items: center;
  gap: 0.4rem;
  padding: 0.5rem 1rem;
  background: var(--gray-100);
  color: var(--gray-700);
  border: 1px solid var(--gray-200);
  border-radius: 8px;
  text-decoration: none;
  font-size: 0.85rem;
  font-weight: 600;
  transition: all 0.2s ease;
}

.btn-back:hover {
  background: var(--gray-200);
  color: var(--gray-800);
  transform: translateY(-1px);
}

.header-actions-mobile {
  display: none;
  margin-top: 1rem;
}

.btn-back.mobile-full {
  width: 100%;
  justify-content: center;
}

/* ========== CUSTOM ALERT ========== */
.custom-alert {
  border-radius: 12px;
  border-left: 4px solid #10b981;
  padding: 1rem 1.25rem;
  font-size: 0.95rem;
}

/* ========== PROCESSING CARD ========== */
.processing-info-card {
  background: #f0f9f8;
  border: 1px solid rgba(45, 107, 99, 0.15);
  border-radius: 10px;
  padding: 1.25rem 1.5rem;
}

.processing-info-content {
  margin: 0;
}

.processing-info-title {
  font-size: 1rem;
  font-weight: 700;
  color: var(--gray-800);
  margin: 0 0 0.5rem 0;
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

.processing-info-title i {
  color: var(--teal-primary);
  font-size: 1.1rem;
}

.processing-info-text {
  font-size: 0.9rem;
  color: var(--gray-700);
  margin: 0 0 0.75rem 0;
  line-height: 1.5;
}

.processing-info-text strong {
  color: var(--teal-primary);
  font-weight: 600;
}

.processing-info-helper {
  font-size: 0.8rem;
  color: var(--gray-500);
  margin: 0;
  padding: 0.5rem 0.75rem;
  background: rgba(45, 107, 99, 0.05);
  border-radius: 6px;
  display: flex;
  align-items: center;
  gap: 0.4rem;
}

.processing-info-helper i {
  color: var(--gray-400);
  flex-shrink: 0;
}

/* ========== INFO CARD ========== */
.info-card {
  background: #ffffff;
  border-radius: 12px;
  box-shadow: 0 1px 3px rgba(0,0,0,0.05);
  border: 1px solid var(--gray-200);
  overflow: hidden;
}

.info-card-header {
  background: var(--teal-gradient);
  padding: 0.85rem 1.25rem;
  display: flex;
  align-items: center;
  gap: 0.65rem;
}

.info-header-icon {
  width: 32px;
  height: 32px;
  background: rgba(255,255,255,0.2);
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  font-size: 1rem;
}

.info-header-title {
  font-size: 0.95rem;
  font-weight: 700;
  color: white;
  margin: 0;
}

.info-card-body {
  padding: 1.5rem;
}

.info-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 1.25rem;
}

.info-item {
  display: flex;
  flex-direction: column;
  gap: 0.4rem;
}

.info-item-full {
  grid-column: 1 / -1;
  display: flex;
  flex-direction: column;
  gap: 0.4rem;
}

.info-label {
  font-size: 0.7rem;
  font-weight: 600;
  color: var(--gray-500);
  text-transform: uppercase;
  letter-spacing: 0.5px;
  margin: 0;
}

.info-value {
  font-size: 0.9rem;
  color: var(--gray-800);
  font-weight: 500;
  line-height: 1.5;
}

.text-muted-custom {
  color: var(--gray-400);
  font-style: italic;
}

.badge-status {
  display: inline-block;
  padding: 0.3rem 0.75rem;
  border-radius: 16px;
  font-size: 0.75rem;
  font-weight: 600;
}

.duration-badge {
  display: inline-flex;
  align-items: center;
  gap: 0.35rem;
  padding: 0.3rem 0.7rem;
  background: var(--gray-100);
  border-radius: 16px;
  font-size: 0.8rem;
  font-weight: 600;
  color: var(--gray-700);
}

.duration-badge-estimate {
  background: #fef3c7;
  color: #92400e;
}

.duration-badge-estimate small {
  font-size: 0.7rem;
  opacity: 0.8;
}

.topics-wrapper {
  display: flex;
  flex-wrap: wrap;
  gap: 0.4rem;
}

.badge-topic-detail {
  padding: 0.3rem 0.7rem;
  background: linear-gradient(135deg, #e0f2f1, #f0f9f8);
  color: var(--teal-primary);
  border-radius: 12px;
  font-size: 0.7rem;
  font-weight: 600;
  border: 1px solid rgba(45, 107, 99, 0.15);
}

.audio-player {
  width: 100%;
  max-width: 100%;
  height: 36px;
  border-radius: 6px;
}

.ayat-list {
  display: flex;
  flex-wrap: wrap;
  gap: 0.5rem;
}

.ayat-badge {
  display: inline-flex;
  align-items: center;
  gap: 0.35rem;
  padding: 0.35rem 0.7rem;
  background: var(--gray-50);
  border: 1px solid var(--gray-200);
  border-radius: 8px;
  font-size: 0.8rem;
  color: var(--gray-700);
  font-weight: 500;
}

/* ========== SOURCE BADGES ========== */
.source-label {
  display: flex;
  align-items: center;
}

.badge-source {
  display: inline-flex;
  align-items: center;
  gap: 0.4rem;
  padding: 0.4rem 0.8rem;
  border-radius: 12px;
  font-size: 0.75rem;
  font-weight: 600;
  border: 1px solid;
}

.badge-source-audio {
  background: linear-gradient(135deg, #dbeafe, #e0f2fe);
  color: #1e40af;
  border-color: rgba(30, 64, 175, 0.2);
}

.badge-source-audio i {
  color: #3b82f6;
}

.badge-source-manual {
  background: linear-gradient(135deg, #fef3c7, #fef9c3);
  color: #92400e;
  border-color: rgba(146, 64, 14, 0.2);
}

.badge-source-manual i {
  color: #f59e0b;
}

.badge-source-unknown {
  background: var(--gray-100);
  color: var(--gray-600);
  border-color: var(--gray-300);
}

/* ========== MEDIA GRID (AUDIO & AYAT SIDE-BY-SIDE) ========== */
.media-grid-wrapper {
  grid-column: 1 / -1;
  width: 100%;
}

.media-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 1.25rem;
  width: 100%;
}

.media-left,
.media-right {
  display: flex;
  flex-direction: column;
  gap: 0.4rem;
  min-height: 80px;
}

/* Ensure audio player fits nicely in left column */
.media-left .audio-player {
  width: 100%;
  max-width: 100%;
}

/* Ayat badges in right column */
.media-right .ayat-list {
  display: flex;
  flex-wrap: wrap;
  gap: 0.5rem;
  align-items: flex-start;
}

/* ========== VALIDATION CARD ========== */
.validation-card {
  background: var(--warning-soft);
  border: 1px solid var(--warning-border);
  border-radius: 10px;
  overflow: hidden;
}

.validation-header {
  background: linear-gradient(135deg, #fbbf24, #f59e0b);
  padding: 0.85rem 1.25rem;
  display: flex;
  align-items: center;
  gap: 0.65rem;
}

.validation-icon {
  width: 30px;
  height: 30px;
  background: rgba(255,255,255,0.25);
  border-radius: 6px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  font-size: 1rem;
}

.validation-title {
  font-size: 0.95rem;
  font-weight: 700;
  color: white;
  margin: 0;
}

.validation-body {
  padding: 1.25rem 1.5rem;
  background: white;
}

.validation-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 1.15rem;
}

.validation-item {
  display: flex;
  flex-direction: column;
  gap: 0.35rem;
}

.validation-item-full {
  grid-column: 1 / -1;
  display: flex;
  flex-direction: column;
  gap: 0.35rem;
}

.validation-label {
  font-size: 0.7rem;
  font-weight: 600;
  color: var(--gray-500);
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.validation-value {
  font-size: 0.9rem;
  color: var(--gray-800);
  font-weight: 500;
}

.validation-value.catatan {
  padding: 0.85rem;
  background: var(--gray-50);
  border-radius: 8px;
  border: 1px solid var(--gray-200);
  font-style: italic;
  color: var(--gray-600);
  font-size: 0.85rem;
}

/* ========== CONTENT COMPARISON ========== */
.section-title {
  font-size: 1.05rem;
  font-weight: 700;
  color: var(--gray-800);
  display: flex;
  align-items: center;
}

.comparison-row {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 1rem;
  margin-bottom: 1rem;
}

.comparison-col {
  min-width: 0;
}

.content-box {
  background: white;
  border-radius: 10px;
  border: 1px solid var(--gray-200);
  overflow: hidden;
  height: 100%;
  display: flex;
  flex-direction: column;
}

.content-box.final {
  border-color: var(--teal-primary);
  border-width: 2px;
}

.content-box-header {
  padding: 0.7rem 1rem;
  display: flex;
  align-items: center;
  gap: 0.5rem;
  font-size: 0.85rem;
  font-weight: 600;
}

.content-box.awal .content-box-header {
  background: var(--gray-100);
  color: var(--gray-700);
}

.content-box.final .content-box-header {
  background: var(--teal-light);
  color: var(--teal-primary);
}

.badge-version {
  margin-left: auto;
  padding: 0.2rem 0.55rem;
  border-radius: 10px;
  font-size: 0.65rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.badge-version.admin {
  background: var(--gray-200);
  color: var(--gray-600);
}

.badge-version.gembala {
  background: var(--teal-primary);
  color: white;
}

.content-box-body {
  padding: 1rem;
  flex: 1;
  max-height: 320px;
  overflow-y: auto;
}

.content-text {
  width: 100%;
  height: 300px;
  font-family: 'Consolas', 'Monaco', monospace;
  font-size: 0.8rem;
  line-height: 1.6;
  color: var(--gray-700);
  white-space: pre-wrap;
  word-wrap: break-word;
  padding: 0.85rem;
  border: 1px solid var(--gray-200);
  border-radius: 8px;
  background: var(--gray-50);
  overflow-y: auto;
  box-sizing: border-box;
}

.content-textarea {
  width: 100%;
  height: 300px;
  font-family: 'Consolas', 'Monaco', monospace;
  font-size: 0.8rem;
  line-height: 1.6;
  padding: 0.85rem;
  border: 1px solid var(--gray-200);
  border-radius: 8px;
  resize: vertical;
  background: var(--gray-50);
  box-sizing: border-box;
  color: var(--gray-700);
}

.content-empty {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  padding: 2rem 1rem;
  text-align: center;
  color: var(--gray-400);
}

.content-empty i {
  font-size: 2.5rem;
  margin-bottom: 0.75rem;
  opacity: 0.5;
}

.content-empty p {
  margin: 0;
  font-style: italic;
}

.card-empty {
  min-height: 180px;
  background: var(--gray-50);
  border: 1px dashed var(--gray-200);
  border-radius: 8px;
  transition: all 0.3s ease-in-out;
}

.card-filled {
  background: transparent;
  border: none;
  min-height: auto;
  transition: all 0.3s ease-in-out;
  animation: fadeInContent 0.4s ease-in-out;
}

@keyframes fadeInContent {
  from {
    opacity: 0;
    transform: translateY(-8px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* ========== ACTION BUTTONS ========== */
.action-section {
  position: relative;
  z-index: 10;
}

.action-buttons {
  display: flex;
  justify-content: flex-end;
  gap: 0.75rem;
  flex-wrap: wrap;
}

.btn-action {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.6rem 1.15rem;
  border-radius: 8px;
  font-size: 0.85rem;
  font-weight: 600;
  text-decoration: none;
  border: none;
  cursor: pointer;
  transition: all 0.2s ease;
  box-shadow: 0 2px 6px rgba(0,0,0,0.08);
}

.btn-action:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(0,0,0,0.12);
}

.btn-action.primary {
  background: var(--teal-gradient);
  color: white;
}

.btn-action.primary:hover {
  background: linear-gradient(135deg, var(--teal-hover), var(--teal-primary));
}

.btn-action.success {
  background: linear-gradient(135deg, #10b981, #059669);
  color: white;
}

.btn-action.success:hover {
  background: linear-gradient(135deg, #059669, #047857);
}

.btn-action.warning {
  background: linear-gradient(135deg, #f59e0b, #d97706);
  color: white;
}

.btn-action.warning:hover {
  background: linear-gradient(135deg, #d97706, #b45309);
}

/* ========== MODAL STYLES ========== */
.modern-modal .modal-header {
  border-bottom: none;
  padding: 1.15rem 1.5rem;
}

.modern-modal .modal-header.primary-header {
  background: var(--teal-gradient);
  color: white;
}

.modern-modal .modal-header.success-header {
  background: linear-gradient(135deg, #10b981, #059669);
  color: white;
}

.modern-modal .modal-title {
  font-weight: 700;
  font-size: 1.05rem;
  display: flex;
  align-items: center;
}

.modern-modal .modal-body {
  padding: 1.5rem 1.5rem;
  text-align: center;
}

.modal-icon-wrapper {
  width: 64px;
  height: 64px;
  margin: 0 auto 1.15rem;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 2rem;
}

.modal-icon-wrapper.primary {
  background: var(--teal-light);
  color: var(--teal-primary);
}

.modal-icon-wrapper.success {
  background: var(--success-soft);
  color: #059669;
}

.modal-text-main {
  font-size: 0.95rem;
  color: var(--gray-700);
  margin-bottom: 0.65rem;
  font-weight: 500;
}

.modal-text-sub {
  font-size: 0.85rem;
  color: var(--gray-500);
  margin-bottom: 0;
}

.modern-modal .modal-footer {
  border-top: 1px solid var(--gray-200);
  padding: 1rem 1.5rem;
  justify-content: center;
  gap: 0.75rem;
}

.btn-modal {
  display: inline-flex;
  align-items: center;
  gap: 0.45rem;
  padding: 0.6rem 1.25rem;
  border-radius: 8px;
  font-size: 0.85rem;
  font-weight: 600;
  border: none;
  cursor: pointer;
  transition: all 0.2s ease;
}

.btn-modal.secondary {
  background: var(--gray-200);
  color: var(--gray-700);
}

.btn-modal.secondary:hover {
  background: var(--gray-300);
}

.btn-modal.primary {
  background: var(--teal-gradient);
  color: white;
}

.btn-modal.primary:hover {
  background: linear-gradient(135deg, var(--teal-hover), var(--teal-primary));
}

.btn-modal.success {
  background: linear-gradient(135deg, #10b981, #059669);
  color: white;
}

.btn-modal.success:hover {
  background: linear-gradient(135deg, #059669, #047857);
}

/* ========== RESPONSIVE TABLET ========== */
@media (max-width: 768px) {
  .detail-header-content {
    flex-direction: column;
    align-items: flex-start;
  }

  .header-actions-desktop {
    display: none;
  }

  .header-actions-mobile {
    display: block;
  }

  .header-icon-detail {
    width: 42px;
    height: 42px;
    font-size: 1.3rem;
  }

  .header-title-detail {
    font-size: 1.15rem;
  }

  .info-grid,
  .validation-grid {
    grid-template-columns: 1fr;
    gap: 1rem;
  }

  .media-grid {
    grid-template-columns: 1fr;
    gap: 1rem;
  }

  .comparison-row {
    grid-template-columns: 1fr;
    gap: 1rem;
  }

  .action-buttons {
    flex-direction: column;
  }

  .btn-action {
    width: 100%;
    justify-content: center;
  }
}

/* ========== RESPONSIVE MOBILE ========== */
@media (max-width: 576px) {
  .detail-header-card {
    padding: 1rem;
    border-radius: 10px;
  }

  .header-left {
    gap: 0.85rem;
  }

  .header-icon-detail {
    width: 40px;
    height: 40px;
    font-size: 1.25rem;
  }

  .header-title-detail {
    font-size: 1.05rem;
  }

  .header-subtitle-detail {
    font-size: 0.8rem;
  }

  .info-card-body {
    padding: 1.15rem;
  }

  .info-grid {
    gap: 0.85rem;
  }

  .processing-card {
    flex-direction: column;
    text-align: center;
    padding: 1.15rem;
  }

  .validation-body {
    padding: 1rem 1.15rem;
  }

  .content-box-body {
    padding: 0.85rem;
    max-height: 250px;
  }

  .content-text,
  .content-textarea {
    font-size: 0.75rem;
  }

  .card-empty {
    min-height: 140px;
  }

  .btn-action {
    padding: 0.55rem 1rem;
    font-size: 0.8rem;
  }
}
</style>
@endpush

@push('scripts')
<script>
// Bootstrap fallback check
(function loadBootstrapFallback() {
    if (typeof window.bootstrap === 'undefined') {
        console.warn('Bootstrap tidak terdeteksi, memuat dari CDN...');
        const cdnCss = document.createElement('link');
        cdnCss.rel = 'stylesheet';
        cdnCss.href = 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css';
        document.head.appendChild(cdnCss);

        const cdnJs = document.createElement('script');
        cdnJs.src = 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js';
        cdnJs.onload = () => console.log('✓ Bootstrap CDN loaded');
        document.head.appendChild(cdnJs);
    } else {
        console.log('✓ Bootstrap loaded - Modal ready');
    }
})();

// ===== POLLING FOR AUTO-UPDATE AUDIO, TRANSKRIP, RINGKASAN =====
const khotbahId = {{ $khotbah->id_khotbah }};
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
let pollingTimer = null;

const pollStatus = async () => {
    try {
        const response = await fetch(`/admin/khotbah/${khotbahId}/processing-status`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': csrfToken,
            },
            cache: 'no-store',
        });

        if (!response.ok) {
            console.warn('❌ Polling request failed:', response.status);
            return;
        }

        const data = await response.json();
        console.log('📡 Polling response:', data);

        // Update audio player if audio file is available
        if (data.audio_url) {
            const audioContainer = document.querySelector('.info-item-full:has(.info-label:contains("Audio Khotbah"))');
            if (!audioContainer) {
                // Fallback: find by looking for all full-width items
                const fullWidthItems = document.querySelectorAll('.info-item-full');
                for (let item of fullWidthItems) {
                    const label = item.querySelector('.info-label');
                    if (label && label.textContent.includes('Audio Khotbah')) {
                        const valueDiv = item.querySelector('.info-value');
                        if (valueDiv && !valueDiv.querySelector('audio')) {
                            valueDiv.innerHTML = `
                                <audio controls class="audio-player">
                                    <source src="${data.audio_url}" type="audio/mpeg">
                                    Browser Anda tidak mendukung audio player.
                                </audio>
                            `;
                            console.log('✅ Audio player injected:', data.audio_url);
                        }
                        break;
                    }
                }
            }
        }

        // Update transkrip if available and changed
        if (data.transkrip_awal) {
            const transkriElement = document.querySelector('#transkrip-awal');
            if (transkriElement) {
                if (transkriElement.classList.contains('content-empty')) {
                    transkriElement.classList.remove('content-empty', 'card-empty');
                    transkriElement.classList.add('content-text', 'card-filled');
                    transkriElement.innerHTML = data.transkrip_awal;
                    console.log('✅ Transkrip updated');
                }
            }
        }

        // Update ringkasan if available and changed
        if (data.ringkasan_awal) {
            const ringkasanElement = document.querySelector('#ringkasan-awal');
            if (ringkasanElement) {
                if (ringkasanElement.classList.contains('content-empty')) {
                    ringkasanElement.classList.remove('content-empty', 'card-empty');
                    ringkasanElement.classList.add('content-text', 'card-filled');
                    // Handle both div and textarea
                    if (ringkasanElement.tagName === 'TEXTAREA') {
                        ringkasanElement.value = data.ringkasan_awal;
                    } else {
                        ringkasanElement.innerHTML = data.ringkasan_awal;
                    }
                    console.log('✅ Ringkasan updated');
                }
            }
        }

        // If done, hide processing card and stop polling
        if (data.done) {
            console.log('🎉 Processing complete!');
            const processingCard = document.querySelector('.processing-info-card');
            if (processingCard) {
                processingCard.style.display = 'none';
            }
            if (pollingTimer) {
                clearInterval(pollingTimer);
                pollingTimer = null;
                console.log('⏹️ Polling stopped');
            }
        }

    } catch (error) {
        console.error('❌ Polling error:', error);
    }
};

document.addEventListener('DOMContentLoaded', () => {
    // Check if processing card is visible (job still running)
    const processingCard = document.querySelector('.processing-info-card');
    if (processingCard && processingCard.offsetParent !== null) {
        console.log('🔄 Starting polling (every 4 seconds)...');
        // Poll every 4 seconds (can be customized to 3-5 seconds as needed)
        pollingTimer = setInterval(pollStatus, 4000);
        // Also check immediately
        pollStatus();
    } else {
        console.log('✓ No processing card visible - polling not needed');
    }
});
</script>
@endpush