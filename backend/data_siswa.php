<?php
session_start();
include '../koneksi.php';

// Cek login
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("location:../login.php");
    exit();
}

// Cek hak akses - Level 1 dan 3 bisa akses
if ($_SESSION['level'] != 1 && $_SESSION['level'] != 3) {
    echo "<script>alert('Anda tidak memiliki akses ke halaman ini!'); window.location='index.php';</script>";
    exit();
}

// Proses Tambah Data
if (isset($_POST['tambah_siswa'])) {
    $nis = mysqli_real_escape_string($conn, $_POST['nis']);
    $namasiswa = mysqli_real_escape_string($conn, $_POST['namasiswa']);
    $jk = $_POST['jk'];
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $tanggallahir = $_POST['tanggallahir'];
    $id_kelas = $_POST['id_kelas'];

    $cek_nis = mysqli_query($conn, "SELECT * FROM siswa WHERE nis='$nis'");
    if (mysqli_num_rows($cek_nis) > 0) {
        $error = "NIS sudah terdaftar!";
    } else {
        mysqli_query($conn, "INSERT INTO siswa (nis, namasiswa, jk, alamat, tanggallahir, id_kelas) 
                            VALUES ('$nis', '$namasiswa', '$jk', '$alamat', '$tanggallahir', '$id_kelas')");
        $success = "Data siswa berhasil ditambahkan!";
    }
}

// Proses Edit Data
if (isset($_POST['edit_siswa'])) {
    $nis_lama = $_POST['nis_lama'];
    $nis = mysqli_real_escape_string($conn, $_POST['nis']);
    $namasiswa = mysqli_real_escape_string($conn, $_POST['namasiswa']);
    $jk = $_POST['jk'];
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $tanggallahir = $_POST['tanggallahir'];
    $id_kelas = $_POST['id_kelas'];

    mysqli_query($conn, "UPDATE siswa SET nis='$nis', namasiswa='$namasiswa', jk='$jk', 
                        alamat='$alamat', tanggallahir='$tanggallahir', id_kelas='$id_kelas' 
                        WHERE nis='$nis_lama'");
    $success = "Data siswa berhasil diperbarui!";
}

// Ambil data untuk edit
 $data_edit = null;
if (isset($_GET['edit'])) {
    $nis_edit = mysqli_real_escape_string($conn, $_GET['edit']);
    $query_edit = mysqli_query($conn, "SELECT * FROM siswa WHERE nis='$nis_edit'");
    $data_edit = mysqli_fetch_assoc($query_edit);
}

// Ambil data kelas untuk dropdown
 $data_kelas = mysqli_query($conn, "SELECT * FROM kelas ORDER BY nama_kelas ASC");

// Level untuk sidebar active
 $level = $_SESSION['level'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa - SMKN 4 Bogor</title>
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
        .sidebar .nav-link i { width: 25px; text-align: center; margin-right: 10px; }
        .sidebar .nav-link.disabled {
            color: rgba(255,255,255,0.3) !important;
            pointer-events: none;
        }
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
        .btn-action {
            padding: 5px 10px;
            font-size: 0.8rem;
            border-radius: 5px;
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
            <a class="nav-link <?php echo $level == 3 ? '' : 'disabled'; ?>" href="index.php">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link active" href="data_siswa.php">
                <i class="bi bi-people"></i> Data Siswa
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo $level == 3 || $level == 2 ? '' : 'disabled'; ?>" href="data_kelas.php">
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
            <h4 class="mb-0 fw-bold"><i class="bi bi-people"></i> Data Siswa</h4>
            <small class="text-muted">Kelola data siswa SMKN 4 Bogor</small>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-<?php echo $level == 3 ? 'danger' : 'warning text-dark'; ?>">
                <?php echo $level == 3 ? 'Admin' : 'Op. Siswa'; ?>
            </span>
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

    <!-- Card Content -->
    <div class="card-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="mb-0">Daftar Siswa</h5>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="bi bi-plus-lg"></i> Tambah Siswa
            </button>
        </div>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIS</th>
                        <th>Nama Siswa</th>
                        <th>L/P</th>
                        <th>Kelas</th>
                        <th>Tanggal Lahir</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $sql = mysqli_query($conn, "SELECT s.*, k.nama_kelas 
                                                FROM siswa s 
                                                LEFT JOIN kelas k ON s.id_kelas = k.id_kelas 
                                                ORDER BY s.nis ASC");
                    while ($d = mysqli_fetch_array($sql)) {
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo $d['nis']; ?></td>
                        <td><?php echo $d['namasiswa']; ?></td>
                        <td>
                            <span class="badge bg-<?php echo $d['jk'] == 'L' ? 'info' : 'danger'; ?>">
                                <?php echo $d['jk'] == 'L' ? 'Laki-laki' : 'Perempuan'; ?>
                            </span>
                        </td>
                        <td><?php echo $d['nama_kelas'] ?? '-'; ?></td>
                        <td><?php echo date('d-m-Y', strtotime($d['tanggallahir'])); ?></td>
                        <td>
                            <a href="?edit=<?php echo $d['nis']; ?>" class="btn btn-warning btn-action" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="hapus_siswa.php?nis=<?php echo $d['nis']; ?>" 
                               class="btn btn-danger btn-action" 
                               onclick="return confirm('Yakin ingin menghapus data ini?')" 
                               title="Hapus">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php } ?>
                    <?php if(mysqli_num_rows($sql) == 0) : ?>
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            Belum ada data siswa
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Siswa -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background: #149ddd; color: white;">
                <h5 class="modal-title"><i class="bi bi-plus-circle"></i> Tambah Data Siswa</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">NIS <span class="text-danger">*</span></label>
                            <input type="text" name="nis" class="form-control" placeholder="Masukkan NIS" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Nama Siswa <span class="text-danger">*</span></label>
                            <input type="text" name="namasiswa" class="form-control" placeholder="Masukkan nama lengkap" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Jenis Kelamin <span class="text-danger">*</span></label>
                            <select name="jk" class="form-select" required>
                                <option value="">-- Pilih --</option>
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Tanggal Lahir <span class="text-danger">*</span></label>
                            <input type="date" name="tanggallahir" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Kelas <span class="text-danger">*</span></label>
                            <select name="id_kelas" class="form-select" required>
                                <option value="">-- Pilih Kelas --</option>
                                <?php while($k = mysqli_fetch_array($data_kelas)) : ?>
                                <option value="<?php echo $k['id_kelas']; ?>"><?php echo $k['nama_kelas']; ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Alamat <span class="text-danger">*</span></label>
                            <input type="text" name="alamat" class="form-control" placeholder="Masukkan alamat" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="tambah_siswa" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Siswa -->
<?php if($data_edit) : ?>
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background: #ffc107; color: #333;">
                <h5 class="modal-title"><i class="bi bi-pencil"></i> Edit Data Siswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="">
                <input type="hidden" name="nis_lama" value="<?php echo $data_edit['nis']; ?>">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">NIS <span class="text-danger">*</span></label>
                            <input type="text" name="nis" class="form-control" value="<?php echo $data_edit['nis']; ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Nama Siswa <span class="text-danger">*</span></label>
                            <input type="text" name="namasiswa" class="form-control" value="<?php echo $data_edit['namasiswa']; ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Jenis Kelamin <span class="text-danger">*</span></label>
                            <select name="jk" class="form-select" required>
                                <option value="L" <?php echo $data_edit['jk'] == 'L' ? 'selected' : ''; ?>>Laki-laki</option>
                                <option value="P" <?php echo $data_edit['jk'] == 'P' ? 'selected' : ''; ?>>Perempuan</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Tanggal Lahir <span class="text-danger">*</span></label>
                            <input type="date" name="tanggallahir" class="form-control" value="<?php echo $data_edit['tanggallahir']; ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Kelas <span class="text-danger">*</span></label>
                            <select name="id_kelas" class="form-select" required>
                                <option value="">-- Pilih Kelas --</option>
                                <?php 
                                mysqli_data_seek($data_kelas, 0);
                                while($k = mysqli_fetch_array($data_kelas)) : 
                                ?>
                                <option value="<?php echo $k['id_kelas']; ?>" <?php echo $data_edit['id_kelas'] == $k['id_kelas'] ? 'selected' : ''; ?>>
                                    <?php echo $k['nama_kelas']; ?>
                                </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Alamat <span class="text-danger">*</span></label>
                            <input type="text" name="alamat" class="form-control" value="<?php echo $data_edit['alamat']; ?>" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <a href="data_siswa.php" class="btn btn-secondary">Batal</a>
                    <button type="submit" name="edit_siswa" class="btn btn-warning">
                        <i class="bi bi-save"></i> Perbarui Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var modalEdit = new bootstrap.Modal(document.getElementById('modalEdit'));
        modalEdit.show();
    });
</script>
<?php endif; ?>

<script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>