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

/*
=======================
AMBIL DATA ATLET
=======================
*/

$kategori = '';

if(isset($_GET['kategori'])){
    $kategori = $_GET['kategori'];
}

if($kategori != ''){

    $data = mysqli_query($koneksi,"
    SELECT * FROM atlet
    WHERE kategori_umur='$kategori'
    AND c1_fisik > 0
    AND c2_skill > 0
    AND c3_taktik > 0
    AND c4_mental > 0
    ");

}else{

    $data = mysqli_query($koneksi,"
    SELECT * FROM atlet
    WHERE c1_fisik > 0
    AND c2_skill > 0
    AND c3_taktik > 0
    AND c4_mental > 0
    ");

}

$atlet=[];

while($row=mysqli_fetch_assoc($data)){
    $atlet[]=$row;
}

$p1=0;$p2=0;$p3=0;$p4=0;

foreach($atlet as $a){

    $p1 += pow($a['c1_fisik'],2);
    $p2 += pow($a['c2_skill'],2);
    $p3 += pow($a['c3_taktik'],2);
    $p4 += pow($a['c4_mental'],2);
}

$p1=sqrt($p1);
$p2=sqrt($p2);
$p3=sqrt($p3);
$p4=sqrt($p4);

$b1=0.30;
$b2=0.30;
$b3=0.20;
$b4=0.20;

$hasil=[];

foreach($atlet as $a){

    $y1=($a['c1_fisik']/$p1)*$b1;
    $y2=($a['c2_skill']/$p2)*$b2;
    $y3=($a['c3_taktik']/$p3)*$b3;
    $y4=($a['c4_mental']/$p4)*$b4;

    $hasil[]=[
        'nama'=>$a['nama_atlet'],
        'foto'=>$a['foto'],
        'kategori'=>$a['kategori_umur'],
        'y1'=>$y1,
        'y2'=>$y2,
        'y3'=>$y3,
        'y4'=>$y4
    ];
}

$aP1=max(array_column($hasil,'y1'));
$aP2=max(array_column($hasil,'y2'));
$aP3=max(array_column($hasil,'y3'));
$aP4=max(array_column($hasil,'y4'));

$aM1=min(array_column($hasil,'y1'));
$aM2=min(array_column($hasil,'y2'));
$aM3=min(array_column($hasil,'y3'));
$aM4=min(array_column($hasil,'y4'));

$ranking=[];

foreach($hasil as $h){

    $dP=sqrt(
        pow($h['y1']-$aP1,2)+
        pow($h['y2']-$aP2,2)+
        pow($h['y3']-$aP3,2)+
        pow($h['y4']-$aP4,2)
    );

    $dM=sqrt(
        pow($h['y1']-$aM1,2)+
        pow($h['y2']-$aM2,2)+
        pow($h['y3']-$aM3,2)+
        pow($h['y4']-$aM4,2)
    );

    $nilai=$dM/($dP+$dM);

    $ranking[]=[
    'nama'=>$h['nama'],
    'foto'=>$h['foto'],
    'kategori'=>$h['kategori'],
    'nilai'=>$nilai
];

mysqli_query($koneksi,"
UPDATE atlet
SET nilai_topsis='$nilai'
WHERE nama_atlet='".$h['nama']."'
");
}

usort($ranking,function($a,$b){
    return $b['nilai'] <=> $a['nilai'];
});

$urutan = 1;

foreach($ranking as $r){

    mysqli_query($koneksi,"
    UPDATE atlet
    SET ranking_atlet='$urutan'
    WHERE nama_atlet='".$r['nama']."'
    ");

    $urutan++;
}

$juara = "-";

if(count($ranking) > 0){
    $juara = $ranking[0]['nama'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Ranking TOPSIS</title>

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
    min-height:100vh;
    background:#111827;
    position:fixed;
    left:0;
    top:0;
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

.sidebar .active{
    background:#22C55E;
    color:white;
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

.badge-lolos{
    background:#198754;
    padding:8px 15px;
    border-radius:20px;
}

.badge-cadangan{
    background:#ffc107;
    color:black;
    padding:8px 15px;
    border-radius:20px;
}

.foto{
    width:50px;
    height:50px;
    border-radius:50%;
    object-fit:cover;
}

</style>

</head>

<body>

<div class="sidebar">

<h3>⚽ FUTSAL SPK</h3>

<a href="dashboard_pelatih.php" >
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

<h2 class="mb-4">
🏆 Ranking TOPSIS Atlet
</h2>

<form method="GET" class="mb-4">

<div class="row">

<div class="col-md-4">

<select name="kategori" class="form-control">

<option value="">Semua Kategori</option>

<option value="U17"
<?= ($kategori=='U17') ? 'selected' : '' ?>>
U17
</option>

<option value="U23"
<?= ($kategori=='U23') ? 'selected' : '' ?>>
U23
</option>

<option value="Senior"
<?= ($kategori=='Senior') ? 'selected' : '' ?>>
Senior
</option>

</select>

</div>

<div class="col-md-2">

<button type="submit" class="btn btn-success">
Filter
</button>

</div>

</div>

</form>
<div class="card-box">

<div class="alert alert-success mb-4">

🏆 Atlet Terbaik Saat Ini :
<b><?= $juara ?></b>

</div>

<div class="alert alert-info">

Kategori :
<b>
<?= ($kategori=="") ? "Semua Kategori" : $kategori ?>
</b>

</div>  

<div class="table-responsive">

<table class="table table-dark table-hover table-custom align-middle">

<thead>

<tr>
<th>Ranking</th>
<th>Foto</th>
<th>Nama Atlet</th>
<th>Kategori</th>
<th>Nilai TOPSIS</th>
<th>Status</th>
</tr>

</thead>

<tbody>

<?php
$no = 1;

foreach($ranking as $r){

$status = ($no <= 10) ? "Lolos" : "Cadangan";
?>

<tr>

<td>
<?php
if($no==1){
    echo "🥇";
}elseif($no==2){
    echo "🥈";
}elseif($no==3){
    echo "🥉";
}else{
    echo $no;
}
?>
</td>

<td>
<img src="assets/upload/<?= $r['foto']; ?>"
class="foto">
</td>

<td>
<?= $r['nama']; ?>
</td>

<td>
<?= $r['kategori']; ?>
</td>

<td>
<?= round($r['nilai'],4); ?>
</td>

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

</div>

</div>

</body>
</html>