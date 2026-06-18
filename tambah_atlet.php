<?php
session_start();

if(!isset($_SESSION['login'])){
header("Location:index.php");
exit;
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Tambah Atlet</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-dark text-white">

<div class="container mt-5">

<h2>Tambah Atlet</h2>

<form action="proses/tambah_atlet.php"
method="POST"
enctype="multipart/form-data">

<div class="mb-3">
<label>Nama Atlet</label>
<input type="text"
name="nama"
class="form-control"
required>
</div>

<div class="mb-3">
<label>Posisi</label>
<select name="posisi"
class="form-control">

<option>Pivot</option>
<option>Flank</option>
<option>Anchor</option>
<option>Kiper</option>

</select>
</div>

<div class="mb-3">
<label>C1 Fisik</label>
<input type="number"
name="c1"
class="form-control">
</div>

<div class="mb-3">
<label>C2 Skill</label>
<input type="number"
name="c2"
class="form-control">
</div>

<div class="mb-3">
<label>C3 Taktik</label>
<input type="number"
name="c3"
class="form-control">
</div>

<div class="mb-3">
<label>C4 Mental</label>
<input type="number"
name="c4"
class="form-control">
</div>

<div class="mb-3">
<label>Foto</label>
<input type="file"
name="foto"
class="form-control">
</div>

<button class="btn btn-success">
Simpan
</button>

<a href="atlet.php"
class="btn btn-secondary">
Kembali
</a>

</form>

</div>

</body>
</html>