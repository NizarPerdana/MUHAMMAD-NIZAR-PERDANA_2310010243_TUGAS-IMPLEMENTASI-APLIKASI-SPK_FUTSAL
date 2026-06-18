<?php
session_start();
include 'config/koneksi.php';

$id_user = $_SESSION['id_user'];

$data = mysqli_query($koneksi,"
SELECT *
FROM hasil_taktikal
WHERE id_user='$id_user'
");

$hasil = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html>
<head>

<title>Nilai Taktikal</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-dark text-white">

<div class="container mt-5">

<h2>Hasil Tes Taktikal</h2>

<table class="table table-dark table-bordered">

<tr>
<th>Nilai</th>
<td><?= $hasil['nilai']; ?></td>
</tr>

</table>

<a href="dashboard_atlet.php"
class="btn btn-primary">
Kembali
</a>

</div>

</body>
</html>