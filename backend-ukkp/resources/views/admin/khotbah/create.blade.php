@extends('layouts.admin')

@section('title', 'Unggah Khotbah Baru')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0">Unggah Khotbah Baru</h1>
        <p class="text-muted mb-0">Langkah 1: Upload Audio & Metadata</p>
    </div>
    <a href="{{ route('admin.khotbah.index') }}" class="btn btn-outline-secondary">Kembali</a>
</div>

<div class="card">
    <div class="card-body">

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Terjadi Kesalahan:</strong>
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

    <form id="khotbahUploadForm" action="{{ route('admin.khotbah.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="row g-3">
                <!-- Audio File Upload -->
                <div class="col-12">
                    <label for="audio_file" class="form-label fw-bold">File Audio Khotbah <span class="text-danger">*</span></label>
                    <input type="file" class="form-control" id="audio_file" name="audio_file" accept=".mp3,.wav,.m4a" required>
                    <small class="form-text text-muted">Format: MP3, WAV, atau M4A. Maksimal 50MB.</small>
                </div>

                <!-- Judul -->
                <div class="col-md-6">
                    <label for="judul" class="form-label fw-bold">Judul Khotbah <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="judul" name="judul" value="{{ old('judul') }}" required>
                </div>

                <!-- Nama Pengkhotbah -->
                <div class="col-md-6">
                    <label for="nama_pengkhotbah" class="form-label fw-bold">Nama Pengkhotbah <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="nama_pengkhotbah" name="nama_pengkhotbah" value="{{ old('nama_pengkhotbah') }}" required>
                </div>

                <!-- Tanggal Khotbah -->
                <div class="col-md-6">
                    <label for="tanggal_khotbah" class="form-label fw-bold">Tanggal Khotbah <span class="text-danger">*</span></label>
                    <input type="date" class="form-control" id="tanggal_khotbah" name="tanggal_khotbah" value="{{ old('tanggal_khotbah') }}" required>
                    @error('tanggal_khotbah')
                        <small class="text-danger d-block mt-1">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('admin.khotbah.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-upload"></i> Upload & Proses Selanjutnya
                </button>
            </div>
        </form>
    </div>
</div>

@endsection