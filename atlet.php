<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location:index.php");
    exit;
}

include 'config/koneksi.php';

$data = mysqli_query($koneksi,"SELECT * FROM atlet");
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Data Atlet</title>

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

.card-box{
    background:#1E293B;
    border-radius:20px;
    padding:20px;
    border:1px solid #334155;
}

.table-custom{
    color:white;
}

.table-custom th{
    background:#22C55E;
    color:white;
}

.foto{
    width:60px;
    height:60px;
    border-radius:50%;
    object-fit:cover;
}

.btn-success{
    background:#22C55E;
    border:none;
}

</style>

</head>

<body>

<div class="sidebar">

<h3>⚽ FUTSAL SPK</h3>

<a href="dashboard.php">
<i class="fas fa-home"></i> Dashboard
</a>

<a href="atlet.php">
<i class="fas fa-users"></i> Data Atlet
</a>

<a href="users.php">
<i class="fas fa-user-cog"></i> Kelola User
</a>

<a href="soal.php">
<i class="fas fa-question-circle"></i> Kelola Soal
</a>

<a href="hasil_tes.php">
<i class="fas fa-clipboard-list"></i> Hasil Tes
</a>

<a href="ranking.php">
<i class="fas fa-trophy"></i> Ranking TOPSIS
</a>

<a href="laporan.php">
<i class="fas fa-file-alt"></i> Laporan
</a>

<a href="logout.php">
<i class="fas fa-sign-out-alt"></i> Logout
</a>

</div>

<div class="main">

<div class="d-flex justify-content-between align-items-center mb-4">

<h2>
<i class="fas fa-users"></i>
Data Atlet
</h2>

<a href="tambah_atlet.php" class="btn btn-success">
<i class="fas fa-plus"></i>
Tambah Atlet
</a>

</div>

<div class="card-box">

<div class="table-responsive">

<table class="table table-dark table-hover table-custom align-middle">

<thead>

<<tr>
<th>No</th>
<th>Foto</th>
<th>Nama Atlet</th>
<th>Umur</th>
<th>Kategori</th>
<th>Posisi</th>
<th>Fisik</th>
<th>Skill</th>
<th>Taktik</th>
<th>Mental</th>
<th>Aksi</th>
</tr>

</thead>

<tbody>

<?php
$no = 1;

while($row = mysqli_fetch_assoc($data)){
?>

<tr>

<td><?= $no++ ?></td>

<td>

<?php if(!empty($row['foto'])){ ?>

<img src="assets/upload/<?= $row['foto']; ?>"
class="foto">

<?php } else { ?>

<img src="https://via.placeholder.com/60"
class="foto">

<?php } ?>

</td>

<td><?= $row['nama_atlet']; ?></td>

<td><?= $row['umur']; ?></td>

<td>
<?php
if($row['kategori_umur']=='U17'){
    echo "<span class='badge bg-primary'>U17</span>";
}
elseif($row['kategori_umur']=='U23'){
    echo "<span class='badge bg-success'>U23</span>";
}
else{
    echo "<span class='badge bg-warning text-dark'>Senior</span>";
}
?>
</td>

<td><?= $row['posisi']; ?></td>

<td><?= $row['c1_fisik']; ?></td>

<td><?= $row['c2_skill']; ?></td>

<td><?= $row['c3_taktik']; ?></td>

<td><?= $row['c4_mental']; ?></td>

<td>

<a href="edit_atlet.php?id=<?= $row['id_atlet']; ?>"
class="btn btn-warning btn-sm">
<i class="fas fa-edit"></i>
</a>

<a href="proses/hapus_atlet.php?id=<?= $row['id_atlet']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin ingin menghapus data ini?')">
<i class="fas fa-trash"></i>
</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

</body>
</html>