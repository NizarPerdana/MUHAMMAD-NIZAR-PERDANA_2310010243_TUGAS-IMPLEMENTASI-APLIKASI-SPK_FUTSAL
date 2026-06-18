<?php
session_start();
include 'config/koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($koneksi,"
SELECT * FROM soal_taktikal
WHERE id_soal='$id'
");

$soal = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

$pertanyaan=$_POST['pertanyaan'];
$a=$_POST['a'];
$b=$_POST['b'];
$c=$_POST['c'];
$d=$_POST['d'];
$jawaban=$_POST['jawaban'];

mysqli_query($koneksi,"
UPDATE soal_taktikal SET
pertanyaan='$pertanyaan',
opsi_a='$a',
opsi_b='$b',
opsi_c='$c',
opsi_d='$d',
jawaban_benar='$jawaban'
WHERE id_soal='$id'
");

header("Location:soal.php");
exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Soal</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-dark text-white">

<div class="container mt-5">

<h2>Edit Soal</h2>

<form method="POST">

<textarea
name="pertanyaan"
class="form-control mb-2"
required><?= $soal['pertanyaan']; ?></textarea>

<input type="text"
name="a"
class="form-control mb-2"
value="<?= $soal['opsi_a']; ?>">

<input type="text"
name="b"
class="form-control mb-2"
value="<?= $soal['opsi_b']; ?>">

<input type="text"
name="c"
class="form-control mb-2"
value="<?= $soal['opsi_c']; ?>">

<input type="text"
name="d"
class="form-control mb-2"
value="<?= $soal['opsi_d']; ?>">

<select name="jawaban" class="form-control mb-3">

<option value="A" <?=($soal['jawaban_benar']=='A')?'selected':'';?>>
A
</option>

<option value="B" <?=($soal['jawaban_benar']=='B')?'selected':'';?>>
B
</option>

<option value="C" <?=($soal['jawaban_benar']=='C')?'selected':'';?>>
C
</option>

<option value="D" <?=($soal['jawaban_benar']=='D')?'selected':'';?>>
D
</option>

</select>

<button
name="update"
class="btn btn-warning">
Update
</button>

<a href="soal.php"
class="btn btn-secondary">
Kembali
</a>

</form>

</div>

</body>
</html>