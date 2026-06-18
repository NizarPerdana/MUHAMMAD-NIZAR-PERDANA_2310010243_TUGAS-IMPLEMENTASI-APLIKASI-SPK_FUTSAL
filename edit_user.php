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

$id = $_GET['id'];

$data = mysqli_query($koneksi,"
SELECT * FROM users
WHERE id_user='$id'
");

$user = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $role = $_POST['role'];

    mysqli_query($koneksi,"
    UPDATE users SET
    nama='$nama',
    username='$username',
    role='$role'
    WHERE id_user='$id'
    ");

    header("Location:users.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<title>Edit User</title>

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

<h2>Edit User</h2>

<form method="POST">

<div class="mb-3">
<label>Nama</label>
<input
type="text"
name="nama"
class="form-control"
value="<?= $user['nama'] ?>"
required>
</div>

<div class="mb-3">
<label>Username</label>
<input
type="text"
name="username"
class="form-control"
value="<?= $user['username'] ?>"
required>
</div>

<div class="mb-3">
<label>Role</label>

<select name="role" class="form-control">

<option value="admin"
<?= ($user['role']=='admin')?'selected':'' ?>>
Admin
</option>

<option value="pelatih"
<?= ($user['role']=='pelatih')?'selected':'' ?>>
Pelatih
</option>

<option value="atlet"
<?= ($user['role']=='atlet')?'selected':'' ?>>
Atlet
</option>

</select>

</div>

<button
type="submit"
name="update"
class="btn btn-warning">
Update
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