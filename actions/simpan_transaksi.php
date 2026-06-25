<?php
session_start();
include '../config/database.php';

$conn->begin_transaction();

try {
    $items = json_decode($_POST['items'], true);
    $total = $_POST['total'];
    $metode_pembayaran = $_POST['metode_pembayaran'];
    $id_user = $_SESSION['id_user'];
    
    $no_transaksi = 'TRX' . date('Ymd') . sprintf('%04d', rand(1, 9999));
    
    // 1. Insert transaksi
    $sql = "INSERT INTO transaksi (no_transaksi, id_user, tanggal, total_harga, metode_pembayaran, status_pesanan) 
            VALUES (?, ?, NOW(), ?, ?, 'menunggu')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sids", $no_transaksi, $id_user, $total, $metode_pembayaran);
    $stmt->execute();
    $id_transaksi = $conn->insert_id;
    
    // 2. Insert detail transaksi & kurangi stok
    foreach ($items as $item) {
        $subtotal = $item['harga'] * $item['qty'];
        
        // Insert detail
        $sql = "INSERT INTO detail_transaksi (id_transaksi, id_menu, jumlah, harga_satuan, subtotal) 
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iiidd", $id_transaksi, $item['id'], $item['qty'], $item['harga'], $subtotal);
        $stmt->execute();
        
        // KURANGI STOK BAHAN BAKU (MANUAL, KARENA TRIGGER GAK JALAN)
        // Ambil resep untuk menu ini
        $resep = $conn->query("SELECT id_bahan, jumlah FROM resep WHERE id_menu = " . $item['id']);
        while ($r = $resep->fetch_assoc()) {
            $jumlah_bahan = $r['jumlah'] * $item['qty'];
            $conn->query("UPDATE bahan_baku SET stok = stok - $jumlah_bahan WHERE id_bahan = " . $r['id_bahan']);
        }
    }
    
    $conn->commit();
    header("Location: ../pages/kasir.php?status=success");
    exit;
} catch (Exception $e) {
    $conn->rollback();
    header("Location: ../pages/kasir.php?status=error");
    exit;
}
$conn->close();
?>