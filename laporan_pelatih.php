<?php
session_start();

if($_SESSION['role'] != 'pelatih'){
    header("Location:index.php");
    exit;
}

include 'config/koneksi.php';

$data = mysqli_query($koneksi,"
SELECT *
FROM atlet
ORDER BY ranking_atlet ASC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Laporan Hasil Seleksi Atlet</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f4f6f9;
    font-family:Arial, sans-serif;
}

.container{
    margin-top:40px;
}

.kartu{
    background:white;
    padding:30px;
    border-radius:15px;
    box-shadow:0 0 15px rgba(0,0,0,0.1);
}

.judul{
    text-align:center;
    font-weight:bold;
}

.subjudul{
    text-align:center;
    color:#6c757d;
    margin-bottom:20px;
}

.table th{
    background:#198754;
    color:white;
    text-align:center;
}

.table td{
    vertical-align:middle;
}

.badge-lolos{
    background:#198754;
    color:white;
    padding:6px 12px;
    border-radius:20px;
}

.badge-cadangan{
    background:#ffc107;
    color:black;
    padding:6px 12px;
    border-radius:20px;
}

@media print{

    .no-print{
        display:none;
    }

    body{
        background:white;
    }

    .kartu{
        box-shadow:none;
        border:none;
    }

}

</style>

</head>

<body>

<div class="container">

<div class="kartu">

<h2 class="judul">
LAPORAN HASIL SELEKSI ATLET FUTSAL
</h2>

<p class="subjudul">
Menggunakan Metode TOPSIS
</p>

<hr>

<p>
<strong>Tanggal Cetak :</strong>
<?= date('d-m-Y') ?>
</p>

<div class="mb-3 no-print">

<a href="dashboard_pelatih.php" class="btn btn-primary">
Dashboard 
</a>

<button onclick="window.print()" class="btn btn-success">
Cetak Laporan
</button>

</div>

<div class="table-responsive">

<table class="table table-bordered table-hover">

<thead>

<tr>
<th>No</th>
<th>Nama Atlet</th>
<th>Umur</th>
<th>Kategori</th>
<th>Posisi</th>
<th>Fisik</th>
<th>Skill</th>
<th>Taktik</th>
<th>Mental</th>
<th>TOPSIS</th>
<th>Ranking</th>
<th>Status</th>
</tr>

</thead>

<tbody>

<?php
$no = 1;

while($r = mysqli_fetch_assoc($data)){

$status = ($r['ranking_atlet'] <= 10 && $r['ranking_atlet'] > 0)
? "Lolos"
: "Cadangan";
?>

<tr>

<td><?= $no ?></td>

<td><?= $r['nama_atlet'] ?></td>

<td><?= $r['umur'] ?> Tahun</td>

<td><?= $r['kategori_umur'] ?></td>

<td><?= $r['posisi'] ?></td>

<td><?= $r['c1_fisik'] ?></td>

<td><?= $r['c2_skill'] ?></td>

<td><?= $r['c3_taktik'] ?></td>

<td><?= $r['c4_mental'] ?></td>

<td><?= round($r['nilai_topsis'],4) ?></td>

<td><?= $r['ranking_atlet'] ?></td>

<td>

<?php if($status=="Lolos"){ ?>

<span class="badge-lolos">
Lolos
</span>

<?php } else { ?>

<span class="badge-cadangan">
Cadangan
</span>

<?php } ?>

</td>

</tr>

<?php
$no++;
}
?>

</tbody>

</table>

</div>

<hr>

<?php

$totalAtlet = mysqli_num_rows(
mysqli_query($koneksi,"SELECT * FROM atlet")
);

$totalU17 = mysqli_num_rows(
mysqli_query($koneksi,"
SELECT * FROM atlet
WHERE kategori_umur='U17'
")
);

$totalU23 = mysqli_num_rows(
mysqli_query($koneksi,"
SELECT * FROM atlet
WHERE kategori_umur='U23'
")
);

$totalSenior = mysqli_num_rows(
mysqli_query($koneksi,"
SELECT * FROM atlet
WHERE kategori_umur='Senior'
")
);

$totalLolos = mysqli_num_rows(
mysqli_query($koneksi,"
SELECT * FROM atlet
WHERE ranking_atlet <= 10
AND ranking_atlet > 0
")
);

?>

<div class="row mb-4">

<div class="col-md-2">
<div class="alert alert-primary">
Total Atlet
<h4><?= $totalAtlet ?></h4>
</div>
</div>

<div class="col-md-2">
<div class="alert alert-success">
Lolos
<h4><?= $totalLolos ?></h4>
</div>
</div>

<div class="col-md-2">
<div class="alert alert-info">
U17
<h4><?= $totalU17 ?></h4>
</div>
</div>

<div class="col-md-2">
<div class="alert alert-info">
U23
<h4><?= $totalU23 ?></h4>
</div>
</div>

<div class="col-md-2">
<div class="alert alert-info">
Senior
<h4><?= $totalSenior ?></h4>
</div>
</div>

</div>

<hr>

<div class="mt-5 text-end">

<p>
Mengetahui,
<br><br><br><br>

<b>Pelatih Futsal</b>
</p>

</div>

</div> <!-- kartu -->

</div> <!-- container -->

</body>
</html>