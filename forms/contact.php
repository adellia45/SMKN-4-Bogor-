<?php
error_reporting(0);
ini_set('display_errors', 0);

// Coba koneksi dengan berbagai port
 $host = "localhost";
 $user = "root";
 $pass = "";
 $db   = "biodataiportfolioadel";
 $conn = false;

// Coba port 3308
 $conn = @mysqli_connect($host, $user, $pass, $db, 3308);

// Kalau gagal, coba port 3306
if (!$conn) {
    $conn = @mysqli_connect($host, $user, $pass, $db, 3306);
}

// Kalau masih gagal, coba tanpa port
if (!$conn) {
    $conn = @mysqli_connect($host, $user, $pass, $db);
}

// Kalau GAGAL TOTAL → kirim pesan error yang jelas
if (!$conn) {
    header("HTTP/1.1 200 OK");
    echo "Gagal koneksi database. Cek: host, port, nama database.";
    exit();
}

// Ambil data POST
 $name    = isset($_POST['name'])    ? mysqli_real_escape_string($conn, trim($_POST['name']))    : '';
 $email   = isset($_POST['email'])   ? mysqli_real_escape_string($conn, trim($_POST['email']))   : '';
 $subject = isset($_POST['subject']) ? mysqli_real_escape_string($conn, trim($_POST['subject'])) : '';
 $message = isset($_POST['message']) ? mysqli_real_escape_string($conn, trim($_POST['message'])) : '';

// Validasi sederhana
if ($name == '' || $email == '' || $subject == '' || $message == '') {
    header("HTTP/1.1 200 OK");
    echo "Semua field wajib diisi.";
    exit();
}

// Auto buat tabel jika belum ada
@mysqli_query($conn, "CREATE TABLE IF NOT EXISTS pesan_kontak (
    id_pesan INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subjek VARCHAR(200) NOT NULL,
    pesan TEXT NOT NULL,
    tanggal DATETIME DEFAULT CURRENT_TIMESTAMP,
    dibaca TINYINT(1) DEFAULT 0
)");

// Simpan
 $simpan = @mysqli_query($conn, "INSERT INTO pesan_kontak (nama, email, subjek, pesan) 
                                VALUES ('$name', '$email', '$subject', '$message')");

header("HTTP/1.1 200 OK");

if ($simpan) {
    echo "berhasil";
} else {
    echo "Gagal simpan: " . mysqli_error($conn);
}

@mysqli_close($conn);
exit();
?>