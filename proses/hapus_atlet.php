<?php

include '../config/koneksi.php';

$id = $_GET['id'];

$data = mysqli_query(
$koneksi,
"SELECT * FROM atlet
WHERE id_atlet='$id'"
);

$row = mysqli_fetch_assoc($data);

if(file_exists("../assets/upload/".$row['foto'])){

    unlink("../assets/upload/".$row['foto']);

}

mysqli_query(
$koneksi,
"DELETE FROM atlet
WHERE id_atlet='$id'"
);

header("Location: ../atlet.php");
exit;