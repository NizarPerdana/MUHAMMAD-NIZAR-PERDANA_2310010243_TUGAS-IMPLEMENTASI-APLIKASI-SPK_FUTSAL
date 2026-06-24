<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location:index.php");
    exit;
}

if($_SESSION['role'] != 'pelatih'){
    header("Location:index.php");
    exit;
}

include 'config/koneksi.php';

$id = $_GET['id'];

$data = mysqli_query(
$koneksi,
"SELECT * FROM atlet WHERE id_atlet='$id'"
);

$atlet = mysqli_fetch_assoc($data);

if(isset($_POST['simpan'])){

    $fisik  = $_POST['fisik'];
    $skill  = $_POST['skill'];
    $mental = $_POST['mental'];

    mysqli_query($koneksi,"
    UPDATE atlet
    SET

    c1_fisik='$fisik',
    c2_skill='$skill',
    c4_mental='$mental'

    WHERE id_atlet='$id'
    ");

    echo "
    <script>

    alert('Nilai berhasil disimpan');

    window.location='dashboard_pelatih.php';

    </script>
    ";

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Input Nilai Atlet</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-dark text-white">

<div class="container mt-5">

<div class="card p-4">

<h3>

Input Nilai Atlet

<br>

<?= $atlet['nama_atlet']; ?>

</h3>

<form method="POST">

<div class="mb-3">

<label>Nilai Fisik</label>

<input
type="number"
name="fisik"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Nilai Skill</label>

<input
type="number"
name="skill"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Nilai Mental</label>

<input
type="number"
name="mental"
class="form-control"
required>

<div class="d-flex gap-2">

<button
type="submit"
name="simpan"
class="btn btn-success">

Simpan Nilai

</button>

<a
href="dashboard_pelatih.php"
class="btn btn-secondary">

Kembali

</a>

</div>  

</div>

</body>
</html>