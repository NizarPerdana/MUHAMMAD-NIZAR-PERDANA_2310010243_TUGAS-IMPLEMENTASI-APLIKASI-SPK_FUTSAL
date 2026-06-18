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

$data = mysqli_query($koneksi,"
SELECT * FROM users
ORDER BY id_user ASC
");
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<title>Kelola User</title>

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
Kelola User
</h2>

<a href="dashboard.php"
class="btn btn-primary mb-3">
Kembali Dashboard
</a>

<a href="tambah_user.php"
class="btn btn-success mb-3">
+ Tambah User
</a>

<table class="table table-dark table-bordered">

<tr>
<th>ID</th>
<th>Nama</th>
<th>Username</th>
<th>Role</th>
<th>Aksi</th>
</tr>

<?php while($u=mysqli_fetch_assoc($data)){ ?>

<tr>

<td><?= $u['id_user'] ?></td>

<td><?= $u['nama'] ?></td>

<td><?= $u['username'] ?></td>

<td><?= ucfirst($u['role']) ?></td>

<td>

<a href="edit_user.php?id=<?= $u['id_user'] ?>"
class="btn btn-warning btn-sm">
Edit
</a>

<a href="hapus_user.php?id=<?= $u['id_user'] ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Hapus user ini?')">
Hapus
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>