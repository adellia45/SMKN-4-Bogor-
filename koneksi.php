<?php
// ============================================
// KONFIGURASI DATABASE
// Untuk Localhost (XAMPP)
// ============================================
 $host = "localhost";
 $user = "root";
 $pass = "";
 $db   = "biodataiportfolioadel";
 $port = 3308; // Sesuaikan dengan port XAMPP kamu (biasanya 3306 atau 3308)

// ============================================
// UNTUK 000WEBHOST - Uncomment baris di bawah ini saat hosting
// ============================================
// $host = "localhost";
// $user = "idXXXXXXX_username"; // Ganti dengan username 000webhost
// $pass = "password_anda";      // Ganti dengan password 000webhost
// $db   = "idXXXXXXX_biodatapamusa"; // Ganti dengan nama database 000webhost
// $port = 3306;

 $conn = mysqli_connect($host, $user, $pass, $db, $port);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Set charset utf8
mysqli_set_charset($conn, "utf8");
?>