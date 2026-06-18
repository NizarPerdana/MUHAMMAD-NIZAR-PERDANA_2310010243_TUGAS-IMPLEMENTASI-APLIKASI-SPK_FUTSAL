<?php

include '../config/koneksi.php';

$id = $_POST['id'];

$nama = $_POST['nama'];
$posisi = $_POST['posisi'];

$c1 = $_POST['c1'];
$c2 = $_POST['c2'];
$c3 = $_POST['c3'];
$c4 = $_POST['c4'];

$foto_lama = $_POST['foto_lama'];

if($_FILES['foto']['name'] != ''){

    $foto = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];

    move_uploaded_file(
        $tmp,
        "../assets/upload/".$foto
    );

    if(file_exists("../assets/upload/".$foto_lama)){
        unlink("../assets/upload/".$foto_lama);
    }

}else{

    $foto = $foto_lama;

}

mysqli_query($koneksi,"
UPDATE atlet SET

nama_atlet='$nama',
posisi='$posisi',
c1_fisik='$c1',
c2_skill='$c2',
c3_taktik='$c3',
c4_mental='$c4',
foto='$foto'

WHERE id_atlet='$id'
");

header("Location: ../atlet.php");
exit;