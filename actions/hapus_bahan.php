<?php
include '../config/database.php';

$id_bahan = $_GET['id'];

$sql = "DELETE FROM bahan_baku WHERE id_bahan = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_bahan);

if ($stmt->execute()) {
    header("Location: ../pages/bahan_baku.php?status=deleted");
} else {
    header("Location: ../pages/bahan_baku.php?status=error");
}
$stmt->close();
$conn->close();
?>