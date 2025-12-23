@extends('layouts.app')

@section('title', 'Manajemen Izin - Guru')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-tasks"></i> Manajemen Persetujuan Izin</h2>
            <div class="btn-group">
                <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>
</div>


<!-- Statistics Cards -->
<div class="row mb-4 g-3">
    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="stat-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            <div class="card-body">
                <i class="fas fa-file-alt"></i>
                <h5 class="card-title">Total Izin</h5>
                <h2>{{ $permits->count() }}</h2>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="stat-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
            <div class="card-body">
                <i class="fas fa-clock"></i>
                <h5 class="card-title">Menunggu</h5>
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

<!-- Filter Tabs -->
<ul class="nav nav-tabs mb-4" id="permitTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="pending-tab" data-bs-toggle="tab" data-bs-target="#pending" type="button" role="tab">
            <i class="fas fa-clock"></i> Menunggu Persetujuan
            <span class="badge bg-warning ms-1">{{ $permits->where('status', 'pending')->count() }}</span>
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="approved-tab" data-bs-toggle="tab" data-bs-target="#approved" type="button" role="tab">
            <i class="fas fa-check"></i> Disetujui
            <span class="badge bg-success ms-1">{{ $permits->where('status', 'approved')->count() }}</span>
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="rejected-tab" data-bs-toggle="tab" data-bs-target="#rejected" type="button" role="tab">
            <i class="fas fa-times"></i> Ditolak
            <span class="badge bg-danger ms-1">{{ $permits->where('status', 'rejected')->count() }}</span>
        </button>
    </li>
</ul>

