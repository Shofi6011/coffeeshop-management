<?php
include '../config/database.php';

$id_user = $_GET['id'];

// Cek jangan hapus diri sendiri
if ($id_user == $_SESSION['id_user']) {
    header("Location: ../pages/users.php?status=self_delete");
    exit;
}

$sql = "DELETE FROM users WHERE id_user = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_user);

if ($stmt->execute()) {
    header("Location: ../pages/users.php?status=deleted");
} else {
    header("Location: ../pages/users.php?status=error");
}
$stmt->close();
$conn->close();
?>