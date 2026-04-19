<?php
session_start();
include 'koneksi.php';

$message = "";

if(isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = :u");
    $stmt->bindParam(':u', $username);
    $stmt->execute();

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user['id'];
        header("Location: dashboard.php");
        exit();
    } else {
        $message = "Login gagal!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<?php include 'style.php'; ?>
</head>
<body>

<div class="container">
<h2>Login</h2>

<?php if($message): ?><div class="error"><?= $message ?></div><?php endif; ?>

<form method="POST">
<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<button name="login">Login</button>
</form>

<div class="link">
<a href="register.php">Daftar</a>
</div>
</div>

</body>
</html>