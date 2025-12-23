<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SKADUTA E-Permit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 100px 0;
            text-align: center;
        }
        .feature-icon {
            font-size: 3rem;
            color: #667eea;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <!-- Hero Section -->
    <div class="hero-section">
        <div class="container">
            <h1 class="display-4">
                <i class="fas fa-id-card"></i> SKADUTA E-Permit
            </h1>
            <p class="lead">Sistem Manajemen Izin Siswa Berbasis Web</p>
            <div class="mt-4">
                <a href="{{ route('login') }}" class="btn btn-light btn-lg me-2">
                    <i class="fas fa-sign-in-alt"></i> Login
                </a>
                <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg">
                    <i class="fas fa-user-plus"></i> Daftar
                </a>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div class="container my-5">
        <div class="row text-center">
            <div class="col-md-4">
                <div class="feature-icon">
                    <i class="fas fa-paper-plane"></i>
                </div>
                <h3>Ajukan Izin Online</h3>
                <p>Ajukan permohonan izin dengan mudah melalui website</p>
            </div>
            <div class="col-md-4">
                <div class="feature-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h3>Approval Cepat</h3>
                <p>Guru dapat menyetujui atau menolak izin dengan cepat</p>
            </div>
            <div class="col-md-4">
                <div class="feature-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h3>Monitoring Real-time</h3>
                <p>Pantau status pengajuan izin secara real-time</p>
            </div>
        </div>
    </div>

    <footer class="bg-dark text-white text-center py-4">
        <p>&copy; 2024 SKADUTA E-Permit. All rights reserved.</p>
    </footer>
</body>
</html>