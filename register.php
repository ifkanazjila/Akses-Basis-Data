<?php
include 'koneksi.php';

if(isset($_POST['register'])) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (:u, :p)");
    $stmt->bindParam(':u', $username);
    $stmt->bindParam(':p', $password);

    if($stmt->execute()) {
        header("Location: login.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<?php include 'style.php'; ?>
</head>
<body>
<div class="container">
<h2>Register</h2>
<form method="POST">
<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit" name="register">Register</button>
</form>
<div class="link">
<a href="login.php">Sudah punya akun? Login</a>
</div>

</div>
</body>
</html>