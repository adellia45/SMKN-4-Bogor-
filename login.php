<?php
session_start();
include 'koneksi.php';

// Jika sudah login, redirect sesuai level
if (isset($_SESSION['status']) && $_SESSION['status'] == "login") {
    if ($_SESSION['level'] == 3) {
        header("location:backend/index.php");
    } elseif ($_SESSION['level'] == 2) {
        header("location:backend/data_kelas.php");
    } elseif ($_SESSION['level'] == 1) {
        header("location:backend/data_siswa.php");
    }
    exit();
}

 $error = "";

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM akun WHERE username='$username' AND password='$password'");
    $cek = mysqli_num_rows($query);

    if ($cek > 0) {
        $data = mysqli_fetch_assoc($query);
        $_SESSION['id_akun'] = $data['id_akun'];
        $_SESSION['username'] = $data['username'];
        $_SESSION['nama'] = $data['nama'];
        $_SESSION['level'] = $data['level'];
        $_SESSION['status'] = "login";
        
        // Redirect berdasarkan level
        switch ($data['level']) {
            case 3: // Admin
                header("location:backend/index.php");
                break;
            case 2: // Operator Kelas
                header("location:backend/data_kelas.php");
                break;
            case 1: // Operator Siswa
                header("location:backend/data_siswa.php");
                break;
            default:
                header("location:index.php");
        }
        exit();
    } else {
        $error = "Username atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SMKN 4 Bogor</title>
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh; 
            display: flex; 
            align-items: center; 
            justify-content: center;
        }
        .card-login { 
            border: none; 
            border-radius: 20px; 
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        .card-header-login {
            background: linear-gradient(135deg, #050d18 0%, #149ddd 100%);
            padding: 30px;
            text-align: center;
        }
        .card-header-login h3 {
            color: white;
            font-weight: 700;
            margin-bottom: 5px;
        }
        .card-header-login p {
            color: rgba(255,255,255,0.8);
            margin-bottom: 0;
        }
        .card-body-login {
            padding: 40px 30px;
        }
        .form-control {
            border-radius: 10px;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            transition: all 0.3s;
        }
        .form-control:focus {
            border-color: #149ddd;
            box-shadow: 0 0 0 0.2rem rgba(20, 157, 221, 0.25);
        }
        .btn-primary { 
            background: linear-gradient(135deg, #149ddd 0%, #117db1 100%);
            border: none; 
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            transition: transform 0.3s;
        }
        .btn-primary:hover { 
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(20, 157, 221, 0.4);
        }
        .level-info {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            margin-top: 20px;
        }
        .level-info small {
            color: #666;
        }
        .input-group-text {
            background: #f8f9fa;
            border: 2px solid #e0e0e0;
            border-right: none;
            border-radius: 10px 0 0 10px;
        }
        .input-group .form-control {
            border-left: none;
            border-radius: 0 10px 10px 0;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="card card-login">
                <div class="card-header-login">
                    <i class="bi bi-mortarboard-fill" style="font-size: 50px; color: white;"></i>
                    <h3 class="mt-3">SMKN 4 BOGOR</h3>
                    <p>Sistem Informasi Siswa</p>
                </div>
                
                <div class="card-body-login">
                    <?php if(isset($error) && $error != "") : ?>
                        <div class="alert alert-danger p-2 small text-center">
                            <i class="bi bi-exclamation-triangle"></i> <?php echo $error; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Username</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-bold">Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required id="password">
                                <button type="button" class="btn btn-outline-secondary" onclick="togglePassword()">
                                    <i class="bi bi-eye" id="eyeIcon"></i>
                                </button>
                            </div>
                        </div>
                        <button type="submit" name="login" class="btn btn-primary w-100 py-2">
                            <i class="bi bi-box-arrow-in-right"></i> Masuk
                        </button>
                    </form>
                    
                    <div class="level-info">
                        <small class="fw-bold d-block mb-2"><i class="bi bi-info-circle"></i> Hak Akses:</small>
                        <small class="d-block"><span class="badge bg-primary">Level 3</span> Admin → Data Akun</small>
                        <small class="d-block"><span class="badge bg-success">Level 2</span> Op. Kelas → Data Kelas</small>
                        <small class="d-block"><span class="badge bg-warning text-dark">Level 1</span> Op. Siswa → Data Siswa</small>
                    </div>
                    
                    <div class="text-center mt-4">
                        <a href="index.php" class="small text-decoration-none text-muted">
                            <i class="bi bi-arrow-left"></i> Kembali ke Beranda
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function togglePassword() {
    const passwordInput = document.getElementById('password');
    const eyeIcon = document.getElementById('eyeIcon');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        eyeIcon.classList.remove('bi-eye');
        eyeIcon.classList.add('bi-eye-slash');
    } else {
        passwordInput.type = 'password';
        eyeIcon.classList.remove('bi-eye-slash');
        eyeIcon.classList.add('bi-eye');
    }
}
</script>

</body>
</html>