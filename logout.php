<?php
session_start();
session_destroy();
?>

<!DOCTYPE html>
<html>
<head>
<title>Logout</title>
<?php include 'style.php'; ?>
</head>
<body>

<div class="container">

<h2>Logout</h2>

<div class="success">Kamu berhasil logout</div>

<div class="btn-group"  style="margin-bottom:12px;">

<form action="login.php"  style="margin-bottom:12px;">
<button>Kembali ke Login</button>
</form>

<form action="register.php">
<button>Daftar Akun Baru</button>
</form>

</div>

</div>

</body>
</html>