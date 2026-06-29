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

$id = $_GET['id'];

$data = mysqli_query($conn,"SELECT * FROM dokter WHERE id_dokter='$id'");
$row = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Dokter</title>
</head>
<body>

<h2>Edit Dokter</h2>

<form action="update_dokter.php" method="POST">

<input type="hidden" name="id_dokter" value="<?= $row['id_dokter']; ?>">

<label>Nama Dokter</label><br>
<input type="text" name="nama_dokter" value="<?= $row['nama_dokter']; ?>" required><br><br>

<label>Spesialis</label><br>
<input type="text" name="spesialis" value="<?= $row['spesialis']; ?>" required><br><br>

<label>No. Telepon</label><br>
<input type="text" name="no_telp" value="<?= $row['no_telp']; ?>" required><br><br>

<button type="submit">Update</button>

</form>

<br>
<a href="dokter.php">Kembali</a>

</body>
</html>