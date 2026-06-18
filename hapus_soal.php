<?php

session_start();
include 'config/koneksi.php';

$id = $_GET['id'];

mysqli_query($koneksi,"
DELETE FROM soal_taktikal
WHERE id_soal='$id'
");

header("Location:soal.php");
exit;