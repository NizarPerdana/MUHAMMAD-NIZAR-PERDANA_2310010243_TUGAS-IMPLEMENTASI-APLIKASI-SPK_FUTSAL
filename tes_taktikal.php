<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location:index.php");
    exit;
}

include 'config/koneksi.php';

$id_user = $_SESSION['id_user'];

/* CEK APAKAH SUDAH PERNAH TES */

$cekTes = mysqli_query($koneksi,"
SELECT * FROM hasil_taktikal
WHERE id_user='$id_user'
");

if(mysqli_num_rows($cekTes) > 0){

    echo "
    <script>
    alert('Anda sudah pernah mengerjakan Tes Taktikal');
    window.location='dashboard_atlet.php';
    </script>
    ";

    exit;
}

if(isset($_POST['submit'])){

    $soal = mysqli_query($koneksi,"SELECT * FROM soal_taktikal");

    $benar = 0;
    $total = mysqli_num_rows($soal);

    while($s = mysqli_fetch_assoc($soal)){

        $id_soal = $s['id_soal'];

        if(
            isset($_POST['jawaban'][$id_soal]) &&
            $_POST['jawaban'][$id_soal] == $s['jawaban_benar']
        ){
            $benar++;
        }
    }

    $nilai = ($benar / $total) * 100;

    mysqli_query($koneksi,"
    INSERT INTO hasil_taktikal
    (
        id_user,
        nilai
    )
    VALUES
    (
        '$id_user',
        '$nilai'
    )
    ");

    mysqli_query($koneksi,"
    UPDATE atlet
    SET c3_taktik='$nilai'
    WHERE id_user='$id_user'
    ");

    echo "
    <script>
    alert('Tes selesai. Nilai Anda: $nilai');
    window.location='dashboard_atlet.php';
    </script>
    ";

    exit;
}

$soal = mysqli_query($koneksi,"
SELECT * FROM soal_taktikal
");
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<title>Tes Taktikal</title>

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
Tes Pengetahuan Taktikal Futsal
</h2>

<form method="POST">

<?php
$no = 1;

while($row = mysqli_fetch_assoc($soal)){
?>

<div class="mb-4">

<h5>
<?= $no ?>.
<?= $row['pertanyaan'] ?>
</h5>

<div class="form-check">
<input class="form-check-input"
type="radio"
name="jawaban[<?= $row['id_soal'] ?>]"
value="A">

<label class="form-check-label">
A. <?= $row['opsi_a'] ?>
</label>
</div>

<div class="form-check">
<input class="form-check-input"
type="radio"
name="jawaban[<?= $row['id_soal'] ?>]"
value="B">

<label class="form-check-label">
B. <?= $row['opsi_b'] ?>
</label>
</div>

<div class="form-check">
<input class="form-check-input"
type="radio"
name="jawaban[<?= $row['id_soal'] ?>]"
value="C">

<label class="form-check-label">
C. <?= $row['opsi_c'] ?>
</label>
</div>

<div class="form-check">
<input class="form-check-input"
type="radio"
name="jawaban[<?= $row['id_soal'] ?>]"
value="D">

<label class="form-check-label">
D. <?= $row['opsi_d'] ?>
</label>
</div>

</div>

<?php
$no++;
}
?>

<button
type="submit"
name="submit"
class="btn btn-success w-100">

Selesai & Simpan Nilai

</button>

</form>

</div>

</div>

</body>
</html>