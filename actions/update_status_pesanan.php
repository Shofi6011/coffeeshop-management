<?php
include '../config/database.php';

$id_transaksi = $_POST['id_transaksi'];
$status_pesanan = $_POST['status_pesanan'];

$sql = "UPDATE transaksi SET status_pesanan = ? WHERE id_transaksi = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $status_pesanan, $id_transaksi);

if ($stmt->execute()) {
    header("Location: ../pages/pesanan.php?status=updated");
} else {
    header("Location: ../pages/pesanan.php?status=error");
}
$stmt->close();
$conn->close();
?>