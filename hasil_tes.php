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

$data = mysqli_query($koneksi,"
SELECT
users.nama,
hasil_taktikal.nilai
FROM hasil_taktikal
JOIN users
ON hasil_taktikal.id_user = users.id_user
ORDER BY hasil_taktikal.nilai DESC
");
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<title>Hasil Tes Taktikal</title>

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

<h2>Hasil Tes Taktikal Atlet</h2>

<a href="dashboard.php"
class="btn btn-primary mb-3">
Kembali Dashboard
</a>

<table class="table table-dark table-bordered">

<tr>
<th>No</th>
<th>Nama Atlet</th>
<th>Nilai Taktikal</th>
</tr>

<?php
$no=1;

while($row=mysqli_fetch_assoc($data)){
?>

<tr>

<td><?= $no++ ?></td>

<td><?= $row['nama'] ?></td>

<td><?= $row['nilai'] ?></td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>