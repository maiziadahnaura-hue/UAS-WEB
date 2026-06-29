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
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Dokter</title>
</head>
<body>

<h2>Tambah Dokter</h2>

<form action="simpan_dokter.php" method="POST">

<label>Nama Dokter</label><br>
<input type="text" name="nama_dokter" required><br><br>

<label>Spesialis</label><br>
<input type="text" name="spesialis" required><br><br>

<label>No. Telepon</label><br>
<input type="text" name="no_telp" required><br><br>

<button type="submit">Simpan</button>

</form>

<br>
<a href="dokter.php">Kembali</a>

</body>
</html>