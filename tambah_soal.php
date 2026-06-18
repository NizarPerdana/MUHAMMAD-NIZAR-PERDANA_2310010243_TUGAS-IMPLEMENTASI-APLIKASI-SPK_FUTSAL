<?php
session_start();
include 'config/koneksi.php';

if(isset($_POST['simpan'])){

$pertanyaan=$_POST['pertanyaan'];
$a=$_POST['a'];
$b=$_POST['b'];
$c=$_POST['c'];
$d=$_POST['d'];
$jawaban=$_POST['jawaban'];

mysqli_query($koneksi,"
INSERT INTO soal_taktikal
(
pertanyaan,
opsi_a,
opsi_b,
opsi_c,
opsi_d,
jawaban_benar
)
VALUES
(
'$pertanyaan',
'$a',
'$b',
'$c',
'$d',
'$jawaban'
)
");

header("Location:soal.php");
exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Soal</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-dark text-white">

<div class="container mt-5">

<h2>Tambah Soal</h2>

<form method="POST">

<textarea
name="pertanyaan"
class="form-control mb-2"
placeholder="Pertanyaan"
required></textarea>

<input type="text" name="a" class="form-control mb-2" placeholder="Opsi A">

<input type="text" name="b" class="form-control mb-2" placeholder="Opsi B">

<input type="text" name="c" class="form-control mb-2" placeholder="Opsi C">

<input type="text" name="d" class="form-control mb-2" placeholder="Opsi D">

<select name="jawaban" class="form-control mb-3">

<option value="A">A</option>
<option value="B">B</option>
<option value="C">C</option>
<option value="D">D</option>

</select>

<button
name="simpan"
class="btn btn-success">
Simpan
</button>

<a href="soal.php"
class="btn btn-secondary">
Kembali
</a>

</form>

</div>

</body>
</html>