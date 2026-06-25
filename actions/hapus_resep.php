<?php
include '../config/database.php';

$id_resep = $_GET['id'];

$sql = "DELETE FROM resep WHERE id_resep = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_resep);

if ($stmt->execute()) {
    header("Location: ../pages/resep.php?status=deleted");
} else {
    header("Location: ../pages/resep.php?status=error");
}
$stmt->close();
$conn->close();
?>