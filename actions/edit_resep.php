<?php
include '../config/database.php';

$id_resep = $_POST['id_resep'];
$id_menu = $_POST['id_menu'];
$id_bahan = $_POST['id_bahan'];
$jumlah = $_POST['jumlah'];

$sql = "UPDATE resep SET id_menu=?, id_bahan=?, jumlah=? WHERE id_resep=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iidi", $id_menu, $id_bahan, $jumlah, $id_resep);

if ($stmt->execute()) {
    header("Location: ../pages/resep.php?status=updated");
} else {
    header("Location: ../pages/resep.php?status=error");
}
$stmt->close();
$conn->close();
?>