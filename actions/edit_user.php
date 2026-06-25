<?php
include '../config/database.php';

$id_user = $_POST['id_user'];
$username = $_POST['username'];
$nama_user = $_POST['nama_user'];
$role = $_POST['role'];
$password = $_POST['password'] ?? '';

if (!empty($password)) {
    $password = password_hash($password, PASSWORD_DEFAULT);
    $sql = "UPDATE users SET username=?, password=?, nama_user=?, role=? WHERE id_user=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssi", $username, $password, $nama_user, $role, $id_user);
} else {
    $sql = "UPDATE users SET username=?, nama_user=?, role=? WHERE id_user=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $username, $nama_user, $role, $id_user);
}

if ($stmt->execute()) {
    header("Location: ../pages/users.php?status=updated");
} else {
    header("Location: ../pages/users.php?status=error");
}
$stmt->close();
$conn->close();
?>