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

$data = mysqli_query($koneksi,"
SELECT * FROM atlet
ORDER BY nama_atlet ASC
");
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<title>Dashboard Pelatih</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

body{
    background:#0F172A;
    color:white;
    font-family:Poppins,sans-serif;
}

.sidebar{
    width:250px;
    height:100vh;
    background:#111827;
    position:fixed;
}

.sidebar h3{
    color:#22C55E;
    padding:20px;
}

.sidebar a{
    display:block;
    color:white;
    text-decoration:none;
    padding:15px 20px;
}

.sidebar a:hover{
    background:#1E293B;
}

.main{
    margin-left:250px;
    padding:25px;
}

.card-dark{
    background:#1E293B;
    border:none;
    border-radius:20px;
    padding:20px;
}

.foto{
    width:60px;
    height:60px;
    border-radius:50%;
    object-fit:cover;
}

.table-dark{
    --bs-table-bg:#1E293B;
}

</style>

</head>

<body>

<div class="sidebar">

<h3>⚽ FUTSAL SPK</h3>

<a href="dashboard_pelatih.php">
<i class="fas fa-home"></i> Dashboard
</a>

<a href="ranking_pelatih.php">
<i class="fas fa-trophy"></i> Ranking Atlet
</a>

<a href="laporan_pelatih.php">
<i class="fas fa-file-alt"></i> Laporan
</a>

<a href="logout.php">
<i class="fas fa-sign-out-alt"></i> Logout
</a>

</div>

<div class="main">

<div class="card-dark">

<h2 class="mb-3">
Dashboard Pelatih
</h2>

<p>
Selamat Datang,
<b><?= $_SESSION['nama']; ?></b>
</p>

<hr>

<h4 class="mb-3">Data Atlet</h4>

<div class="table-responsive">

<table class="table table-dark table-bordered align-middle">

<tr>
<th>Foto</th>
<th>Nama</th>
<th>Posisi</th>
<th>Kategori</th>
<th>Taktikal</th>
<th>Aksi</th>
</tr>

<?php while($row=mysqli_fetch_assoc($data)){ ?>

<tr>

<td>
<img src="assets/upload/<?= $row['foto']; ?>"
class="foto">
</td>

<td>
<?= $row['nama_atlet']; ?>
</td>

<td>
<?= $row['posisi']; ?>
</td>

<td><?= $row['kategori_umur']; ?></td>

<td>
<?= $row['c3_taktik']; ?>
</td>

<td>

<a href="input_nilai.php?id=<?= $row['id_atlet']; ?>"
class="btn btn-success btn-sm">

Input Nilai

</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</div>

</body>
</html>