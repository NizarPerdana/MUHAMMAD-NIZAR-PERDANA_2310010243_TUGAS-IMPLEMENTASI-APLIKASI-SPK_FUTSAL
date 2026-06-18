<?php

session_start();

if(!isset($_SESSION['login'])){
    header("Location:index.php");
    exit;
}

if($_SESSION['role'] != 'admin'){
    header("Location:index.php");
    exit;
}

include 'config/koneksi.php';

$id = $_GET['id'];

/* Hapus hasil tes taktikal */
mysqli_query($koneksi,"
DELETE FROM hasil_taktikal
WHERE id_user='$id'
");

/* Hapus data atlet */
mysqli_query($koneksi,"
DELETE FROM atlet
WHERE id_user='$id'
");

/* Hapus akun user */
mysqli_query($koneksi,"
DELETE FROM users
WHERE id_user='$id'
");

header("Location:users.php");
exit;

?>