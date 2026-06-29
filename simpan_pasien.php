<?php

session_start();
include "../config/database.php";

if($_SESSION['role'] != "admin"){
    die("Akses ditolak");
}

$nik = $_POST['nik'];
$nama = $_POST['nama'];
$jk = $_POST['jenis_kelamin'];
$no_hp = $_POST['no_hp'];

mysqli_query($conn,"
INSERT INTO pasien(nik,nama,jenis_kelamin,no_hp)
VALUES('$nik','$nama','$jk','$no_hp')
");

header("Location: pasien.php");

?>