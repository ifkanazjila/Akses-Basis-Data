<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<?php include 'style.php'; ?>
</head>
<body>

<div class="container">
<h2>Dashboard</h2>

<div class="success">Login berhasil!</div>

<div style="margin-top:20px;">

<form action="edit.php" style="margin-bottom:12px;">
<button>Ubah Profil</button>
</form>

<form action="delete.php" style="margin-bottom:12px;">
<button>Hapus Akun</button>
</form>

<form action="logout.php">
<button>Logout</button>
</form>

</div>

</div>

</body>
</html>