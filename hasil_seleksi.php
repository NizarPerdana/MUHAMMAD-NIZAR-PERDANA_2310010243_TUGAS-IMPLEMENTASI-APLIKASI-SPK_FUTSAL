<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location:index.php");
    exit;
}

if($_SESSION['role'] != 'atlet'){
    header("Location:index.php");
    exit;
}

include 'config/koneksi.php';

$id_user = $_SESSION['id_user'];

$data = mysqli_query($koneksi,"
SELECT * FROM atlet
WHERE id_user='$id_user'
");

$atlet = mysqli_fetch_assoc($data);

$c1 = $atlet['c1_fisik'];
$c2 = $atlet['c2_skill'];
$c3 = $atlet['c3_taktik'];
$c4 = $atlet['c4_mental'];

$nilai_topsis = $atlet['nilai_topsis'];
$ranking = $atlet['ranking_atlet'];

$status = "BELUM DINILAI";

if($ranking > 0){

    if($ranking <= 10){
        $status = "LOLOS";
    }else{
        $status = "CADANGAN";
    }

}
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<title>Hasil Seleksi Atlet</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#0F172A;
    color:white;
}

h1,h2,h3,h4,h5,h6,label,p{
    color:white;
}

.card-dark{
    background:#1E293B;
    border:none;
    border-radius:20px;
}

</style>

</head>

<body>

<div class="container mt-5">

<div class="card card-dark p-4">

<h2 class="mb-4">
Hasil Seleksi Atlet
</h2>

<table class="table table-dark table-bordered">

<tr>
<th width="40%">Nama Atlet</th>
<td><?= $atlet['nama_atlet']; ?></td>
</tr>

<tr>
<th>Posisi</th>
<td><?= $atlet['posisi']; ?></td>
</tr>

<tr>
<th>Umur</th>
<td><?= $atlet['umur']; ?></td>
</tr>

<tr>
<th>Kategori Umur</th>
<td><?= $atlet['kategori_umur']; ?></td>
</tr>

<tr>
<th>Nilai Fisik</th>
<td><?= $c1; ?></td>
</tr>

<tr>
<th>Nilai Skill</th>
<td><?= $c2; ?></td>
</tr>

<tr>
<th>Nilai Taktikal</th>
<td><?= $c3; ?></td>
</tr>

<tr>
<th>Nilai Mental</th>
<td><?= $c4; ?></td>
</tr>

<tr>
<th>Nilai TOPSIS</th>
<td>
<b><?= round($nilai_topsis,4); ?></b>
</td>
</tr>

<tr>
<th>Ranking</th>
<td>

<?php

if($ranking == 1){
    echo "🥇 Peringkat 1";
}
elseif($ranking == 2){
    echo "🥈 Peringkat 2";
}
elseif($ranking == 3){
    echo "🥉 Peringkat 3";
}
elseif($ranking > 0){
    echo "Peringkat ".$ranking;
}
else{
    echo "-";
}

?>

</td>
</tr>
<tr>
<th>Status Seleksi</th>
<td>

<?php
if($status == "LOLOS"){
    echo "<span class='badge bg-success'>LOLOS</span>";
}
elseif($status == "CADANGAN"){
    echo "<span class='badge bg-danger'>CADANGAN</span>";
}
else{
    echo "<span class='badge bg-warning'>BELUM DINILAI</span>";
}
?>

</td>
</tr>

</table>

<div class="mt-3">

<a href="dashboard_atlet.php"
class="btn btn-primary">

Kembali ke Dashboard

</a>

</div>

</div>

</div>

</body>
</html>