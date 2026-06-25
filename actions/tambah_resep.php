<?php
include '../config/database.php';

$id_menu = $_POST['id_menu'];
$id_bahan = $_POST['id_bahan'];
$jumlah = $_POST['jumlah'];

// Cek apakah sudah ada resep untuk menu dan bahan yang sama
$check = $conn->query("SELECT * FROM resep WHERE id_menu = $id_menu AND id_bahan = $id_bahan");
if ($check->num_rows > 0) {
    header("Location: ../pages/resep.php?status=duplicate");
    exit;
}

$sql = "INSERT INTO resep (id_menu, id_bahan, jumlah) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iid", $id_menu, $id_bahan, $jumlah);

if ($stmt->execute()) {
    header("Location: ../pages/resep.php?status=success");
} else {
    header("Location: ../pages/resep.php?status=error");
}
$stmt->close();
$conn->close();
?>