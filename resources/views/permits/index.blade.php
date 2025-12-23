@extends('layouts.app')

@section('title', 'Daftar Izin')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
            <h2><i class="fas fa-list"></i> Daftar Pengajuan Izin</h2>
            <a href="{{ route('permits.create') }}" class="btn btn-primary mt-2 mt-md-0">
                <i class="fas fa-plus"></i> Ajukan Izin Baru
            </a>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4 g-3">
    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="stat-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            <div class="card-body">
                <i class="fas fa-file-alt"></i>
                <h5 class="card-title">Total</h5>
                <h2>{{ $permits->count() }}</h2>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="stat-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
            <div class="card-body">
                <i class="fas fa-clock"></i>
                <h5 class="card-title">Pending</h5>
                <h2>{{ $permits->where('status', 'pending')->count() }}</h2>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="stat-card" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
            <div class="card-body">
                <i class="fas fa-check-circle"></i>
                <h5 class="card-title">Disetujui</h5>
                <h2>{{ $permits->where('status', 'approved')->count() }}</h2>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="stat-card" style="background: linear-gradient(135deg, #eb3349 0%, #f45c43 100%);">
            <div class="card-body">
                <i class="fas fa-times-circle"></i>
                <h5 class="card-title">Ditolak</h5>
                <h2>{{ $permits->where('status', 'rejected')->count() }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        @if($permits->count() > 0)
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Tanggal Pengajuan</th>
                            <th>Jenis Izin</th>
                            <th>Periode</th>
                            <th>Durasi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($permits as $permit)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $permit->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <strong>{{ $permit->type->name }}</strong>
                                @if($permit->type->description)
                                    <br><small class="text-muted">{{ $permit->type->description }}</small>
                                @endif
                            </td>
                            <td>
                                {{ $permit->permit_date->format('d/m/Y') }} <br>
                                <small>{{ \Carbon\Carbon::parse($permit->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($permit->end_time)->format('H:i') }}</small>
                            </td>
                            <td>
                                @php
                                    $start = \Carbon\Carbon::parse($permit->start_time);
                                    $end = \Carbon\Carbon::parse($permit->end_time);
                                    $totalMinutes = $start->diffInMinutes($end);
                                    $diffHours = floor($totalMinutes / 60);
                                    $diffMinutes = $totalMinutes % 60;
                                @endphp
                                <span class="badge bg-info">{{ $diffHours }} jam {{ $diffMinutes }} menit</span>
                            </td>
                            <td>
                                @if($permit->status == 'approved')
                                    <span class="badge bg-success">
                                        <i class="fas fa-check"></i> Disetujui
                                    </span>
                                    @if($permit->approved_at)
                                        <br><small>{{ $permit->approved_at->format('d/m/Y H:i') }}</small>
                                    @endif
                                @elseif($permit->status == 'rejected')
                                    <span class="badge bg-danger">
                                        <i class="fas fa-times"></i> Ditolak
                                    </span>
                                    @if($permit->rejection_reason)
                                        <br><small class="text-muted" title="{{ $permit->rejection_reason }}">
                                            {{ Str::limit($permit->rejection_reason, 30) }}
                                        </small>
                                    @endif
                                @else
                                    <span class="badge bg-warning">
                                        <i class="fas fa-clock"></i> Menunggu
                                    </span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('permits.show', $permit) }}" class="btn btn-info btn-sm" title="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if($permit->status == 'pending')
                                    <form action="{{ route('permits.destroy', $permit) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin membatalkan pengajuan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" title="Batalkan">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                <h4 class="text-muted">Belum ada pengajuan izin</h4>
                <p class="text-muted">Mulai ajukan izin pertama Anda</p>
                <a href="{{ route('permits.create') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-plus"></i> Ajukan Izin Pertama
                </a>
            </div>
        @endif
    </div>
</div>
@endsection