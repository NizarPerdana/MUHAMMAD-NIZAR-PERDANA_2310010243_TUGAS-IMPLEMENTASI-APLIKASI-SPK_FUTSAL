<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location:index.php");
    exit;
}

include 'config/koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($koneksi,
"SELECT * FROM atlet WHERE id_atlet='$id'");

$row = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Atlet</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body class="bg-dark text-white">

<div class="container mt-5">

<h2>Edit Atlet</h2>

<form action="proses/edit_atlet.php"
method="POST"
enctype="multipart/form-data">

<input type="hidden"
name="id"
value="<?= $row['id_atlet'] ?>">

<input type="hidden"
name="foto_lama"
value="<?= $row['foto'] ?>">

<div class="mb-3">
<label>Nama Atlet</label>
<input type="text"
name="nama"
class="form-control"
value="<?= $row['nama_atlet'] ?>"
required>
</div>

<div class="mb-3">
<label>Posisi</label>

<select name="posisi"
class="form-control">

<option <?=($row['posisi']=='Pivot')?'selected':''?>>
Pivot
</option>

<option <?=($row['posisi']=='Flank')?'selected':''?>>
Flank
</option>

<option <?=($row['posisi']=='Anchor')?'selected':''?>>
Anchor
</option>

<option <?=($row['posisi']=='Kiper')?'selected':''?>>
Kiper
</option>

</select>

</div>

<div class="mb-3">
<label>C1 Fisik</label>
<input type="number"
name="c1"
class="form-control"
value="<?= $row['c1_fisik'] ?>">
</div>

<div class="mb-3">
<label>C2 Skill</label>
<input type="number"
name="c2"
class="form-control"
value="<?= $row['c2_skill'] ?>">
</div>

<div class="mb-3">
<label>C3 Taktik</label>
<input type="number"
name="c3"
class="form-control"
value="<?= $row['c3_taktik'] ?>">
</div>

<div class="mb-3">
<label>C4 Mental</label>
<input type="number"
name="c4"
class="form-control"
value="<?= $row['c4_mental'] ?>">
</div>

<div class="mb-3">

<label>Foto Saat Ini</label><br>

<img src="assets/upload/<?= $row['foto'] ?>"
width="120"
class="mb-2">

<input type="file"
name="foto"
class="form-control">

</div>

<button class="btn btn-warning">
Update
</button>

<a href="atlet.php"
class="btn btn-secondary">
Kembali
</a>

</form>

</div>

</body>
</html>