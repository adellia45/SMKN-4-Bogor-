<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("location:../login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    // Cegah hapus akun sendiri
    if ($id != $_SESSION['id_akun']) {
        mysqli_query($conn, "DELETE FROM akun WHERE id_akun='$id'");
    }
}

header("location:data_akun.php");
exit();
?>