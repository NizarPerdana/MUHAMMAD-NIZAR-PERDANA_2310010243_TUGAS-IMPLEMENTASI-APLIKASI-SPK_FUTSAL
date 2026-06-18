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

if(isset($_POST['simpan'])){

    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $password = md5($_POST['password']);
    $role = $_POST['role'];

    mysqli_query($koneksi,"
    INSERT INTO users
    (nama,username,password,role)
    VALUES
    ('$nama','$username','$password','$role')
    ");

    header("Location:users.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<title>Tambah User</title>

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

<h2>Tambah User</h2>

<form method="POST">

<div class="mb-3">
<label>Nama</label>
<input type="text" name="nama" class="form-control" required>
</div>

<div class="mb-3">
<label>Username</label>
<input type="text" name="username" class="form-control" required>
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" name="password" class="form-control" required>
</div>

<div class="mb-3">
<label>Role</label>
<select name="role" class="form-control">

<option value="admin">
Admin
</option>

<option value="pelatih">
Pelatih
</option>

<option value="atlet">
Atlet
</option>

</select>
</div>

<button type="submit"
name="simpan"
class="btn btn-success">
Simpan
</button>

<a href="users.php"
class="btn btn-secondary">
Kembali
</a>

</form>

</div>

</div>

</body>
</html>