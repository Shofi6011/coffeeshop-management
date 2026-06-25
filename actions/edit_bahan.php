<?php
include '../config/database.php';

$id_bahan = $_POST['id_bahan'];
$kode_bahan = $_POST['kode_bahan'];
$nama_bahan = $_POST['nama_bahan'];
$stok = $_POST['stok'] ?? 0;
$satuan = $_POST['satuan'];
$stok_minimum = $_POST['stok_minimum'] ?? 0;
$harga_beli = $_POST['harga_beli'] ?? 0;

$sql = "UPDATE bahan_baku SET kode_bahan=?, nama_bahan=?, stok=?, satuan=?, stok_minimum=?, harga_beli=? WHERE id_bahan=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssdssdi", $kode_bahan, $nama_bahan, $stok, $satuan, $stok_minimum, $harga_beli, $id_bahan);

if ($stmt->execute()) {
    header("Location: ../pages/bahan_baku.php?status=updated");
} else {
    header("Location: ../pages/bahan_baku.php?status=error");
}
$stmt->close();
$conn->close();
?>