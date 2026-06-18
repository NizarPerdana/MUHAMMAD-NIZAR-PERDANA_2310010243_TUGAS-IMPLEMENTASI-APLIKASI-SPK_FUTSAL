<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location:index.php");
    exit;
}

if($_SESSION['role'] != 'admin'){
    header("Location:index.php");
    exit;
}

include 'config/koneksi.php';

/*
=========================
TOTAL ATLET
=========================
*/

$totalAtlet = mysqli_num_rows(
mysqli_query($koneksi,"
SELECT * FROM atlet
")
);

/*
=========================
TOTAL ADMIN
=========================
*/

$totalAdmin = mysqli_num_rows(
    mysqli_query($koneksi,"
    SELECT * FROM users
    WHERE role='admin'
    ")
);

/*
=========================
TOTAL PELATIH
=========================
*/

$totalPelatih = mysqli_num_rows(
    mysqli_query($koneksi,"
    SELECT * FROM users
    WHERE role='pelatih'
    ")
);

/*
=========================
AMBIL DATA ATLET
=========================
*/

$data = mysqli_query($koneksi,"
SELECT * FROM atlet
WHERE c1_fisik > 0
AND c2_skill > 0
AND c3_taktik > 0
AND c4_mental > 0
");

/*
=========================
DATA ATLET BELUM DINILAI
=========================
*/

$belumDinilai = mysqli_num_rows(
    mysqli_query($koneksi,"
    SELECT * FROM atlet
    WHERE c1_fisik=0
    OR c2_skill=0
    OR c3_taktik=0
    OR c4_mental=0
    ")
);

$atlet = [];

while($row = mysqli_fetch_assoc($data)){
    $atlet[] = $row;
}

$ranking = [];

if(count($atlet) > 0){

    $p1=0;$p2=0;$p3=0;$p4=0;

    foreach($atlet as $a){

        $p1 += pow($a['c1_fisik'],2);
        $p2 += pow($a['c2_skill'],2);
        $p3 += pow($a['c3_taktik'],2);
        $p4 += pow($a['c4_mental'],2);

    }

    $p1 = sqrt($p1);
    $p2 = sqrt($p2);
    $p3 = sqrt($p3);
    $p4 = sqrt($p4);

    $hasil = [];

    foreach($atlet as $a){

        $y1 = ($a['c1_fisik']/$p1)*0.30;
        $y2 = ($a['c2_skill']/$p2)*0.30;
        $y3 = ($a['c3_taktik']/$p3)*0.20;
        $y4 = ($a['c4_mental']/$p4)*0.20;

        $hasil[] = [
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
    }

    usort($ranking,function($a,$b){
        return $b['nilai'] <=> $a['nilai'];
    });

}

$totalLolos = min(10,count($ranking));
$totalCadangan = count($ranking)-$totalLolos;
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

$totalUser = mysqli_num_rows(
mysqli_query($koneksi,"
SELECT * FROM users
")
);

$atletTerbaik = "-";

if(count($ranking)>0){
    $atletTerbaik = $ranking[0]['nama'];
}

$persenLolos = 0;

if($totalAtlet > 0){
    $persenLolos = round(($totalLolos / $totalAtlet) * 100);
}

?>


<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<title>Dashboard SPK Futsal</title>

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
    padding:20px;
    color:#22C55E;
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
    transition:.3s;
}

.card-box:hover{
    transform:translateY(-5px);
}

.card-icon{
    font-size:35px;
    color:#22C55E;
}

.table-custom{
    background:#1E293B;
    color:white;
}

.table-custom th{
    background:#22C55E;
    color:white;
}

.foto{
    width:45px;
    height:45px;
    border-radius:50%;
    object-fit:cover;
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

<h2 class="mb-4">
Dashboard Seleksi Atlet Futsal
</h2>

<div class="row">

<div class="col-md-3 mb-3">
<div class="card-box">
<i class="fas fa-users card-icon"></i>
<h6 class="mt-3">Total Atlet</h6>
<h2><?= $totalAtlet ?></h2>
</div>
</div>

<div class="col-md-3 mb-3">
<div class="card-box">
<i class="fas fa-user-shield card-icon"></i>
<h6 class="mt-3">Total Admin</h6>
<h2><?= $totalAdmin ?></h2>
</div>
</div>

<div class="col-md-3 mb-3">
<div class="card-box">
<i class="fas fa-user-tie card-icon"></i>
<h6 class="mt-3">Total Pelatih</h6>
<h2><?= $totalPelatih ?></h2>
</div>
</div>

<div class="col-md-3 mb-3">
<div class="card-box">
<i class="fas fa-check-circle card-icon"></i>
<h6 class="mt-3">Atlet Lolos</h6>
<h2><?= $totalLolos ?></h2>
</div>
</div>

<div class="col-md-3 mb-3">
<div class="card-box">
<i class="fas fa-user-clock card-icon"></i>
<h6 class="mt-3">Cadangan</h6>
<h2><?= $totalCadangan ?></h2>
</div>
</div>

<div class="col-md-3 mb-3">
<div class="card-box">
<i class="fas fa-user-clock card-icon"></i>
<h6>Belum Dinilai</h6>
<h2><?= $belumDinilai ?></h2>
</div>
</div>

<div class="col-md-3 mb-3">
<div class="card-box">
<i class="fas fa-child card-icon"></i>
<h6>Atlet U17</h6>
<h2><?= $totalU17 ?></h2>
</div>
</div>

<div class="col-md-3 mb-3">
<div class="card-box">
<i class="fas fa-running card-icon"></i>
<h6>Atlet U23</h6>
<h2><?= $totalU23 ?></h2>
</div>
</div>

<div class="col-md-3 mb-3">
<div class="card-box">
<i class="fas fa-user card-icon"></i>
<h6>Atlet Senior</h6>
<h2><?= $totalSenior ?></h2>
</div>
</div>

<div class="col-md-3 mb-3">
<div class="card-box">
<i class="fas fa-users-cog card-icon"></i>
<h6>Total User</h6>
<h2><?= $totalUser ?></h2>
</div>
</div>

<div class="col-md-3 mb-3">
<div class="card-box">
<i class="fas fa-chart-line card-icon"></i>
<h6>Persentase Lolos</h6>
<h2><?= $persenLolos ?>%</h2>
</div>
</div>

<div class="col-md-3 mb-3">
<div class="card-box">
<i class="fas fa-crown card-icon"></i>
<h6 class="mt-3">Atlet Terbaik</h6>
<h4><?= $atletTerbaik ?></h4>
</div>
</div>

</div>

<div class="card-box mt-4">

<h4 class="mb-3">
🏆 Top Ranking Atlet
</h4>

<table class="table table-custom table-bordered">

<thead>
<tr>
<th>Rank</th>
<th>Foto</th>
<th>Nama Atlet</th>
<th>Kategori</th>
<th>Nilai TOPSIS</th>
</tr>
</thead>

<tbody>

<?php
$no = 1;

foreach(array_slice($ranking,0,10) as $r){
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

<td><?= $r['nama']; ?></td>

<td><?= $r['kategori']; ?></td>

<td><?= round($r['nilai'],4); ?></td>

</tr>

<?php
$no++;
}
?>

</tbody>

</table>
</div>

</div>

</body>
</html>