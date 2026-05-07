<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("location:../login.php");
    exit();
}

if (isset($_GET['nis'])) {
    $nis = mysqli_real_escape_string($conn, $_GET['nis']);
    mysqli_query($conn, "DELETE FROM siswa WHERE nis='$nis'");
}

header("location:data_siswa.php");
exit();
?>