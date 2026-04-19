<?php
session_start();
include 'koneksi.php';

$id = $_SESSION['user'];

$stmt = $conn->prepare("DELETE FROM users WHERE id = :id");
$stmt->bindParam(':id', $id);
$stmt->execute();

session_destroy();
header("Location: register.php");
?>