<?php
include '../config/database.php';

$id = $_GET['id'];
$sql = "SELECT * FROM users WHERE id_user = $id";
$result = $conn->query($sql);
$data = $result->fetch_assoc();

header('Content-Type: application/json');
echo json_encode($data);
?>