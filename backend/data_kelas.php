<?php
session_start();
include '../koneksi.php';

// Cek login
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("location:../login.php");
    exit();
}

// Cek hak akses - Level 2 dan 3 bisa akses
if ($_SESSION['level'] != 2 && $_SESSION['level'] != 3) {
    echo "<script>alert('Anda tidak memiliki akses ke halaman ini!'); window.location='index.php';</script>";
    exit();
}

// Proses Tambah Data
if (isset($_POST['tambah_kelas'])) {
    $nama_kelas = mysqli_real_escape_string($conn, $_POST['nama_kelas']);
    $jurusan = mysqli_real_escape_string($conn, $_POST['jurusan']);
    $wali_kelas = mysqli_real_escape_string($conn, $_POST['wali_kelas']);

    mysqli_query($conn, "INSERT INTO kelas (nama_kelas, jurusan, wali_kelas) 
                        VALUES ('$nama_kelas', '$jurusan', '$wali_kelas')");
    $success = "Data kelas berhasil ditambahkan!";
}

// Proses Edit Data
if (isset($_POST['edit_kelas'])) {
    $id_kelas = $_POST['id_kelas'];
    $nama_kelas = mysqli_real_escape_string($conn, $_POST['nama_kelas']);
    $jurusan = mysqli_real_escape_string($conn, $_POST['jurusan']);
    $wali_kelas = mysqli_real_escape_string($conn, $_POST['wali_kelas']);

    mysqli_query($conn, "UPDATE kelas SET nama_kelas='$nama_kelas', jurusan='$jurusan', 
                        wali_kelas='$wali_kelas' WHERE id_kelas='$id_kelas'");
    $success = "Data kelas berhasil diperbarui!";
}

// Ambil data untuk edit
 $data_edit = null;
if (isset($_GET['edit'])) {
    $id_edit = mysqli_real_escape_string($conn, $_GET['edit']);
    $query_edit = mysqli_query($conn, "SELECT * FROM kelas WHERE id_kelas='$id_edit'");
    $data_edit = mysqli_fetch_assoc($query_edit);
}

 $level = $_SESSION['level'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kelas - SMKN 4 Bogor</title>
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
        .sidebar .nav-link.disabled { color: rgba(255,255,255,0.3) !important; pointer-events: none; }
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
        .table { margin-bottom: 0; }
        .table th {
            background: #f8f9fa;
            border-bottom: 2px solid #dee2e6;
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .btn-action { padding: 5px 10px; font-size: 0.8rem; border-radius: 5px; }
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
            <a class="nav-link <?php echo $level == 3 ? '' : 'disabled'; ?>" href="index.php">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo $level == 3 || $level == 1 ? '' : 'disabled'; ?>" href="data_siswa.php">
                <i class="bi bi-people"></i> Data Siswa
            </a>
        </li>
        
        <li class="nav-item">
            <a class="nav-link active" href="data_kelas.php">
                <i class="bi bi-building"></i> Data Kelas
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo $level == 3 ? '' : 'disabled'; ?>" href="data_akun.php">
                <i class="bi bi-person-gear"></i> Data Akun
            </a>
        </li>
        
        <li class="nav-item">
    <a class="nav-link <?php echo $level == 3 ? 'active' : 'disabled'; ?>" href="pesan_masuk.php">
        <i class="bi bi-envelope"></i> Pesan Masuk
        <?php 
        $belum = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pesan_kontak WHERE dibaca=0"));
        if($belum > 0): 
        ?>
            <span class="badge bg-danger ms-1"><?php echo $belum; ?></span>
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
            <h4 class="mb-0 fw-bold"><i class="bi bi-building"></i> Data Kelas</h4>
            <small class="text-muted">Kelola data kelas SMKN 4 Bogor</small>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-<?php echo $level == 3 ? 'danger' : 'success'; ?>">
                <?php echo $level == 3 ? 'Admin' : 'Op. Kelas'; ?>
            </span>
            <i class="bi bi-person-circle fs-4"></i>
        </div>
    </div>

    <!-- Alert Messages -->
    <?php if(isset($success)) : ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle"></i> <?php echo $success; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Form Tambah/Edit -->
    <div class="card-content mb-4">
        <h5 class="fw-bold mb-3">
            <i class="bi bi-<?php echo $data_edit ? 'pencil' : 'plus-circle'; ?>"></i> 
            <?php echo $data_edit ? 'Edit Data Kelas' : 'Tambah Data Kelas'; ?>
        </h5>
        <form method="POST" action="">
            <?php if($data_edit) : ?>
                <input type="hidden" name="id_kelas" value="<?php echo $data_edit['id_kelas']; ?>">
            <?php endif; ?>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">Nama Kelas <span class="text-danger">*</span></label>
                    <input type="text" name="nama_kelas" class="form-control" 
                           value="<?php echo $data_edit['nama_kelas'] ?? ''; ?>" 
                           placeholder="Contoh: X PPLG 1" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">Jurusan <span class="text-danger">*</span></label>
                    <input type="text" name="jurusan" class="form-control" 
                           value="<?php echo $data_edit['jurusan'] ?? ''; ?>" 
                           placeholder="Contoh: PPLG" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">Wali Kelas <span class="text-danger">*</span></label>
                    <input type="text" name="wali_kelas" class="form-control" 
                           value="<?php echo $data_edit['wali_kelas'] ?? ''; ?>" 
                           placeholder="Nama wali kelas" required>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" name="<?php echo $data_edit ? 'edit_kelas' : 'tambah_kelas'; ?>" class="btn btn-primary">
                    <i class="bi bi-save"></i> <?php echo $data_edit ? 'Perbarui' : 'Simpan'; ?>
                </button>
                <?php if($data_edit) : ?>
                    <a href="data_kelas.php" class="btn btn-secondary">Batal</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Tabel Data -->
    <div class="card-content">
        <h5 class="fw-bold mb-3"><i class="bi bi-table"></i> Daftar Kelas</h5>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kelas</th>
                        <th>Jurusan</th>
                        <th>Wali Kelas</th>
                        <th>Jumlah Siswa</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $sql = mysqli_query($conn, "SELECT k.*, 
                                                (SELECT COUNT(*) FROM siswa WHERE id_kelas = k.id_kelas) AS jml_siswa 
                                                FROM kelas k ORDER BY k.nama_kelas ASC");
                    while ($d = mysqli_fetch_array($sql)) {
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><strong><?php echo $d['nama_kelas']; ?></strong></td>
                        <td><?php echo $d['jurusan']; ?></td>
                        <td><?php echo $d['wali_kelas']; ?></td>
                        <td>
                            <span class="badge bg-primary"><?php echo $d['jml_siswa']; ?> siswa</span>
                        </td>
                        <td>
                            <a href="?edit=<?php echo $d['id_kelas']; ?>" class="btn btn-warning btn-action" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="hapus_kelas.php?id=<?php echo $d['id_kelas']; ?>" 
                               class="btn btn-danger btn-action" 
                               onclick="return confirm('Yakin ingin menghapus data ini?')" 
                               title="Hapus">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>