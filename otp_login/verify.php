<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($_POST['otp'] == $_SESSION['otp']) {
        echo "🎉 Login berhasil! Selamat datang, " . htmlspecialchars($_SESSION['user'] ?? 'User');
    } else {
        echo "❌ OTP salah!";
    }
}
?>

<form method="POST">
  <input type="text" name="otp" placeholder="Masukkan OTP" required>
  <button type="submit">Verifikasi</button>
</form>
