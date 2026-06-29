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

$data = mysqli_query($conn,"SELECT * FROM dokter ORDER BY id_dokter DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Dokter</title>

<style>
body{
    margin:0;
    font-family:Arial, sans-serif;
    background:#f4f6f9;
}

/* Sidebar */
.sidebar{
    width:220px;
    height:100vh;
    background:#2e7d32;
    position:fixed;
    left:0;
    top:0;
    padding:20px;
    color:white;
}

.sidebar h2{
    text-align:center;
    margin-bottom:30px;
}

.sidebar a{
    display:block;
    color:white;
    text-decoration:none;
    padding:10px;
    margin:8px 0;
    background:rgba(255,255,255,0.1);
    border-radius:5px;
}

.sidebar a:hover{
    background:rgba(255,255,255,0.3);
}

/* Content */
.content{
    margin-left:260px;
    padding:30px;
}

h1{
    margin-top:0;
    color:#2e7d32;
}

/* Tombol */
.btn{
    display:inline-block;
    padding:10px 18px;
    background:#2e7d32;
    color:white;
    text-decoration:none;
    border-radius:5px;
    margin-bottom:20px;
    font-weight:bold;
}

.btn:hover{
    background:#1b5e20;
}

/* Table */
table{
    width:100%;
    border-collapse:collapse;
    background:white;
    box-shadow:0 0 10px rgba(0,0,0,.1);
}

table th{
    background:#2e7d32;
    color:white;
}

table th,
table td{
    padding:12px;
    border:1px solid #ddd;
    text-align:center;
}

table tr:nth-child(even){
    background:#f9f9f9;
}

/* Tombol aksi */
.edit{
    color:#1976d2;
    text-decoration:none;
    font-weight:bold;
}

.hapus{
    color:red;
    text-decoration:none;
    font-weight:bold;
}

.edit:hover,
.hapus:hover{
    text-decoration:underline;
}
</style>

</head>

<body>

<div class="sidebar">

    <h2>RS GRIN</h2>

    <a href="dashboard.php">Dashboard</a>
    <a href="pasien.php">Pasien</a>
    <a href="dokter.php">Dokter</a>
    <a href="../auth/logout.php">Logout</a>

</div>

<div class="content">

<h1>Data Dokter</h1>

<a href="tambah_dokter.php" class="btn">+ Tambah Dokter</a>

<table>

<tr>
    <th>No</th>
    <th>Nama Dokter</th>
    <th>Spesialis</th>
    <th>No. Telepon</th>
    <th>Aksi</th>
</tr>

<?php
$no=1;
while($row = mysqli_fetch_assoc($data)){
?>

<tr>
    <td><?= $no++; ?></td>
    <td><?= $row['nama_dokter']; ?></td>
    <td><?= $row['spesialis']; ?></td>
    <td><?= $row['no_telp']; ?></td>
    <td>
        <a class="edit" href="edit_dokter.php?id=<?= $row['id_dokter']; ?>">Edit</a>
        |
        <a class="hapus"
           href="hapus_dokter.php?id=<?= $row['id_dokter']; ?>"
           onclick="return confirm('Yakin ingin menghapus data?')">
           Hapus
        </a>
    </td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>