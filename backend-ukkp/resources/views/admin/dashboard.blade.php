@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
    </div>

    <!-- Statistics Cards -->
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Khotbah</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalKhotbah }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-microphone-alt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Kesaksian</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalKesaksian }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-comment-alt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Jemaat</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalJemaat }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Kesaksian Pending</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $kesaksianPending }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activities -->
    <div class="row">
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Khotbah Terbaru</h6>
                    <a href="{{ route('admin.khotbah.index') }}" class="btn btn-sm btn-primary">Lihat Semua</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Judul</th>
                                    <th>Pengkhotbah</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentKhotbah as $khotbah)
                                <tr>
                                    <td>{{ $khotbah->judul }}</td>
                                    <td>{{ $khotbah->nama_pengkhotbah }}</td>
                                    <td>{{ $khotbah->tanggal->format('d/m/Y') }}</td>
                                    <td>
                                        <span class="badge bg-{{ $khotbah->statusKhotbah->nama_status === 'active' ? 'success' : 'warning' }}">
                                            {{ $khotbah->statusKhotbah->nama_status }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Kesaksian Pending</h6>
                    <a href="{{ route('admin.kesaksian.index') }}" class="btn btn-sm btn-primary">Lihat Semua</a>
                </div>
                <div class="card-body">
                    @foreach($pendingKesaksian as $kesaksian)
                    <div class="border-bottom pb-3 mb-3">
                        <h6 class="font-weight-bold">{{ $kesaksian->user->nama }}</h6>
                        <p class="small text-muted mb-2">
                            {{ $kesaksian->created_at->diffForHumans() }} - 
                            {{ $kesaksian->doneKhotbah->khotbah->judul }}
                        </p>
                        <p class="mb-0">{{ Str::limit($kesaksian->isi_kesaksian, 100) }}</p>
                        <a href="{{ route('admin.kesaksian.show', $kesaksian->id_kesaksian) }}" 
                           class="btn btn-sm btn-info mt-2">Review</a>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection