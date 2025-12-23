<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiket Izin - {{ $permit->verification_code }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            background: white;
            padding: 20px;
            font-size: 12px;
        }
        
        .ticket-title {
            text-align: center;
            margin-bottom: 15px;
            font-size: 18px;
            font-weight: bold;
            color: #1e40af;
            padding-bottom: 10px;
            border-bottom: 3px solid #2563eb;
        }
        
        .ticket {
            max-width: 100%;
            background: white;
            border: 2px solid #2563eb;
            border-radius: 8px;
            overflow: hidden;
        }
        
        .ticket-header {
            background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
            color: white;
            padding: 20px;
            text-align: center;
            position: relative;
        }
        
        .ticket-header h1 {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .ticket-header p {
            font-size: 14px;
            opacity: 0.9;
        }
        
        .status-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: #22c55e;
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 12px;
        }
        
        .ticket-body {
            padding: 20px;
        }
        
        .section {
            margin-bottom: 20px;
            page-break-inside: avoid;
        }
        
        .section-title {
            font-size: 16px;
            font-weight: bold;
            color: #2563eb;
            margin-bottom: 10px;
            padding-bottom: 8px;
            border-bottom: 2px solid #e5e7eb;
        }
        
        .info-row {
            display: table;
            width: 100%;
            padding: 8px 0;
            border-bottom: 1px solid #f3f4f6;
        }
        
        .info-row:last-child {
            border-bottom: none;
        }
        
        .info-label {
            display: table-cell;
            font-weight: 600;
            color: #6b7280;
            width: 40%;
            vertical-align: top;
        }
        
        .info-value {
            display: table-cell;
            color: #111827;
            width: 60%;
            text-align: right;
            vertical-align: top;
        }
        
        .reason-box {
            background: #f9fafb;
            border-left: 4px solid #2563eb;
            padding: 12px;
            border-radius: 4px;
            margin-top: 8px;
            line-height: 1.6;
            font-size: 11px;
        }
        
        .ticket-footer {
            background: #f9fafb;
            padding: 15px 20px;
            text-align: center;
            border-top: 2px solid #e5e7eb;
        }
        
        .ticket-footer p {
            color: #6b7280;
            font-size: 11px;
            margin: 3px 0;
        }
        
        .verification-code {
            background: #fef3c7;
            border: 2px dashed #f59e0b;
            padding: 12px;
            border-radius: 6px;
            text-align: center;
            margin: 15px 0;
        }
        
        .verification-code code {
            font-size: 20px;
            font-weight: bold;
            color: #d97706;
            letter-spacing: 2px;
        }
        
        .verification-code-label {
            font-size: 10px;
            color: #92400e;
            margin-bottom: 5px;
        }
    </style>
</head>
<body>
    <div class="ticket-title">
        TIKET IZIN KELUAR SEKOLAH
    </div>
    <div class="ticket">
        <div class="ticket-header">
            <div class="status-badge">DISETUJUI</div>
            <h1>TIKET IZIN KELUAR</h1>
            <p>SKADUTA E-PERMIT</p>
        </div>
        
        <div class="ticket-body">
            <!-- Informasi Siswa -->
            <div class="section">
                <div class="section-title">Informasi Siswa</div>
                <div class="info-row">
                    <span class="info-label">Nama Siswa</span>
                    <span class="info-value">{{ $permit->student->name }}</span>
                </div>
                @if($permit->student->grade && $permit->student->major)
                <div class="info-row">
                    <span class="info-label">Kelas</span>
                    <span class="info-value">{{ $permit->student->grade }} {{ $permit->student->major }}</span>
                </div>
                @endif
                @if($permit->student->nisn)
                <div class="info-row">
                    <span class="info-label">NISN</span>
                    <span class="info-value">{{ $permit->student->nisn }}</span>
                </div>
                @endif
            </div>
            
            <!-- Informasi Izin -->
            <div class="section">
                <div class="section-title">Informasi Izin</div>
                <div class="info-row">
                    <span class="info-label">Jenis Izin</span>
                    <span class="info-value">{{ $permit->type->name }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Tanggal Izin</span>
                    <span class="info-value">{{ $permit->permit_date->format('d/m/Y') }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Waktu</span>
                    <span class="info-value">{{ $start->format('H:i') }} - {{ $end->format('H:i') }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Durasi</span>
                    <span class="info-value">{{ $diffHours }} jam {{ $diffMinutes }} menit</span>
                </div>
                <div class="verification-code">
                    <div class="verification-code-label">Kode Verifikasi</div>
                    <code>{{ $permit->verification_code }}</code>
                </div>
            </div>
            
            <!-- Alasan Izin -->
            <div class="section">
                <div class="section-title">Alasan Izin</div>
                <div class="reason-box">
                    {{ $permit->reason }}
                </div>
            </div>
            
            <!-- Persetujuan -->
            <div class="section">
                <div class="section-title">Persetujuan</div>
                @if($permit->approver)
                <div class="info-row">
                    <span class="info-label">Disetujui Oleh</span>
                    <span class="info-value">{{ $permit->approver->name }}</span>
                </div>
                @endif
                @if($permit->approved_at)
                <div class="info-row">
                    <span class="info-label">Waktu Persetujuan</span>
                    <span class="info-value">{{ $permit->approved_at->format('d/m/Y H:i') }}</span>
                </div>
                @endif
            </div>
        </div>
        
        <div class="ticket-footer">
            <p><strong>Tiket ini sah dan dapat digunakan untuk izin keluar sekolah</strong></p>
            <p>Tunjukkan tiket ini kepada satpam saat keluar</p>
            <p style="margin-top: 8px; font-size: 10px;">Dicetak pada: {{ now()->format('d/m/Y H:i:s') }}</p>
        </div>
    </div>
</body>
</html>

