<?php

 $host = "localhost";
 $user = "root";
 $pass = "";
 $db   = "biodataiportfolioadel";
 $port = 3308; 

 $conn = mysqli_connect($host, $user, $pass, $db, $port);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Set charset utf8
mysqli_set_charset($conn, "utf8");
?>