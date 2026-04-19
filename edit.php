<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$id = $_SESSION['user'];
$msg = "";

$stmt = $conn->prepare("SELECT * FROM users WHERE id = :id");
$stmt->bindParam(':id', $id);
$stmt->execute();

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$user){
    echo "User tidak ditemukan!";
    exit();
}

if(isset($_POST['update'])){
    $username = $_POST['username'];

    $stmt = $conn->prepare("UPDATE users SET username = :u WHERE id = :id");
    $stmt->bindParam(':u', $username);
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    $msg = "Profil berhasil diupdate!";
    $user['username'] = $username;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Profil</title>
<?php include 'style.php'; ?>
</head>
<body>

<div class="container">

<h2>Ubah Profil</h2>

<?php if($msg): ?>
<div class="success"><?= $msg ?></div>
<?php endif; ?>

<p style="text-align:center; font-size:14px; color:#555;">
Username saat ini: <b><?= $user['username']; ?></b>
</p>

<form method="POST">

<input type="text" 
name="username" 
value="<?= $user['username']; ?>" 
placeholder="Username baru" 
required>

<button name="update">Update</button>

</form>

<div class="link">
<a href="dashboard.php">Kembali</a>
</div>

</div>

</body>
</html>