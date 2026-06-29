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

// hitung data
$pasien = mysqli_query($conn,"SELECT COUNT(*) as total FROM pasien");
$jumlah_pasien = mysqli_fetch_assoc($pasien)['total'];

$dokter = mysqli_query($conn,"SELECT COUNT(*) as total FROM dokter");
$jumlah_dokter = mysqli_fetch_assoc($dokter)['total'];

$users = mysqli_query($conn,"SELECT COUNT(*) as total FROM users");
$jumlah_users = mysqli_fetch_assoc($users)['total'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard Admin</title>

<style>
body{
    margin:0;
    font-family:Arial;
    background:#f4f6f9;
}

.sidebar{
    width:220px;
    height:100vh;
    background:#2e7d32;
    position:fixed;
    padding:20px;
    color:white;
}

.sidebar h2{
    text-align:center;
}

.sidebar a{
    display:block;
    color:white;
    text-decoration:none;
    padding:10px;
    margin:5px 0;
    background:rgba(255,255,255,0.1);
    border-radius:5px;
}

.sidebar a:hover{
    background:rgba(255,255,255,0.3);
}

.content{
    margin-left:240px;
    padding:20px;
}

.card{
    display:inline-block;
    width:200px;
    padding:20px;
    margin:10px;
    background:white;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
    text-align:center;
}

.card h3{
    margin:0;
    font-size:30px;
    color:#2e7d32;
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

<h1>Selamat Datang, <?= $_SESSION['nama']; ?></h1>

<div class="card">
<h3><?= $jumlah_pasien; ?></h3>
<p>Pasien</p>
</div>

<div class="card">
<h3><?= $jumlah_dokter; ?></h3>
<p>Dokter</p>
</div>

<div class="card">
<h3><?= $jumlah_users; ?></h3>
<p>User</p>
</div>

</div>

</body>
</html>