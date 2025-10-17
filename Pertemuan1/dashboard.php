<?php
include 'koneksi.php';

// Ambil total data mahasiswa dan jurusan (jika tabel jurusan sudah ada)
$total_mahasiswa = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM mahasiswa"))['total'];

$check_jurusan = mysqli_query($conn, "SHOW TABLES LIKE 'jurusan'");
if (mysqli_num_rows($check_jurusan) > 0) {
    $total_jurusan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM jurusan"))['total'];
} else {
    $total_jurusan = 0;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Sistem Akademik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .card {
            border-radius: 15px;
            transition: all 0.3s ease;
        }
        .card:hover {
            transform: scale(1.03);
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        }
        .nav-link.active {
            background-color: #0d6efd;
            color: white !important;
            border-radius: 8px;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand fw-bold" href="dashboard.php">🎓 Sistem Akademik</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div id="navbarNav" class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a href="dashboard.php" class="nav-link active">Dashboard</a></li>
                    <li class="nav-item"><a href="index.php" class="nav-link">Mahasiswa</a></li>
                    <li class="nav-item"><a href="jurusan.php" class="nav-link">Jurusan</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Konten Utama -->
    <div class="container mt-5">
        <h2 class="fw-bold mb-3">Selamat Datang di Dashboard 👋</h2>
        <p class="text-muted">Pantau data mahasiswa dan jurusan Anda dari satu tempat.</p>

        <div class="row mt-4">
            <!-- Mahasiswa -->
            <div class="col-md-6 mb-4">
                <div class="card p-4 shadow-sm border-0">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary text-white rounded-circle p-3 me-3 fs-3">👨‍🎓</div>
                        <div>
                            <h5>Total Mahasiswa</h5>
                            <h3 class="fw-bold text-primary"><?= $total_mahasiswa ?></h3>
                        </div>
                    </div>
                    <a href="index.php" class="btn btn-primary mt-3">Lihat Data Mahasiswa</a>
                </div>
            </div>

            <!-- Jurusan -->
            <div class="col-md-6 mb-4">
                <div class="card p-4 shadow-sm border-0">
                    <div class="d-flex align-items-center">
                        <div class="bg-success text-white rounded-circle p-3 me-3 fs-3">🏫</div>
                        <div>
                            <h5>Total Jurusan</h5>
                            <h3 class="fw-bold text-success"><?= $total_jurusan ?></h3>
                        </div>
                    </div>
                    <a href="jurusan.php" class="btn btn-success mt-3">Lihat Data Jurusan</a>
                </div>
            </div>
        </div>

        <!-- Footer -->
     

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
