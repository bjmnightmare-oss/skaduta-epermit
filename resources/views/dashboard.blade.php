@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-md-12">
        <h2><i class="fas fa-tachometer-alt"></i> Dashboard</h2>
        <hr>
    </div>
</div>

@if(Auth::user()->role == 'student')
<!-- DASHBOARD SISWA -->
<div class="row mb-4 g-3">
    <div class="col-lg-4 col-md-6 col-sm-6 col-12">
        <div class="stat-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            <div class="card-body">
                <i class="fas fa-file-alt"></i>
                <h5 class="card-title">Total Izin</h5>
                <h2>{{ $stats['total'] ?? 0 }}</h2>
            </div>
        </div>
    </div>
    <div class="col-lg-4 col-md-6 col-sm-6 col-12">
        <div class="stat-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
            <div class="card-body">
                <i class="fas fa-clock"></i>
                <h5 class="card-title">Pending</h5>
                <h2>{{ $stats['pending'] ?? 0 }}</h2>
            </div>
        </div>
    </div>
    <div class="col-lg-4 col-md-6 col-sm-6 col-12">
        <div class="stat-card" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
            <div class="card-body">
                <i class="fas fa-check-circle"></i>
                <h5 class="card-title">Disetujui</h5>
                <h2>{{ $stats['approved'] ?? 0 }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5><i class="fas fa-history"></i> Izin Terbaru</h5>
                <a href="{{ route('permits.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Ajukan Izin Baru
                </a>
            </div>
            <div class="card-body">
                @if(isset($permits) && $permits->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Jenis Izin</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($permits as $permit)
                                <tr>
                                    <td>
                                        @if($permit->permit_date)
                                            <strong>{{ $permit->permit_date->format('d/m/Y') }}</strong>
                                            @if($permit->start_time && $permit->end_time)
                                                <br><small class="text-muted">
                                                    <i class="fas fa-clock"></i> 
                                                    {{ \Carbon\Carbon::parse($permit->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($permit->end_time)->format('H:i') }}
                                                </small>
                                            @endif
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>{{ $permit->type->name }}</td>
                                    <td>
                                        @if($permit->status == 'approved')
                                            <span class="badge bg-success">Disetujui</span>
                                        @elseif($permit->status == 'rejected')
                                            <span class="badge bg-danger">Ditolak</span>
                                        @else
                                            <span class="badge bg-warning">Menunggu</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('permits.show', $permit) }}" class="btn btn-info btn-sm">
                                            <i class="fas fa-eye"></i> Lihat
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted text-center">Belum ada pengajuan izin.</p>
                @endif
            </div>
        </div>
    </div>
</div>

@elseif(Auth::user()->role == 'teacher')
<!-- DASHBOARD GURU -->
<div class="row mb-4 g-3">
    <div class="col-lg-4 col-md-6 col-sm-6 col-12">
        <div class="stat-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
            <div class="card-body">
                <i class="fas fa-clock"></i>
                <h5 class="card-title">Menunggu Persetujuan</h5>
                <h2>{{ $stats['pending'] ?? 0 }}</h2>
            </div>
        </div>
    </div>
    <div class="col-lg-4 col-md-6 col-sm-6 col-12">
        <div class="stat-card" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
            <div class="card-body">
                <i class="fas fa-check"></i>
                <h5 class="card-title">Disetujui Hari Ini</h5>
                <h2>{{ $stats['approved_today'] ?? 0 }}</h2>
            </div>
        </div>
    </div>
    <div class="col-lg-4 col-md-6 col-sm-6 col-12">
        <div class="stat-card" style="background: linear-gradient(135deg, #eb3349 0%, #f45c43 100%);">
            <div class="card-body">
                <i class="fas fa-times"></i>
                <h5 class="card-title">Ditolak Hari Ini</h5>
                <h2>{{ $stats['rejected_today'] ?? 0 }}</h2>
            </div>
        </div>
    </div>
</div>

@if(isset($permits) && $permits->count() > 0)
<div class="card">
    <div class="card-header">
        <h5><i class="fas fa-list"></i> Pengajuan Izin Menunggu</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Siswa</th>
                        <th>Kelas</th>
                        <th>Jenis Izin</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($permits as $permit)
                    <tr>
                        <td>{{ $permit->student->name }}</td>
                        <td>
                            @if($permit->student->grade && $permit->student->major)
                                {{ $permit->student->grade }} {{ $permit->student->major }}
                            @else
                                -
                            @endif
                        </td>
                        <td>{{ $permit->type->name }}</td>
                        <td>
                            @if($permit->permit_date)
                                {{ $permit->permit_date->format('d/m/Y') }}
                                @if($permit->start_time && $permit->end_time)
                                    <br><small>{{ \Carbon\Carbon::parse($permit->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($permit->end_time)->format('H:i') }}</small>
                                @endif
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('permits.show', $permit) }}" class="btn btn-info btn-sm">
                                <i class="fas fa-eye"></i> Review
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@else
<div class="alert alert-info">
    <i class="fas fa-info-circle"></i> Tidak ada pengajuan izin yang menunggu persetujuan.
</div>
@endif

@else
<!-- DASHBOARD ADMIN -->
<div class="row">
    <div class="col-md-4 mb-3">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-file-alt"></i> Total Izin</h5>
                <h2>{{ $stats['total_permits'] ?? 0 }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-users"></i> Total Siswa</h5>
                <h2>{{ $stats['total_students'] ?? 0 }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-clock"></i> Izin Pending</h5>
                <h2>{{ $stats['pending_permits'] ?? 0 }}</h2>
            </div>
        </div>
    </div>
</div>
@endif

@endsection