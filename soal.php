<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location:index.php");
    exit;
}

if($_SESSION['role']!='admin'){
    header("Location:index.php");
    exit;
}

include 'config/koneksi.php';

$data = mysqli_query($koneksi,"
SELECT * FROM soal_taktikal
ORDER BY id_soal ASC
");
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<title>Kelola Soal</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-dark text-white">

<div class="container mt-5">

<h2>Kelola Soal Taktikal</h2>

<a href="dashboard.php"
class="btn btn-primary mb-3">
Kembali Dashboard
</a>

<a href="tambah_soal.php"
class="btn btn-success mb-3">
+ Tambah Soal
</a>

<table class="table table-dark table-bordered">

<tr>
<th>ID</th>
<th>Pertanyaan</th>
<th>Jawaban</th>
<th>Aksi</th>
</tr>

<?php while($s=mysqli_fetch_assoc($data)){ ?>

<tr>

<td><?= $s['id_soal'] ?></td>

<td><?= $s['pertanyaan'] ?></td>

<td><?= $s['jawaban_benar'] ?></td>

<td>

<a href="edit_soal.php?id=<?= $s['id_soal'] ?>"
class="btn btn-warning btn-sm">
Edit
</a>

<a href="hapus_soal.php?id=<?= $s['id_soal'] ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Hapus soal?')">
Hapus
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>
