<?php
include 'config/database.php';

$username = 'admin';
$password_input = 'admin123';

echo "<h2>🔍 TEST LOGIN</h2>";

// Ambil data dari database
$sql = "SELECT * FROM users WHERE username = '$username'";
$result = $conn->query($sql);

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    $hash = $user['password'];

    echo "Username: <strong>$username</strong><br>";
    echo "Password input: <strong>$password_input</strong><br>";
    echo "Hash di database: <code>" . htmlspecialchars($hash) . "</code><br><br>";

    // Test password_verify
    if (password_verify($password_input, $hash)) {
        echo "✅ <span style='color:green;font-size:24px;'>PASSWORD COCOK!</span>";
    } else {
        echo "❌ <span style='color:red;font-size:24px;'>PASSWORD TIDAK COCOK!</span>";
        echo "<br><br>";
        echo "💡 <strong>Solusi:</strong> Reset password pake plain text dulu.";
    }
} else {
    echo "❌ User '$username' tidak ditemukan!";
}

$conn->close();
?>