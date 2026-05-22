<?php
session_start();
include '../koneksi.php';

// Cek login - hanya admin
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login" || $_SESSION['level'] != 3) {
    header("location:../login.php");
    exit();
}

// Proses tandai sudah dibaca
if (isset($_GET['baca'])) {
    $id = mysqli_real_escape_string($conn, $_GET['baca']);
    mysqli_query($conn, "UPDATE pesan_kontak SET dibaca=1 WHERE id_pesan='$id'");
    header("location:pesan_masuk.php");
    exit();
}

// Proses hapus pesan
if (isset($_GET['hapus'])) {
    $id = mysqli_real_escape_string($conn, $_GET['hapus']);
    mysqli_query($conn, "DELETE FROM pesan_kontak WHERE id_pesan='$id'");
    header("location:pesan_masuk.php");
    exit();
}

// Hitung pesan belum dibaca
 $belum_dibaca = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pesan_kontak WHERE dibaca=0"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Masuk - SMKN 4 Bogor</title>
    <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #050d18 0%, #1a2a40 100%);
            position: fixed;
            width: 250px;
            z-index: 1000;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.7);
            padding: 12px 20px;
            border-radius: 8px;
            margin: 2px 10px;
            transition: all 0.3s;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background: rgba(20, 157, 221, 0.3);
            color: white;
        }
        .sidebar .nav-link i { width: 25px; text-align: center; margin-right: 10px; }
        .main-content { margin-left: 250px; padding: 20px; }
        .top-bar {
            background: white;
            padding: 15px 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 25px;
        }
        .card-content {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }
        .pesan-item {
            border: 1px solid #eee;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
            transition: all 0.3s;
        }
        .pesan-item:hover {
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .pesan-item.belum-baca {
            border-left: 4px solid #149ddd;
            background: #f0f9ff;
        }
        .pesan-item.sudah-baca {
            border-left: 4px solid #28a745;
            opacity: 0.8;
        }
        .badge-notif {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #dc3545;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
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
            <a class="nav-link" href="index.php">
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
                <?php if($belum_dibaca > 0) : ?>
                    <span class="badge-notif"><?php echo $belum_dibaca; ?></span>
                <?php endif; ?>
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
            <h4 class="mb-0 fw-bold"><i class="bi bi-envelope"></i> Pesan Masuk</h4>
            <small class="text-muted">
                <?php if($belum_dibaca > 0) : ?>
                    <span class="text-danger fw-bold"><?php echo $belum_dibaca; ?> pesan belum dibaca</span>
                <?php else : ?>
                    Semua pesan sudah dibaca
                <?php endif; ?>
            </small>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-danger">Admin</span>
            <i class="bi bi-person-circle fs-4"></i>
        </div>
    </div>

    <!-- Daftar Pesan -->
    <div class="card-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="mb-0"><i class="bi bi-inbox"></i> Daftar Pesan</h5>
            <a href="?baca=all" class="btn btn-sm btn-outline-success" onclick="return confirm('Tandai semua pesan sudah dibaca?')">
                <i class="bi bi-check-all"></i> Tandai Semua Dibaca
            </a>
        </div>

        <?php
        $sql = mysqli_query($conn, "SELECT * FROM pesan_kontak ORDER BY tanggal DESC");
        if (mysqli_num_rows($sql) == 0) {
        ?>
            <div class="text-center py-5 text-muted">
                <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                <h5>Belum ada pesan masuk</h5>
                <p>Pesan dari form kontak website akan muncul di sini</p>
            </div>
        <?php
        } else {
            while ($p = mysqli_fetch_array($sql)) {
                $class = $p['dibaca'] == 0 ? 'belum-baca' : 'sudah-baca';
                $badge = $p['dibaca'] == 0 ? '<span class="badge bg-primary">Baru</span>' : '<span class="badge bg-success">Dibaca</span>';
        ?>
            <div class="pesan-item <?php echo $class; ?>">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <h6 class="mb-0 fw-bold"><?php echo $p['nama']; ?></h6>
                        <small class="text-muted">
                            <i class="bi bi-envelope"></i> <?php echo $p['email']; ?> | 
                            <i class="bi bi-clock"></i> <?php echo date('d-m-Y H:i', strtotime($p['tanggal'])); ?>
                        </small>
                    </div>
                    <div class="d-flex gap-2 align-items-center">
                        <?php echo $badge; ?>
                        <?php if($p['dibaca'] == 0) : ?>
                            <a href="?baca=<?php echo $p['id_pesan']; ?>" class="btn btn-sm btn-outline-primary" title="Tandai dibaca">
                                <i class="bi bi-check"></i>
                            </a>
                        <?php endif; ?>
                        <a href="?hapus=<?php echo $p['id_pesan']; ?>" class="btn btn-sm btn-outline-danger" 
                           onclick="return confirm('Hapus pesan ini?')" title="Hapus">
                            <i class="bi bi-trash"></i>
                        </a>
                    </div>
                </div>
                <div class="mb-2">
                    <strong>Subjek:</strong> <?php echo $p['subjek']; ?>
                </div>
                <div class="bg-light p-3 rounded">
                    <?php echo nl2br($p['pesan']); ?>
                </div>
            </div>
        <?php
            }
        }
        ?>
    </div>
</div>

<script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>