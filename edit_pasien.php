<?php
session_start();
include "../config/database.php";

if($_SESSION['role'] != "admin"){
    die("Akses ditolak");
}

$id = $_GET['id'];

$data = mysqli_query($conn,"SELECT * FROM pasien WHERE id_pasien='$id'");
$row = mysqli_fetch_assoc($data);
?>

<h2>Edit Pasien</h2>

<form action="update_pasien.php" method="POST">

<input type="hidden" name="id" value="<?= $row['id_pasien']; ?>">

<input type="text" name="nik" value="<?= $row['nik']; ?>"><br><br>
<input type="text" name="nama" value="<?= $row['nama']; ?>"><br><br>

<select name="jenis_kelamin">
    <option <?= $row['jenis_kelamin']=="Laki-laki"?'selected':''; ?>>Laki-laki</option>
    <option <?= $row['jenis_kelamin']=="Perempuan"?'selected':''; ?>>Perempuan</option>
</select><br><br>

<input type="text" name="no_hp" value="<?= $row['no_hp']; ?>"><br><br>

<button type="submit">Update</button>

</form>