<?php
include 'config/koneksi.php';

if(isset($_POST['daftar'])){

    $nama      = $_POST['nama'];
    $umur      = $_POST['umur'];
    $alamat    = $_POST['alamat'];
    $no_hp     = $_POST['no_hp'];
    $posisi    = $_POST['posisi'];

    if($umur <= 17){
    $kategori_umur = "U17";
    }
    elseif($umur <= 23){
        $kategori_umur = "U23";
    }
    else{
        $kategori_umur = "Senior";
    }

    $username  = $_POST['username'];
    $password  = $_POST['password'];

    $foto = $_FILES['foto']['name'];
    $tmp  = $_FILES['foto']['tmp_name'];

    move_uploaded_file(
        $tmp,
        "assets/upload/".$foto
    );
    
        // CEK USERNAME
    $cekUser = mysqli_query($koneksi,"
    SELECT * FROM users
    WHERE username='$username'
    ");

    if(mysqli_num_rows($cekUser) > 0){

        echo "
        <script>
        alert('Username sudah digunakan!');
        window.history.back();
        </script>
        ";  

        exit;
    }

    // CEK NAMA + NO HP
    $cekAtlet = mysqli_query($koneksi,"
    SELECT * FROM atlet
    WHERE nama_atlet='$nama'
    AND no_hp='$no_hp'
    ");

    if(mysqli_num_rows($cekAtlet) > 0){

        echo "
        <script>
        alert('Data atlet sudah terdaftar!');
        window.history.back();
        </script>
        ";

        exit;
    }

    mysqli_query($koneksi,"
    INSERT INTO users
    (
        nama,
        username,
        password,
        role
    )
    VALUES
    (
        '$nama',
        '$username',
        '$password',
        'atlet'
    )
    ");

    $id_user = mysqli_insert_id($koneksi);

    mysqli_query($koneksi,"
    INSERT INTO atlet
    (
        id_user,
        nama_atlet,
        umur,
        kategori_umur,
        alamat,
        no_hp,
        posisi,
        foto,
        tanggal_daftar,
        c1_fisik,
        c2_skill,
        c3_taktik,
        c4_mental
    )
    VALUES
    (
        '$id_user',
        '$nama',
        '$umur',
        '$kategori_umur',
        '$alamat',
        '$no_hp',
        '$posisi',
        '$foto',
        CURDATE(),
        0,
        0,
        0,
        0
    )
    ");

    echo "
    <script>
    alert('Registrasi Berhasil');
    window.location='index.php';
    </script>
    ";
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Registrasi Atlet</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#0F172A;
    color:white;
}

h1,h2,h3,h4,h5,h6,label,p{
    color:white;
}

.card{
    background:#1E293B;
    border:none;
    border-radius:20px;
}

</style>

</head>

<body>

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-7">

<div class="card p-4">

<h2 class="mb-4">
Registrasi Atlet
</h2>

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">
<label>Nama Lengkap</label>
<input type="text" name="nama" class="form-control" required>
</div>

<div class="mb-3">
<label>Umur</label>
<input type="number" name="umur" class="form-control" required>
</div>

<div class="mb-3">
<label>Alamat</label>
<textarea name="alamat" class="form-control"></textarea>
</div>

<div class="mb-3">
<label>No HP</label>
<input type="text" name="no_hp" class="form-control">
</div>

<div class="mb-3">
<label>Posisi</label>
<select name="posisi" class="form-control">

<option>Pivot</option>
<option>Flank</option>
<option>Anchor</option>
<option>Kiper</option>

</select>
</div>

<div class="mb-3">
<label>Foto</label>
<input type="file" name="foto" class="form-control">
</div>

<hr>

<div class="mb-3">
<label>Username</label>
<input type="text" name="username" class="form-control" required>
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" name="password" class="form-control" required>
</div>

<button
type="submit"
name="daftar"
class="btn btn-success w-100">
Daftar Atlet
</button>

</form>

</div>

</div>

</div>

</div>

</body>
</html>