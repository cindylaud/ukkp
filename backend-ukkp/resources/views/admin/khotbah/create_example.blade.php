{{-- resources/views/admin/khotbah/create.blade.php --}}
<form action="{{ route('admin.khotbah.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label for="judul" class="form-label">Judul Khotbah</label>
        <input type="text" class="form-control @error('judul') is-invalid @enderror" 
               id="judul" name="judul" value="{{ old('judul') }}" required>
        @error('judul')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="nama_pengkhotbah" class="form-label">Nama Pengkhotbah</label>
        <input type="text" class="form-control @error('nama_pengkhotbah') is-invalid @enderror" 
               id="nama_pengkhotbah" name="nama_pengkhotbah" value="{{ old('nama_pengkhotbah') }}" required>
        @error('nama_pengkhotbah')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="tanggal_khotbah" class="form-label">Tanggal Khotbah</label>
        <input type="date" class="form-control @error('tanggal_khotbah') is-invalid @enderror" 
               id="tanggal_khotbah" name="tanggal_khotbah" value="{{ old('tanggal_khotbah') }}" required>
        @error('tanggal_khotbah')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="audio_file" class="form-label">File Audio Khotbah</label>
        <input type="file" class="form-control @error('audio_file') is-invalid @enderror" 
               id="audio_file" name="audio_file" accept=".mp3,.wav,.m4a,audio/*" required>
        <small class="form-text text-muted">
            ✅ Format yang diterima: MP3, WAV, M4A (max. 50 MB)
        </small>
        @error('audio_file')
            <div class="invalid-feedback d-block">
                🚫 {{ $message }}
            </div>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary">
        📤 Upload & Proses
    </button>
</form>

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>⚠️ Validation Error!</strong>
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
