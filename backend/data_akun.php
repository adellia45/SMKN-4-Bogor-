<?php
session_start();
include '../koneksi.php';

// Cek login
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("location:../login.php");
    exit();
}

// Hanya admin (level 3) yang bisa akses
if ($_SESSION['level'] != 3) {
    echo "<script>alert('Anda tidak memiliki akses ke halaman ini!'); window.location='index.php';</script>";
    exit();
}

// Proses Tambah Data
if (isset($_POST['tambah_akun'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    $level = $_POST['level'];

    $cek_username = mysqli_query($conn, "SELECT * FROM akun WHERE username='$username'");
    if (mysqli_num_rows($cek_username) > 0) {
        $error = "Username sudah digunakan!";
    } else {
        mysqli_query($conn, "INSERT INTO akun (nama, username, password, level) 
                            VALUES ('$nama', '$username', '$password', '$level')");
        $success = "Data akun berhasil ditambahkan!";
    }
}

// Proses Edit Data
if (isset($_POST['edit_akun'])) {
    $id_akun = $_POST['id_akun'];
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    $level = $_POST['level'];

    mysqli_query($conn, "UPDATE akun SET nama='$nama', username='$username', 
                        password='$password', level='$level' WHERE id_akun='$id_akun'");
    $success = "Data akun berhasil diperbarui!";
}

// Ambil data untuk edit
 $data_edit = null;
if (isset($_GET['edit'])) {
    $id_edit = mysqli_real_escape_string($conn, $_GET['edit']);
    $query_edit = mysqli_query($conn, "SELECT * FROM akun WHERE id_akun='$id_edit'");
    $data_edit = mysqli_fetch_assoc($query_edit);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Akun - SMKN 4 Bogor</title>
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
            <a class="nav-link active" href="data_akun.php">
                <i class="bi bi-person-gear"></i> Data Akun
            </a>
        </li>
        <li class="nav-item">
    <a class="nav-link" href="pesan_masuk.php">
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
            <h4 class="mb-0 fw-bold"><i class="bi bi-person-gear"></i> Data Akun</h4>
            <small class="text-muted">Kelola akun pengguna sistem</small>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-danger">Admin</span>
            <i class="bi bi-person-circle fs-4"></i>
        </div>
    </div>

    <!-- Alert Messages -->
    <?php if(isset($error)) : ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle"></i> <?php echo $error; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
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
            <?php echo $data_edit ? 'Edit Data Akun' : 'Tambah Data Akun'; ?>
        </h5>
        <form method="POST" action="">
            <?php if($data_edit) : ?>
                <input type="hidden" name="id_akun" value="<?php echo $data_edit['id_akun']; ?>">
            <?php endif; ?>
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-bold">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="nama" class="form-control" 
                           value="<?php echo $data_edit['nama'] ?? ''; ?>" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-bold">Username <span class="text-danger">*</span></label>
                    <input type="text" name="username" class="form-control" 
                           value="<?php echo $data_edit['username'] ?? ''; ?>" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-bold">Password <span class="text-danger">*</span></label>
                    <input type="text" name="password" class="form-control" 
                           value="<?php echo $data_edit['password'] ?? ''; ?>" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-bold">Level <span class="text-danger">*</span></label>
                    <select name="level" class="form-select" required>
                        <option value="1" <?php echo isset($data_edit) && $data_edit['level'] == 1 ? 'selected' : ''; ?>>Level 1 - Operator Siswa</option>
                        <option value="2" <?php echo isset($data_edit) && $data_edit['level'] == 2 ? 'selected' : ''; ?>>Level 2 - Operator Kelas</option>
                        <option value="3" <?php echo isset($data_edit) && $data_edit['level'] == 3 ? 'selected' : ''; ?>>Level 3 - Admin</option>
                    </select>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" name="<?php echo $data_edit ? 'edit_akun' : 'tambah_akun'; ?>" class="btn btn-primary">
                    <i class="bi bi-save"></i> <?php echo $data_edit ? 'Perbarui' : 'Simpan'; ?>
                </button>
                <?php if($data_edit) : ?>
                    <a href="data_akun.php" class="btn btn-secondary">Batal</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Tabel Data -->
    <div class="card-content">
        <h5 class="fw-bold mb-3"><i class="bi bi-table"></i> Daftar Akun</h5>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Level</th>
                        <th>Akses</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $sql = mysqli_query($conn, "SELECT * FROM akun ORDER BY level DESC, nama ASC");
                    while ($d = mysqli_fetch_array($sql)) {
                        $level_badge = '';
                        $level_akses = '';
                        if ($d['level'] == 1) {
                            $level_badge = 'bg-warning text-dark';
                            $level_akses = 'Data Siswa';
                        } elseif ($d['level'] == 2) {
                            $level_badge = 'bg-success';
                            $level_akses = 'Data Kelas';
                        } else {
                            $level_badge = 'bg-danger';
                            $level_akses = 'Semua Data';
                        }
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><strong><?php echo $d['nama']; ?></strong></td>
                        <td><code><?php echo $d['username']; ?></code></td>
                        <td><span class="badge <?php echo $level_badge; ?>">Level <?php echo $d['level']; ?></span></td>
                        <td><?php echo $level_akses; ?></td>
                        <td>
                            <a href="?edit=<?php echo $d['id_akun']; ?>" class="btn btn-warning btn-action" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <?php if($d['id_akun'] != $_SESSION['id_akun']) : ?>
                            <a href="hapus_akun.php?id=<?php echo $d['id_akun']; ?>" 
                               class="btn btn-danger btn-action" 
                               onclick="return confirm('Yakin ingin menghapus akun ini?')" 
                               title="Hapus">
                                <i class="bi bi-trash"></i>
                            </a>
                            <?php endif; ?>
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