<?php
session_start();

// Token & Chat ID bot Telegram kamu
$botToken = "8232467307:AAGOECXh9XCWSkN97U9KGDIfBQTBsHSeixM";
$chatID   = "7231454304"; // chat_id kamu

// Simulasi cek login (ubah sesuai database nanti)
if ($_POST['username'] === "admin" && $_POST['password'] === "12345") {

    // Generate OTP
    $otp = rand(100000, 999999);
    $_SESSION['otp'] = $otp;

    // Kirim OTP ke Telegram
    $message = "🔐 Kode OTP Login kamu: $otp";
    $url = "https://api.telegram.org/bot$botToken/sendMessage?chat_id=$chatID&text=" . urlencode($message);
    file_get_contents($url);

    echo "✅ OTP sudah dikirim ke Telegram.<br>";
    echo "<a href='verify.php'>Klik di sini untuk verifikasi OTP</a>";

} else {
    echo "❌ Login gagal! Username/Password salah.";
}
