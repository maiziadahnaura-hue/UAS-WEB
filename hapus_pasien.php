<?php

session_start();
include "../config/database.php";

if($_SESSION['role'] != "admin"){
    die("Akses ditolak");
}

$id = $_GET['id'];

mysqli_query($conn,"DELETE FROM pasien WHERE id_pasien='$id'");

header("Location: pasien.php");

?>