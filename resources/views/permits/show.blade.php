@extends('layouts.app')

@section('title', 'Detail Izin')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10 col-md-12">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0"><i class="fas fa-file-alt"></i> Detail Izin</h4>
            </div>
            <div class="card-body">
                <!-- Informasi Siswa -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5 class="text-muted">Informasi Siswa</h5>
                        <hr>
                        <p><strong>Nama Siswa:</strong> {{ $permit->student->name }}</p>
                       
                        <p><strong>Email:</strong> {{ $permit->student->email }}</p>
                    </div>
                    <div class="col-md-6">
                        <h5 class="text-muted">Informasi Izin</h5>
                        <hr>
                        <p><strong>Jenis Izin:</strong> 
                            <span class="badge bg-info">{{ $permit->type->name }}</span>
                        </p>
                        <p><strong>Status:</strong> 
                            @if($permit->status == 'approved')
                                <span class="badge bg-success">
                                    <i class="fas fa-check-circle"></i> Disetujui
                                </span>
                            @elseif($permit->status == 'rejected')
                                <span class="badge bg-danger">
                                    <i class="fas fa-times-circle"></i> Ditolak
                                </span>
                            @else
                                <span class="badge bg-warning">
                                    <i class="fas fa-clock"></i> Menunggu Persetujuan
                                </span>
                            @endif
                        </p>
                        <p><strong>Kode Verifikasi:</strong> 
                            <code>{{ $permit->verification_code }}</code>
                        </p>
                        <p><strong>Tanggal Pengajuan:</strong> 
                            {{ $permit->created_at->format('d/m/Y H:i') }}
                        </p>
                    </div>
                </div>

                <!-- Periode Izin -->
                <div class="card bg-light mb-4">
                    <div class="card-body">
                        <h5 class="text-muted">Periode Izin</h5>
                        <hr>
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Tanggal Izin:</strong> 
                                    {{ $permit->permit_date->format('d/m/Y') }}
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Waktu:</strong> 
                                    {{ \Carbon\Carbon::parse($permit->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($permit->end_time)->format('H:i') }}
                                </p>
                            </div>
                        </div>
                        <p><strong>Durasi:</strong> 
                            @php
                                $start = \Carbon\Carbon::parse($permit->start_time);
                                $end = \Carbon\Carbon::parse($permit->end_time);
                                $totalMinutes = $start->diffInMinutes($end);
                                $diffHours = floor($totalMinutes / 60);
                                $diffMinutes = $totalMinutes % 60;
                            @endphp
                            <span class="badge bg-secondary">{{ $diffHours }} jam {{ $diffMinutes }} menit</span>
                        </p>
                    </div>
                </div>

                <!-- Alasan Izin -->
                <div class="mb-4">
                    <h5 class="text-muted">Alasan Izin</h5>
                    <hr>
                    <div class="alert alert-light border">
                        <p class="mb-0">{{ $permit->reason }}</p>
                    </div>
                </div>

                <!-- Informasi Persetujuan (jika sudah disetujui/ditolak) -->
                @if($permit->status == 'approved' || $permit->status == 'rejected')
                <div class="card mb-4 {{ $permit->status == 'approved' ? 'bg-success bg-opacity-10' : 'bg-danger bg-opacity-10' }}">
                    <div class="card-body">
                        <h5 class="text-muted">Informasi Persetujuan</h5>
                        <hr>
                        <p><strong>Disetujui/Ditolak Oleh:</strong> 
                            {{ $permit->approver->name ?? '-' }}
                        </p>
                        <p><strong>Waktu:</strong> 
                            {{ $permit->approved_at ? $permit->approved_at->format('d/m/Y H:i') : '-' }}
                        </p>
                        @if($permit->status == 'rejected' && $permit->rejection_reason)
                        <p><strong>Alasan Penolakan:</strong></p>
                        <div class="alert alert-danger">
                            {{ $permit->rejection_reason }}
                        </div>
                        @endif
                    </div>
                </div>
                @endif

                <!-- Tombol Forward ke WhatsApp (HANYA UNTUK SISWA dan status approved) -->
                @if(Auth::user()->role == 'student' && $permit->status == 'approved')
                <div class="card border-success mb-4">
                    <div class="card-header bg-success bg-opacity-25">
                        <h5 class="mb-0"><i class="fab fa-whatsapp"></i> Forward ke Satpam</h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted">Kirim tiket izin yang sudah disetujui ke satpam melalui WhatsApp atau tunjukkan langsung kepada satpam</p>
                        <div class="d-flex gap-2 flex-wrap">
                            <a href="{{ route('permits.ticket', $permit) }}" target="_blank" class="btn btn-outline-primary">
                                <i class="fas fa-file-pdf"></i> Lihat PDF Tiket
                            </a>
                            <button type="button" class="btn btn-success" id="whatsappBtn" onclick="forwardToWhatsApp({{ $permit->id }})">
                                <i class="fab fa-whatsapp"></i> Forward ke WhatsApp Satpam
                            </button>
                        </div>
                        <div id="loadingMessage" class="mt-2" style="display: none;">
                            <div class="alert alert-info">
                                <i class="fas fa-spinner fa-spin"></i> Sedang membuat PDF...
                            </div>
                        </div>
                    </div>
                </div>
                @endif


                <!-- Tombol Kembali -->
                <div class="mt-4">
                    @if(Auth::user()->role == 'teacher')
                        <a href="{{ route('teacher.permits') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali ke Daftar Izin
                        </a>
                    @else
                        <a href="{{ route('permits.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali ke Daftar Izin
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@if(Auth::user()->role == 'student' && $permit->status == 'approved')
@push('scripts')
<script>
async function forwardToWhatsApp(permitId) {
    const phoneNumber = '6283141885464'; // Format internasional tanpa + dan 0
    const btn = document.getElementById('whatsappBtn');
    const loadingMsg = document.getElementById('loadingMessage');
    
    // Disable button dan tampilkan loading
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Membuat PDF...';
    loadingMsg.style.display = 'block';
    
    try {
        // Generate PDF dan dapatkan URL
        const response = await fetch('{{ url("/permits") }}/' + permitId + '/ticket/generate');
        const data = await response.json();
        
        if (data.success && data.file_url) {
            // URL file PDF (menggunakan APP_URL, bukan IP)
            const pdfUrl = '{{ config("app.url") }}' + data.file_url;
            
            // Pesan untuk WhatsApp
            const message = encodeURIComponent(
                'Halo Satpam,\n\n' +
                'Saya ingin mengirimkan tiket izin yang sudah disetujui.\n\n' +
                'Silakan download tiket izin melalui link berikut:\n' +
                pdfUrl + '\n\n' +
                'Terima kasih.'
            );
            
            // URL WhatsApp Web/API
            const whatsappUrl = `https://wa.me/${phoneNumber}?text=${message}`;
            
            // Buka WhatsApp
            window.open(whatsappUrl, '_blank');
            
            // Reset button
            btn.disabled = false;
            btn.innerHTML = '<i class="fab fa-whatsapp"></i> Forward ke WhatsApp Satpam';
            loadingMsg.style.display = 'none';
        } else {
            throw new Error('Gagal membuat PDF');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Terjadi kesalahan saat membuat PDF. Silakan coba lagi.');
        btn.disabled = false;
        btn.innerHTML = '<i class="fab fa-whatsapp"></i> Forward ke WhatsApp Satpam';
        loadingMsg.style.display = 'none';
    }
}
</script>
@endpush
@endif
@endsection