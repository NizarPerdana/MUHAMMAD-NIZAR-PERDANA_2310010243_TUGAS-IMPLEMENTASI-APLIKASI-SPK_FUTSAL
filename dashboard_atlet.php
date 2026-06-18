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

if(!$atlet){
    session_destroy();
    header("Location:index.php");
    exit;
}

$cekTes = mysqli_query($koneksi,"
SELECT * FROM hasil_taktikal
WHERE id_user='$id_user'
");

$sudahTes = mysqli_num_rows($cekTes) > 0;
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<title>Dashboard Atlet</title>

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

.foto{
    width:120px;
    height:120px;
    border-radius:50%;
    object-fit:cover;
}

</style>

</head>

<body>

<div class="container mt-5">

<div class="card card-dark p-4">

<h2 class="mb-4">
Dashboard Atlet
</h2>

<div class="row">

<div class="col-md-3 text-center">

<img
src="assets/upload/<?= $atlet['foto']; ?>"
class="foto">

</div>

<div class="col-md-9">

<h4><?= $atlet['nama_atlet']; ?></h4>

<p>
Umur : <?= $atlet['umur']; ?>
</p>

<p>
Kategori Umur :
<b><?= $atlet['kategori_umur']; ?></b>
</p>
<p>
Posisi : <?= $atlet['posisi']; ?>
</p>

<p>
No HP : <?= $atlet['no_hp']; ?>
</p>

</div>

</div>

<hr>

<div class="d-grid gap-2">

<?php if($sudahTes){ ?>

<button class="btn btn-secondary" disabled>
Tes Taktikal Sudah Dikerjakan
</button>

<?php } else { ?>

<a href="tes_taktikal.php"
class="btn btn-success">
Kerjakan Tes Taktikal
</a>

<?php } ?>

<a href="nilai_taktikal.php"
class="btn btn-warning">
Nilai Tes Taktikal
</a>

<a href="hasil_seleksi.php"
class="btn btn-primary">
Lihat Hasil Seleksi
</a>

<a href="logout.php"
class="btn btn-danger">
Logout
</a>

</div>

</div>

</div>

</body>
</html>