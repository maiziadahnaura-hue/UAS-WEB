<?php

session_start();
include "../config/database.php";

if($_SESSION['role'] != "admin"){
    die("Akses ditolak");
}

$id = $_GET['id'];

// ambil user_id
$data = mysqli_query($conn,"SELECT * FROM dokter WHERE id_dokter='$id'");
$row = mysqli_fetch_assoc($data);

$user_id = $row['user_id'];

// hapus dokter
mysqli_query($conn,"DELETE FROM dokter WHERE id_dokter='$id'");

// hapus user
mysqli_query($conn,"DELETE FROM users WHERE id='$user_id'");

header("Location: dokter.php");

?>