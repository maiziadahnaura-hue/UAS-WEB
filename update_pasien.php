<?php

session_start();
include "../config/database.php";

if($_SESSION['role'] != "admin"){
    die("Akses ditolak");
}

$id = $_POST['id'];
$nik = $_POST['nik'];
$nama = $_POST['nama'];
$jk = $_POST['jenis_kelamin'];
$no_hp = $_POST['no_hp'];

mysqli_query($conn,"
UPDATE pasien SET 
nik='$nik',
nama='$nama',
jenis_kelamin='$jk',
no_hp='$no_hp'
WHERE id_pasien='$id'
");

header("Location: pasien.php");

?>