<!-- Tab Content -->
<div class="tab-content" id="permitTabsContent">
    <!-- Pending Tab -->
    <div class="tab-pane fade show active" id="pending" role="tabpanel">
        @php $pendingPermits = $permits->where('status', 'pending') @endphp
        @if($pendingPermits->count() > 0)
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-warning">
                        <tr>
                            <th>#</th>
                            <th>Siswa</th>
                            <th>Kelas</th>
                            <th>Jenis Izin</th>
                            <th>Periode</th>
                            <th>Durasi</th>
                            <th>Alasan</th>
                            <th>Tanggal Ajuan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pendingPermits as $permit)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <strong>{{ $permit->student->name }}</strong>
                                @if($permit->student->nisn)
                                    <br><small class="text-muted">NISN: {{ $permit->student->nisn }}</small>
                                @endif
                            </td>
                            <td>
                                @if($permit->student->grade && $permit->student->major)
                                    {{ $permit->student->grade }} {{ $permit->student->major }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-info">{{ $permit->type->name }}</span>
                            </td>
                            <td>
                                {{ $permit->permit_date->format('d/m/Y') }}<br>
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
                                <span class="badge bg-secondary">{{ $diffHours }} jam {{ $diffMinutes }} menit</span>
                            </td>
                            <td>
                                <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#reasonModal{{ $permit->id }}">
                                    <i class="fas fa-eye"></i> Lihat
                                </button>
                            </td>
                            <td>
                                <small>{{ $permit->created_at->format('d/m/Y H:i') }}</small>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <form action="{{ route('permits.approve', $permit->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-success" title="Setujui" onclick="return confirm('Setujui pengajuan izin ini?')">
                                            <i class="fas fa-check"></i> Setujui
                                        </button>
                                    </form>
                                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $permit->id }}" title="Tolak">
                                        <i class="fas fa-times"></i> Tolak
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <!-- Reason Modal -->
                        <div class="modal fade" id="reasonModal{{ $permit->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Alasan Izin - {{ $permit->student->name }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p><strong>Jenis Izin:</strong> {{ $permit->type->name }}</p>
                                        <p><strong>Periode:</strong> {{ $permit->permit_date->format('d/m/Y') }} {{ \Carbon\Carbon::parse($permit->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($permit->end_time)->format('H:i') }}</p>
                                        <hr>
                                        <p><strong>Alasan:</strong></p>
                                        <p>{{ $permit->reason }}</p>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Reject Modal -->
                        <div class="modal fade" id="rejectModal{{ $permit->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Tolak Pengajuan Izin</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form action="{{ route('permits.reject', $permit->id) }}" method="POST">
                                        @csrf
                                        <div class="modal-body">
                                            <p><strong>Siswa:</strong> {{ $permit->student->name }}</p>
                                            <p><strong>Periode:</strong> {{ $permit->permit_date->format('d/m/Y') }} {{ \Carbon\Carbon::parse($permit->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($permit->end_time)->format('H:i') }}</p>
                                            
                                            <div class="mb-3">
                                                <label for="rejection_reason" class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                                                <textarea class="form-control" id="rejection_reason" name="rejection_reason" rows="4" placeholder="Berikan alasan jelas mengapa izin ini ditolak..." required></textarea>
                                                <div class="form-text">Alasan penolakan akan dikirimkan kepada siswa</div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-danger">Tolak Izin</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-check-circle fa-4x text-success mb-3"></i>
                <h4 class="text-success">Tidak ada izin yang menunggu persetujuan</h4>
                <p class="text-muted">Semua pengajuan izin telah diproses</p>
            </div>
        @endif
    </div>

    <!-- Approved Tab -->
    <div class="tab-pane fade" id="approved" role="tabpanel">
        @php $approvedPermits = $permits->where('status', 'approved') @endphp
        @if($approvedPermits->count() > 0)
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-success">
                        <tr>
                            <th>#</th>
                            <th>Siswa</th>
                            <th>Kelas</th>
                            <th>Jenis Izin</th>
                            <th>Periode</th>
                            <th>Disetujui Oleh</th>
                            <th>Waktu Persetujuan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($approvedPermits as $permit)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $permit->student->name }}</td>
                            <td>{{ $permit->student->class->name ?? '-' }}</td>
                            <td><span class="badge bg-info">{{ $permit->type->name }}</span></td>
                            <td>
                                {{ $permit->permit_date->format('d/m/Y') }}<br>
                                <small>{{ \Carbon\Carbon::parse($permit->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($permit->end_time)->format('H:i') }}</small>
                            </td>
                            <td>{{ $permit->approver->name ?? '-' }}</td>
                            <td>
                                @if($permit->approved_at)
                                    {{ $permit->approved_at->format('d/m/Y H:i') }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#detailModal{{ $permit->id }}">
                                    <i class="fas fa-eye"></i> Detail
                                </button>
                            </td>
                        </tr>

                        <!-- Detail Modal -->
                        <div class="modal fade" id="detailModal{{ $permit->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Detail Izin - {{ $permit->student->name }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <strong>Siswa:</strong><br>
                                                {{ $permit->student->name }}
                                            </div>
                                            <div class="col-md-6">
                                                <strong>Kelas:</strong><br>
                                                @if($permit->student->grade && $permit->student->major)
                                                    {{ $permit->student->grade }} {{ $permit->student->major }}
                                                @else
                                                    -
                                                @endif
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <strong>Jenis Izin:</strong><br>
                                                {{ $permit->type->name }}
                                            </div>
                                            <div class="col-md-6">
                                                <strong>Status:</strong><br>
                                                <span class="badge bg-success">Disetujui</span>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <strong>Periode:</strong><br>
                                                {{ $permit->permit_date->format('d/m/Y') }} {{ \Carbon\Carbon::parse($permit->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($permit->end_time)->format('H:i') }}
                                            </div>
                                            <div class="col-md-6">
                                                <strong>Durasi:</strong><br>
                                                @php
                                                    $start = \Carbon\Carbon::parse($permit->start_time);
                                                    $end = \Carbon\Carbon::parse($permit->end_time);
                                                    $totalMinutes = $start->diffInMinutes($end);
                                                    $diffHours = floor($totalMinutes / 60);
                                                    $diffMinutes = $totalMinutes % 60;
                                                @endphp
                                                {{ $diffHours }} jam {{ $diffMinutes }} menit
                                            </div>
                                        </div>
                                        <hr>
                                        <strong>Alasan:</strong><br>
                                        <p>{{ $permit->reason }}</p>
                                        <hr>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <strong>Disetujui Oleh:</strong><br>
                                                {{ $permit->approver->name ?? '-' }}
                                            </div>
                                            <div class="col-md-6">
                                                <strong>Waktu:</strong><br>
                                                @if($permit->approved_at)
                                                    {{ $permit->approved_at->format('d/m/Y H:i') }}
                                                @else
                                                    -
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                <h4 class="text-muted">Belum ada izin yang disetujui</h4>
            </div>
        @endif
    </div>

    <!-- Rejected Tab -->
    <div class="tab-pane fade" id="rejected" role="tabpanel">
        @php $rejectedPermits = $permits->where('status', 'rejected') @endphp
        @if($rejectedPermits->count() > 0)
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-danger">
                        <tr>
                            <th>#</th>
                            <th>Siswa</th>
                            <th>Kelas</th>
                            <th>Jenis Izin</th>
                            <th>Periode</th>
                            <th>Alasan Penolakan</th>
                            <th>Ditolak Oleh</th>
                            <th>Waktu Penolakan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rejectedPermits as $permit)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $permit->student->name }}</td>
                            <td>{{ $permit->student->class->name ?? '-' }}</td>
                            <td><span class="badge bg-info">{{ $permit->type->name }}</span></td>
                            <td>
                                {{ $permit->permit_date->format('d/m/Y') }}<br>
                                <small>{{ \Carbon\Carbon::parse($permit->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($permit->end_time)->format('H:i') }}</small>
                            </td>
                            <td>
                                <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#rejectionDetailModal{{ $permit->id }}">
                                    <i class="fas fa-eye"></i> Lihat Alasan
                                </button>
                            </td>
                            <td>{{ $permit->approver->name ?? '-' }}</td>
                            <td>
                                @if($permit->approved_at)
                                    {{ $permit->approved_at->format('d/m/Y H:i') }}
                                @else
                                    -
                                @endif
                            </td>
                        </tr>

                        <!-- Rejection Detail Modal -->
                        <div class="modal fade" id="rejectionDetailModal{{ $permit->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Alasan Penolakan - {{ $permit->student->name }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p><strong>Alasan Penolakan:</strong></p>
                                        <div class="alert alert-danger">
                                            {{ $permit->rejection_reason }}
                                        </div>
                                        <hr>
                                        <p><strong>Ditolak oleh:</strong> {{ $permit->approver->name ?? '-' }}</p>
                                        <p><strong>Waktu:</strong> {{ $permit->approved_at->format('d/m/Y H:i') }}</p>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                <h4 class="text-muted">Belum ada izin yang ditolak</h4>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-show tab based on URL hash
    const hash = window.location.hash;
    if (hash) {
        const triggerEl = document.querySelector(`[data-bs-target="${hash}"]`);
        if (triggerEl) {
            new bootstrap.Tab(triggerEl).show();
        }
    }

    // Add confirmation for approve action
    const approveForms = document.querySelectorAll('form[action*="approve"]');
    approveForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!confirm('Anda yakin ingin menyetujui pengajuan izin ini?')) {
                e.preventDefault();
            }
        });
    });
});
</script>
@endpush