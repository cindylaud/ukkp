@extends('layouts.admin')

@section('title', 'Kelola Khotbah')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Kelola Khotbah</h1>
        <a href="{{ route('admin.khotbah.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Unggah Khotbah Baru
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Filter Section -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.khotbah.index') }}">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Cari Khotbah</label>
                        <input type="text" name="q" class="form-control" placeholder="Judul atau Pengkhotbah" value="{{ request('q') }}">
                    </div>
                    
                    <div class="col-md-2">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">Semua Status</option>
                            @foreach(['Draft', 'Menunggu Gembala', 'Revisi', 'Disetujui', 'Dipublikasikan'] as $status)
                                <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                                    {{ $status }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="col-md-2">
                        <label class="form-label">Topik</label>
                        <select name="topik" class="form-select">
                            <option value="">Semua Topik</option>
                            @foreach($topiks as $topik)
                                <option value="{{ $topik->id_topik_khotbah }}" {{ request('topik') == $topik->id_topik_khotbah ? 'selected' : '' }}>
                                    {{ $topik->nama_topik }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="col-md-2">
                        <label class="form-label">Dari Tanggal</label>
                        <input type="date" name="from" class="form-control" value="{{ request('from') }}">
                    </div>
                    
                    <div class="col-md-2">
                        <label class="form-label">Sampai Tanggal</label>
                        <input type="date" name="to" class="form-control" value="{{ request('to') }}">
                    </div>
                    
                    <div class="col-md-1">
                        <label class="form-label">&nbsp;</label>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Khotbah Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Judul Khotbah</th>
                            <th>Pengkhotbah</th>
                            <th>Tanggal</th>
                            <th>Topik</th>
                            <th>Status</th>
                            <th>Estimasi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($khotbahs as $khotbah)
                            @php
                                // Cache frequently accessed values to avoid repeated property access
                                $statusNama = $khotbah->statusKhotbah->nama_status ?? 'Draft';
                                $statusBadge = match($statusNama) {
                                    'Draft' => 'secondary',
                                    'Menunggu Gembala' => 'warning',
                                    'Revisi' => 'danger',
                                    'Disetujui' => 'info',
                                    'Dipublikasikan' => 'success',
                                    default => 'secondary'
                                };
                                $topikCount = $khotbah->topiks_count ?? $khotbah->topiks->count();
                            @endphp
                            <tr>
                                <td>
                                    <strong>{{ $khotbah->judul }}</strong>
                                    @if($khotbah->audio_file)
                                        <br><small class="text-muted">
                                            <i class="fas fa-file-audio"></i> Audio tersedia
                                        </small>
                                    @endif
                                </td>
                                <td>{{ $khotbah->nama_pengkhotbah }}</td>
                                <td>{{ $khotbah->tanggal_khotbah->format('d/m/Y') }}</td>
                                <td>
                                    @foreach($khotbah->topiks->take(2) as $topik)
                                        <span class="badge bg-info">{{ $topik->nama_topik }}</span>
                                    @endforeach
                                    @if($topikCount > 2)
                                        <span class="badge bg-secondary">+{{ $topikCount - 2 }}</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-{{ $statusBadge }}">
                                        {{ $statusNama }}
                                    </span>
                                    @if($khotbah->processing_status)
                                        <br>
                                        @php
                                            $procBadge = match($khotbah->processing_status) {
                                                'queued' => 'secondary',
                                                'running-stt' => 'primary',
                                                'running-summary' => 'info',
                                                'done' => 'success',
                                                'error' => 'danger',
                                                default => 'secondary'
                                            };
                                            $procLabel = match($khotbah->processing_status) {
                                                'queued' => 'Antrian',
                                                'running-stt' => 'STT...',
                                                'running-summary' => 'Ringkasan...',
                                                'done' => 'Selesai',
                                                'error' => 'Error',
                                                default => $khotbah->processing_status
                                            };
                                        @endphp
                                        <small>
                                            <span class="badge bg-{{ $procBadge }}">
                                                @if(in_array($khotbah->processing_status, ['running-stt', 'running-summary']))
                                                    <i class="fas fa-spinner fa-spin"></i>
                                                @endif
                                                {{ $procLabel }} {{ $khotbah->processing_percent }}%
                                            </span>
                                        </small>
                                    @endif
                                </td>
                                <td>
                                    @if($khotbah->estimasi)
                                        {{ $khotbah->estimasi }} menit
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.khotbah.show', $khotbah) }}" class="btn btn-sm btn-info" title="Lihat Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        
                                        @if($statusNama == 'Draft')
                                            <a href="{{ route('admin.khotbah.process', $khotbah) }}" class="btn btn-sm btn-warning" title="Proses STT">
                                                <i class="fas fa-cog"></i>
                                            </a>
                                        @endif
                                        
                                        @if($statusNama == 'Revisi')
                                            <form action="{{ route('admin.khotbah.accept-revision', $khotbah) }}" method="POST" style="display: inline;">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success" title="Terima Revisi" onclick="return confirm('Terima revisi dari gembala?')">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                        @endif
                                        
                                        @if(in_array($statusNama, ['Disetujui', 'Revisi']))
                                            <form action="{{ route('admin.khotbah.publish', $khotbah) }}" method="POST" style="display: inline;">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-primary" title="Publikasikan" onclick="return confirm('Publikasikan khotbah ini?')">
                                                    <i class="fas fa-upload"></i>
                                                </button>
                                            </form>
                                        @endif
                                        
                                        <a href="{{ route('admin.khotbah.edit', $khotbah) }}" class="btn btn-sm btn-secondary" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        
                                        <form action="{{ route('admin.khotbah.destroy', $khotbah) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Hapus" onclick="return confirm('Yakin hapus khotbah ini?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    <i class="fas fa-inbox fa-3x mb-3"></i>
                                    <p>Belum ada khotbah. Silakan unggah khotbah baru.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $khotbahs->appends(request()->query())->links() }}
            </div>
        </div>
    </div>

@endsection

@push('styles')
<style>
    .btn-group .btn {
        margin-right: 2px;
    }
    .table td {
        vertical-align: middle;
    }
</style>
@endpush