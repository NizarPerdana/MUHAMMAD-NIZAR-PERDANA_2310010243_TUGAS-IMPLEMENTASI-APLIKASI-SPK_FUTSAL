<?php
session_start();
include 'config/koneksi.php';

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query(
        $koneksi,
        "SELECT * FROM users
        WHERE username='$username'
        AND password='$password'"
    );

    if(mysqli_num_rows($query) > 0){

        $data = mysqli_fetch_assoc($query);

        $_SESSION['login'] = true;
        $_SESSION['id_user'] = $data['id_user'];
        $_SESSION['nama'] = $data['nama'];
        $_SESSION['role'] = $data['role'];

        if($data['role'] == 'admin'){
            header("Location: dashboard.php");
        }

        elseif($data['role'] == 'pelatih'){
            header("Location: dashboard_pelatih.php");
        }

        elseif($data['role'] == 'atlet'){
            header("Location: dashboard_atlet.php");
        }

        exit;

    }else{
        $error = "Username atau Password Salah!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Login SPK Futsal</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#0F172A;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.card{
    width:420px;
    background:#1E293B;
    color:white;
    border:none;
    border-radius:20px;
}

.btn-login{
    background:#00D26A;
    color:white;
}

.btn-login:hover{
    background:#00b85c;
}

</style>

</head>

<body>

<div class="card p-4">

<h2 class="text-center mb-4">
⚽ SPK FUTSAL
</h2>

<?php if(isset($error)){ ?>

<div class="alert alert-danger">
<?= $error ?>
</div>

<?php } ?>

<form method="POST">

<div class="mb-3">
<label>Username</label>
<input type="text"
name="username"
class="form-control"
required>
</div>

<div class="mb-3">
<label>Password</label>
<input type="password"
name="password"
class="form-control"
required>
</div>

<button
type="submit"
name="login"
class="btn btn-login w-100">
Masuk
</button>

</form>

<hr>

<div class="text-center">

Belum punya akun?

<br><br>

<a href="register_atlet.php"
class="btn btn-outline-light">
Daftar Sebagai Atlet
</a>

</div>

</div>

</body>
</html>