<?php
include '../config/database.php';

$nama_menu = $_POST['nama_menu'];
$kategori = $_POST['kategori'] ?? 'Minuman';
$harga_jual = $_POST['harga_jual'];
$deskripsi = $_POST['deskripsi'] ?? '';
$status_tersedia = $_POST['status_tersedia'] ?? 'tersedia';

// Upload foto
$foto_menu = '';
if (isset($_FILES['foto_menu']) && $_FILES['foto_menu']['error'] === 0) {
    $target_dir = "../uploads/";
    if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
    $foto_menu = time() . '_' . basename($_FILES['foto_menu']['name']);
    move_uploaded_file($_FILES['foto_menu']['tmp_name'], $target_dir . $foto_menu);
}

$sql = "INSERT INTO menu (nama_menu, kategori, harga_jual, deskripsi, foto_menu, status_tersedia) 
        VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssdsss", $nama_menu, $kategori, $harga_jual, $deskripsi, $foto_menu, $status_tersedia);

if ($stmt->execute()) {
    header("Location: ../pages/menu.php?status=success");
} else {
    header("Location: ../pages/menu.php?status=error");
}
$stmt->close();
$conn->close();
?>