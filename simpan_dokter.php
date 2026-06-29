<?php
session_start();
include "../config/database.php";

if(!isset($_SESSION['login'])){
    header("Location: ../auth/login.php");
    exit;
}

if($_SESSION['role'] != "admin"){
    die("Akses ditolak");
}

$nama_dokter = $_POST['nama_dokter'];
$spesialis   = $_POST['spesialis'];
$no_telp     = $_POST['no_telp'];

mysqli_query($conn,"
INSERT INTO dokter (nama_dokter, spesialis, no_telp)
VALUES ('$nama_dokter', '$spesialis', '$no_telp')
");

header("Location: dokter.php");
exit;
?>