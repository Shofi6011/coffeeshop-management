<?php
include '../config/database.php';

$kode_bahan = $_POST['kode_bahan'];
$nama_bahan = $_POST['nama_bahan'];
$stok = $_POST['stok'] ?? 0;
$satuan = $_POST['satuan'];
$stok_minimum = $_POST['stok_minimum'] ?? 0;
$harga_beli = $_POST['harga_beli'] ?? 0;

$sql = "INSERT INTO bahan_baku (kode_bahan, nama_bahan, stok, satuan, stok_minimum, harga_beli) 
        VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssdssd", $kode_bahan, $nama_bahan, $stok, $satuan, $stok_minimum, $harga_beli);

if ($stmt->execute()) {
    header("Location: ../pages/bahan_baku.php?status=success");
} else {
    header("Location: ../pages/bahan_baku.php?status=error");
}
$stmt->close();
$conn->close();
?>