@extends('layouts.admin')

@section('title', 'Kelola Khotbah')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Daftar Khotbah</h1>
        <a href="{{ route('admin.khotbah.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Unggah Khotbah Baru
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th style="width:60px;">No</th>
                            <th>Judul</th>
                            <th style="white-space:nowrap;">Tanggal</th>
                            <th>Topik</th>
                            <th>Status</th>
                            <th style="width:120px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($khotbahs as $index => $khotbah)
                            <tr>
                                <td>{{ ($khotbahs->currentPage() - 1) * $khotbahs->perPage() + $loop->iteration }}</td>
                                <td class="fw-semibold">{{ $khotbah->judul }}</td>
                                <td>{{ optional($khotbah->tanggal)->format('d/m/Y') }}</td>
                                <td>{{ $khotbah->topik->nama ?? '-' }}</td>
                                <td>
                                    @php($statusNama = $khotbah->status->nama ?? null)
                                    @php($statusWarna = $khotbah->status->warna ?? null)
                                    @if($statusNama)
                                        <span class="badge bg-{{ $statusWarna ?? 'secondary' }}">{{ $statusNama }}</span>
                                    @else
                                        <span class="badge bg-secondary">-</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('admin.khotbah.edit', $khotbah->id) }}" class="btn btn-warning">Edit</a>
                                        <form action="{{ route('admin.khotbah.destroy', $khotbah->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus khotbah ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">Tidak ada data khotbah</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $khotbahs->links() }}
            </div>
        </div>
    </div>

@endsection

@section('scripts')
<script src="https://kit.fontawesome.com/your-fontawesome-kit.js"></script>
@endsection