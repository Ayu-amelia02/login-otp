<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login dengan OTP Telegram</title>
  <style>
    body {display:flex;justify-content:center;align-items:center;height:100vh;background:linear-gradient(135deg,#6a11cb,#2575fc);font-family:Poppins}
    .box {background:#fff;padding:30px;border-radius:15px;box-shadow:0 8px 25px rgba(0,0,0,.2);width:300px;text-align:center}
    input,button {width:100%;padding:12px;margin:10px 0;border-radius:8px;border:1px solid #ccc;font-size:14px}
    button {background:linear-gradient(135deg,#6a11cb,#2575fc);color:white;border:none;cursor:pointer}
  </style>
</head>
<body>
  <div class="box">
    <h2>Login</h2>
    <form action="send_otp.php" method="POST">
      <input type="text" name="username" placeholder="Username" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Login</button>
    </form>
  </div>
</body>
</html>
