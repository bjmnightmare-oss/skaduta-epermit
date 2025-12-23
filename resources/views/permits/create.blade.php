@extends('layouts.app')

@section('title', 'Ajukan Izin')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10 col-md-12">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0"><i class="fas fa-plus-circle"></i> Ajukan Izin Baru</h4>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('permits.store') }}" method="POST" id="permitForm">
                    @csrf
                    
                    <!-- Jenis Izin -->
                    <div class="mb-4">
                        <label for="permit_type_id" class="form-label fw-bold">
                            <i class="fas fa-list"></i> Jenis Izin <span class="text-danger">*</span>
                        </label>
                        <select class="form-select form-select-lg @error('permit_type_id') is-invalid @enderror" 
                                id="permit_type_id" name="permit_type_id" required>
                            <option value="">-- Pilih Jenis Izin --</option>
                            @foreach($types as $type)
                                <option value="{{ $type->id }}" 
                                    {{ old('permit_type_id') == $type->id ? 'selected' : '' }}>
                                    {{ $type->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('permit_type_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Pilih jenis izin yang sesuai dengan keperluan Anda</div>
                    </div>

                    <!-- Tanggal dan Waktu Izin -->
                    <div class="mb-4">
                        <label for="permit_date" class="form-label fw-bold">
                            <i class="fas fa-calendar"></i> Tanggal Izin <span class="text-danger">*</span>
                        </label>
                        <input type="date" class="form-control form-control-lg @error('permit_date') is-invalid @enderror" 
                               id="permit_date" name="permit_date" 
                               value="{{ old('permit_date') }}" required>
                        @error('permit_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="start_time" class="form-label fw-bold">
                                    <i class="fas fa-clock"></i> Waktu Mulai <span class="text-danger">*</span>
                                </label>
                                <input type="time" class="form-control form-control-lg @error('start_time') is-invalid @enderror" 
                                       id="start_time" name="start_time" 
                                       value="{{ old('start_time') }}" required>
                                @error('start_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="end_time" class="form-label fw-bold">
                                    <i class="fas fa-clock"></i> Waktu Selesai <span class="text-danger">*</span>
                                </label>
                                <input type="time" class="form-control form-control-lg @error('end_time') is-invalid @enderror" 
                                       id="end_time" name="end_time" 
                                       value="{{ old('end_time') }}" required>
                                @error('end_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Info Durasi -->
                    <div class="alert alert-info mb-4" id="durationInfo" style="display: none;">
                        <i class="fas fa-info-circle"></i> 
                        <span id="durationText">Durasi izin: 0 jam 0 menit</span>
                    </div>

                    <!-- Alasan Izin -->
                    <div class="mb-4">
                        <label for="reason" class="form-label fw-bold">
                            <i class="fas fa-comment"></i> Alasan Izin <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control form-control-lg @error('reason') is-invalid @enderror" 
                                  id="reason" name="reason" rows="5" 
                                  placeholder="Tuliskan alasan lengkap mengajukan izin. Contoh: Saya izin pulang karena badan saya meriang, mohon bapak/ibu dapat mengizinkannya." 
                                  required>{{ old('reason') }}</textarea>
                        @error('reason')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Jelaskan alasan izin dengan jelas dan lengkap</div>
                    </div>

                    <!-- Data Siswa -->
                    <div class="card mb-4" style="background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); border: none;">
                        <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                            <h6 class="mb-0 text-white"><i class="fas fa-user-graduate"></i> Data Siswa</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <strong>Nama:</strong> {{ Auth::user()->name }}
                                </div>
                                <div class="col-md-6">
                                    <strong>Role:</strong> {{ ucfirst(Auth::user()->role) }}
                                </div>
                            </div>
                            <div class="row mt-2">
                               
                                @if(Auth::user()->class)
                                
                                @endif
                            </div>
                            
                            <!-- Pilihan Kelas dan Jurusan -->
                            <div class="row mt-3">
                                <div class="col-md-6 mb-3">
                                    <label for="grade" class="form-label fw-bold">
                                        <i class="fas fa-graduation-cap"></i> Kelas <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select form-select-lg @error('grade') is-invalid @enderror" 
                                            id="grade" name="grade" required>
                                        <option value="">-- Pilih Kelas --</option>
                                        <option value="X" {{ old('grade', Auth::user()->grade) == 'X' ? 'selected' : '' }}>X</option>
                                        <option value="XI" {{ old('grade', Auth::user()->grade) == 'XI' ? 'selected' : '' }}>XI</option>
                                        <option value="XII" {{ old('grade', Auth::user()->grade) == 'XII' ? 'selected' : '' }}>XII</option>
                                    </select>
                                    @error('grade')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="major" class="form-label fw-bold">
                                        <i class="fas fa-book"></i> Jurusan <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select form-select-lg @error('major') is-invalid @enderror" 
                                            id="major" name="major" required>
                                        <option value="">-- Pilih Jurusan --</option>
                                        <option value="TKJ A" {{ old('major', Auth::user()->major) == 'TKJ A' ? 'selected' : '' }}>TKJ A</option>
                                        <option value="TKJ B" {{ old('major', Auth::user()->major) == 'TKJ B' ? 'selected' : '' }}>TKJ B</option>
                                        <option value="TKJ" {{ old('major', Auth::user()->major) == 'TKJ' ? 'selected' : '' }}>TKJ</option>
                                        <option value="AKL" {{ old('major', Auth::user()->major) == 'AKL' ? 'selected' : '' }}>AKL</option>
                                        <option value="ATPH" {{ old('major', Auth::user()->major) == 'ATPH' ? 'selected' : '' }}>ATPH</option>
                                        <option value="TSM" {{ old('major', Auth::user()->major) == 'TSM' ? 'selected' : '' }}>TSM</option>
                                        <option value="TKR" {{ old('major', Auth::user()->major) == 'TKR' ? 'selected' : '' }}>TKR</option>
                                    </select>
                                    @error('major')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="form-text mt-2">
                                <i class="fas fa-info-circle"></i> Pilih kelas dan jurusan Anda. Data ini akan disimpan ke profil Anda.
                            </div>
                        </div>
                    </div>

                    <!-- Button Actions -->
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('permits.index') }}" class="btn btn-secondary me-md-2">
                            <i class="fas fa-arrow-left"></i> Kembali ke Daftar
                        </a>
                        <button type="submit" class="btn btn-primary" id="submitBtn">
                            <i class="fas fa-paper-plane"></i> Ajukan Izin
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const today = new Date().toISOString().split('T')[0];
    const permitDateInput = document.getElementById('permit_date');
    const startTimeInput = document.getElementById('start_time');
    const endTimeInput = document.getElementById('end_time');
    const durationInfo = document.getElementById('durationInfo');
    const durationText = document.getElementById('durationText');
    const permitTypeSelect = document.getElementById('permit_type_id');
    const submitBtn = document.getElementById('submitBtn');

    // Set min date untuk input tanggal
    if (permitDateInput) {
        permitDateInput.min = today;
        if (!permitDateInput.value) {
            permitDateInput.value = today;
        }
    }

    // Fungsi hitung durasi
    function calculateDuration() {
        const startTime = startTimeInput.value;
        const endTime = endTimeInput.value;
        
        if (startTime && endTime) {
            const start = new Date(`2000-01-01T${startTime}`);
            const end = new Date(`2000-01-01T${endTime}`);
            
            if (end <= start) {
                durationInfo.className = 'alert alert-warning mb-4';
                durationText.textContent = 'Waktu selesai harus setelah waktu mulai!';
                durationInfo.style.display = 'block';
                submitBtn.disabled = true;
                return;
            }
            
            const diffMs = end - start;
            const diffHours = Math.floor(diffMs / (1000 * 60 * 60));
            const diffMinutes = Math.floor((diffMs % (1000 * 60 * 60)) / (1000 * 60));
            
            durationText.textContent = `Durasi izin: ${diffHours} jam ${diffMinutes} menit`;
            durationInfo.className = 'alert alert-info mb-4';
            durationInfo.style.display = 'block';
            submitBtn.disabled = false;
        } else {
            durationInfo.style.display = 'none';
            submitBtn.disabled = false;
        }
    }

    // Event listeners
    permitDateInput.addEventListener('change', calculateDuration);
    startTimeInput.addEventListener('change', calculateDuration);
    endTimeInput.addEventListener('change', calculateDuration);
    permitTypeSelect.addEventListener('change', calculateDuration);

    // Hitung durasi awal
    calculateDuration();

    // Form validation sebelum submit
    document.getElementById('permitForm').addEventListener('submit', function(e) {
        const startTime = startTimeInput.value;
        const endTime = endTimeInput.value;
        
        if (startTime && endTime) {
            const start = new Date(`2000-01-01T${startTime}`);
            const end = new Date(`2000-01-01T${endTime}`);
            
            if (end <= start) {
                e.preventDefault();
                alert('Waktu selesai harus setelah waktu mulai!');
                return false;
            }
        }
        
        // Tampilkan loading
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengajukan...';
        submitBtn.disabled = true;
    });
});
</script>
@endpush