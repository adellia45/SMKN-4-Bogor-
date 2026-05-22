<?php
session_start();
include '../koneksi.php';

// Cek login
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("location:../login.php");
    exit();
}

// Hanya admin yang bisa akses dashboard
if ($_SESSION['level'] != 3) {
    // Redirect sesuai level
    if ($_SESSION['level'] == 2) {
        header("location:data_kelas.php");
    } elseif ($_SESSION['level'] == 1) {
        header("location:data_siswa.php");
    }
    exit();
}

// Ambil jumlah data
 $jml_siswa = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM siswa"));
 $jml_kelas = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM kelas"));
 $jml_akun  = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM akun"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - SMKN 4 Bogor</title>
    <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #050d18 0%, #1a2a40 100%);
            position: fixed;
            width: 250px;
            z-index: 1000;
            transition: all 0.3s;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.7);
            padding: 12px 20px;
            border-radius: 8px;
            margin: 2px 10px;
            transition: all 0.3s;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(20, 157, 221, 0.3);
            color: white;
        }
        .sidebar .nav-link i {
            width: 25px;
            text-align: center;
            margin-right: 10px;
        }
        .main-content {
            margin-left: 250px;
            padding: 20px;
        }
        .top-bar {
            background: white;
            padding: 15px 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 25px;
        }
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            transition: transform 0.3s;
            border-left: 5px solid;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .stat-card.siswa { border-left-color: #149ddd; }
        .stat-card.kelas { border-left-color: #28a745; }
        .stat-card.akun { border-left-color: #ffc107; }
        .stat-card .icon {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
        }
        .stat-card.siswa .icon { background: rgba(20, 157, 221, 0.1); color: #149ddd; }
        .stat-card.kelas .icon { background: rgba(40, 167, 69, 0.1); color: #28a745; }
        .stat-card.akun .icon { background: rgba(255, 193, 7, 0.1); color: #ffc107; }
        .stat-card h3 { font-size: 32px; font-weight: 700; margin: 0; }
        .stat-card p { color: #666; margin: 5px 0 0 0; }
        .card-content {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }
        .quick-link {
            display: flex;
            align-items: center;
            padding: 15px;
            border-radius: 10px;
            text-decoration: none;
            color: #333;
            transition: all 0.3s;
            border: 1px solid #eee;
        }
        .quick-link:hover {
            background: #f8f9fa;
            transform: translateX(5px);
            color: #149ddd;
        }
        .quick-link .icon-box {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 20px;
        }
        @media (max-width: 992px) {
            .sidebar { display: none; }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<nav class="sidebar">
    <div class="text-center py-4">
        <i class="bi bi-mortarboard-fill text-white" style="font-size: 40px;"></i>
        <h5 class="text-white mt-2 mb-0">SMKN 4 BOGOR</h5>
        <small class="text-white-50">Panel Admin</small>
    </div>
    <hr class="border-secondary mx-3">
    <ul class="nav flex-column mt-2">
        <li class="nav-item">
            <a class="nav-link active" href="index.php">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="data_siswa.php">
                <i class="bi bi-people"></i> Data Siswa
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="data_kelas.php">
                <i class="bi bi-building"></i> Data Kelas
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="data_akun.php">
                <i class="bi bi-person-gear"></i> Data Akun
            </a>
        </li>
         <li class="nav-item position-relative">
            <a class="nav-link active" href="pesan_masuk.php">
                <i class="bi bi-envelope"></i> Pesan Masuk
            </a>
        </li>
        <hr class="border-secondary mx-3 my-2">
        <li class="nav-item">
            <a class="nav-link" href="../index.php">
                <i class="bi bi-globe"></i> Lihat Website
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-danger" href="../logout.php">
                <i class="bi bi-box-arrow-left"></i> Logout
            </a>
        </li>
    </ul>
</nav>

<!-- Main Content -->
<div class="main-content">
    <!-- Top Bar -->
    <div class="top-bar d-flex justify-content-between align-items-center">
        <div>
            <h4 class="mb-0 fw-bold">Dashboard</h4>
            <small class="text-muted">Selamat datang, <?php echo $_SESSION['nama']; ?>!</small>
        </div>
        <div class="d-flex align-items-center">
            <span class="badge bg-danger me-2">Admin</span>
            <i class="bi bi-person-circle fs-4"></i>
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="stat-card siswa">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3><?php echo $jml_siswa; ?></h3>
                        <p>Total Siswa</p>
                    </div>
                    <div class="icon">
                        <i class="bi bi-people-fill"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="stat-card kelas">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3><?php echo $jml_kelas; ?></h3>
                        <p>Total Kelas</p>
                    </div>
                    <div class="icon">
                        <i class="bi bi-building"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="stat-card akun">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3><?php echo $jml_akun; ?></h3>
                        <p>Total Akun</p>
                    </div>
                    <div class="icon">
                        <i class="bi bi-person-gear"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Quick Links -->
        <div class="col-md-6 mb-4">
            <div class="card-content">
                <h5 class="fw-bold mb-4"><i class="bi bi-lightning"></i> Akses Cepat</h5>
                <div class="d-flex flex-column gap-3">
                    <a href="data_siswa.php" class="quick-link">
                        <div class="icon-box" style="background: rgba(20,157,221,0.1); color: #149ddd;">
                            <i class="bi bi-people"></i>
                        </div>
                        <div>
                            <h6 class="mb-0">Data Siswa</h6>
                            <small class="text-muted">Kelola data seluruh siswa</small>
                        </div>
                    </a>
                    <a href="data_kelas.php" class="quick-link">
                        <div class="icon-box" style="background: rgba(40,167,69,0.1); color: #28a745;">
                            <i class="bi bi-building"></i>
                        </div>
                        <div>
                            <h6 class="mb-0">Data Kelas</h6>
                            <small class="text-muted">Kelola data kelas dan jurusan</small>
                        </div>
                    </a>
                    <a href="data_akun.php" class="quick-link">
                        <div class="icon-box" style="background: rgba(255,193,7,0.1); color: #ffc107;">
                            <i class="bi bi-person-gear"></i>
                        </div>
                        <div>
                            <h6 class="mb-0">Data Akun</h6>
                            <small class="text-muted">Kelola akun pengguna</small>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <!-- Info Level Akses -->
        <div class="col-md-6 mb-4">
            <div class="card-content">
                <h5 class="fw-bold mb-4"><i class="bi bi-shield-check"></i> Hak Akses Pengguna</h5>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Level</th>
                                <th>Role</th>
                                <th>Akses</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><span class="badge bg-primary">3</span></td>
                                <td>Admin</td>
                                <td>Semua Data</td>
                            </tr>
                            <tr>
                                <td><span class="badge bg-success">2</span></td>
                                <td>Operator Kelas</td>
                                <td>Data Kelas</td>
                            </tr>
                            <tr>
                                <td><span class="badge bg-warning text-dark">1</span></td>
                                <td>Operator Siswa</td>
                                <td>Data Siswa</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>