<?php

include '../config/koneksi.php';

$nama = $_POST['nama'];
$posisi = $_POST['posisi'];

$c1 = $_POST['c1'];
$c2 = $_POST['c2'];
$c3 = $_POST['c3'];
$c4 = $_POST['c4'];

$foto = $_FILES['foto']['name'];
$tmp = $_FILES['foto']['tmp_name'];

move_uploaded_file(
$tmp,
"../assets/upload/".$foto
);

mysqli_query($koneksi,"
INSERT INTO atlet
(
nama_atlet,
posisi,
c1_fisik,
c2_skill,
c3_taktik,
c4_mental,
foto
)
VALUES
(
'$nama',
'$posisi',
'$c1',
'$c2',
'$c3',
'$c4',
'$foto'
)
");

header("Location: ../atlet.php");