<?php
include '../config/database.php';

$username = $_POST['username'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$nama_user = $_POST['nama_user'];
$role = $_POST['role'];

// Cek username sudah ada
$check = $conn->query("SELECT * FROM users WHERE username = '$username'");
if ($check->num_rows > 0) {
    header("Location: ../pages/users.php?status=duplicate");
    exit;
}

$sql = "INSERT INTO users (username, password, nama_user, role) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssss", $username, $password, $nama_user, $role);

if ($stmt->execute()) {
    header("Location: ../pages/users.php?status=success");
} else {
    header("Location: ../pages/users.php?status=error");
}
$stmt->close();
$conn->close();
?>