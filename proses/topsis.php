<?php

include '../config/koneksi.php';

$data = mysqli_query($koneksi,"SELECT * FROM atlet");

$atlet = [];

while($row = mysqli_fetch_assoc($data)){
    $atlet[] = $row;
}

/*
=======================
1. PEMBAGI NORMALISASI
=======================
*/

$pembagi_c1 = 0;
$pembagi_c2 = 0;
$pembagi_c3 = 0;
$pembagi_c4 = 0;

foreach($atlet as $a){

    $pembagi_c1 += pow($a['c1_fisik'],2);
    $pembagi_c2 += pow($a['c2_skill'],2);
    $pembagi_c3 += pow($a['c3_taktik'],2);
    $pembagi_c4 += pow($a['c4_mental'],2);
}

$pembagi_c1 = sqrt($pembagi_c1);
$pembagi_c2 = sqrt($pembagi_c2);
$pembagi_c3 = sqrt($pembagi_c3);
$pembagi_c4 = sqrt($pembagi_c4);

/*
=======================
2. BOBOT
=======================
*/

$b1 = 0.30;
$b2 = 0.30;
$b3 = 0.20;
$b4 = 0.20;

$hasil = [];

/*
=======================
3. NORMALISASI + BOBOT
=======================
*/

foreach($atlet as $a){

    $y1 = ($a['c1_fisik'] / $pembagi_c1) * $b1;
    $y2 = ($a['c2_skill'] / $pembagi_c2) * $b2;
    $y3 = ($a['c3_taktik'] / $pembagi_c3) * $b3;
    $y4 = ($a['c4_mental'] / $pembagi_c4) * $b4;

    $hasil[] = [
        'id' => $a['id_atlet'],
        'nama' => $a['nama_atlet'],
        'y1' => $y1,
        'y2' => $y2,
        'y3' => $y3,
        'y4' => $y4
    ];
}

/*
=======================
4. SOLUSI IDEAL
=======================
*/

$aPlus1 = max(array_column($hasil,'y1'));
$aPlus2 = max(array_column($hasil,'y2'));
$aPlus3 = max(array_column($hasil,'y3'));
$aPlus4 = max(array_column($hasil,'y4'));

$aMin1 = min(array_column($hasil,'y1'));
$aMin2 = min(array_column($hasil,'y2'));
$aMin3 = min(array_column($hasil,'y3'));
$aMin4 = min(array_column($hasil,'y4'));

/*
=======================
5. JARAK DAN NILAI
=======================
*/

$ranking = [];

foreach($hasil as $h){

    $dPlus = sqrt(
        pow($h['y1']-$aPlus1,2)+
        pow($h['y2']-$aPlus2,2)+
        pow($h['y3']-$aPlus3,2)+
        pow($h['y4']-$aPlus4,2)
    );

    $dMin = sqrt(
        pow($h['y1']-$aMin1,2)+
        pow($h['y2']-$aMin2,2)+
        pow($h['y3']-$aMin3,2)+
        pow($h['y4']-$aMin4,2)
    );

    $nilai = $dMin / ($dPlus + $dMin);

    $ranking[] = [
        'id' => $h['id'],
        'nama' => $h['nama'],
        'nilai' => $nilai
    ];
}

/*
=======================
6. SORT RANKING
=======================
*/

usort($ranking,function($a,$b){
    return $b['nilai'] <=> $a['nilai'];
});

echo json_encode($ranking);