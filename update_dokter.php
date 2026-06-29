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

$id = $_POST['id_dokter'];
$nama = $_POST['nama_dokter'];
$spesialis = $_POST['spesialis'];
$no_telp = $_POST['no_telp'];

mysqli_query($conn,"
UPDATE dokter
SET
    nama_dokter = '$nama',
    spesialis = '$spesialis',
    no_telp = '$no_telp'
WHERE id_dokter = '$id'
");

header("Location: dokter.php");
exit;
?>