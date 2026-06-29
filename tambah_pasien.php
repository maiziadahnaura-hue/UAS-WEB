<?php
session_start();
include "../config/database.php";

if($_SESSION['role'] != "admin"){
    die("Akses ditolak");
}
?>

<h2>Tambah Pasien</h2>

<form action="simpan_pasien.php" method="POST">

<input type="text" name="nik" placeholder="NIK" required><br><br>
<input type="text" name="nama" placeholder="Nama" required><br><br>

<select name="jenis_kelamin">
    <option value="Laki-laki">Laki-laki</option>
    <option value="Perempuan">Perempuan</option>
</select><br><br>

<input type="text" name="no_hp" placeholder="No HP"><br><br>

<button type="submit">Simpan</button>

</form>