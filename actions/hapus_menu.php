<?php
include '../config/database.php';

$id_menu = $_GET['id'];

$sql = "DELETE FROM menu WHERE id_menu = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_menu);

if ($stmt->execute()) {
    header("Location: ../pages/menu.php?status=deleted");
} else {
    header("Location: ../pages/menu.php?status=error");
}
$stmt->close();
$conn->close();
?>