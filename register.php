<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Daftar Akun</title>
<style>
    * {
        box-sizing: border-box;
        font-family: 'Poppins', sans-serif;
    }

    body {
        background-color: #1f2a38;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }

    .register-box {
        background: #2c3e50;
        border-radius: 12px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.3);
        width: 380px;
        padding: 45px 40px;
        text-align: center;
        color: #ecf0f1;
        transition: all 0.3s ease;
    }

    .register-box:hover {
        box-shadow: 0 12px 35px rgba(0,0,0,0.35);
        transform: translateY(-2px);
    }

    h2 {
        margin-bottom: 25px;
        color: #ecf0f1;
        font-weight: 600;
        font-size: 24px;
    }

    input {
        width: 100%;
        padding: 12px 14px;
        margin: 10px 0;
        border: 1px solid #4d5d6e;
        border-radius: 8px;
        outline: none;
        font-size: 14px;
        background-color: #34495e;
        color: #ecf0f1;
        transition: 0.25s;
    }

    input::placeholder {
        color: #bdc3c7;
    }

    input:focus {
        background-color: #3b4b5c;
        border-color: #3498db;
        box-shadow: 0 0 5px rgba(52, 152, 219, 0.4);
    }

    .g-recaptcha {
        margin: 20px 0;
        display: flex;
        justify-content: center;
    }

    button {
        width: 100%;
        padding: 12px;
        background: #3498db;
        border: none;
        color: white;
        border-radius: 8px;
        font-size: 16px;
        font-weight: 500;
        cursor: pointer;
        transition: background 0.3s, transform 0.1s;
    }

    button:hover {
        background: #2980b9;
    }

    button:active {
        transform: scale(0.98);
    }

    a {
        display: block;
        margin-top: 15px;
        font-size: 14px;
        color: #3498db;
        text-decoration: none;
        transition: color 0.3s;
    }

    a:hover {
        color: #2980b9;
    }

    .footer {
        margin-top: 30px;
        font-size: 12px;
        color: #95a5a6;
    }
</style>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>
<body>
<div class="register-box">
    <h2>Buat Akun Baru</h2>
    <form action="" method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="password" name="confirm" placeholder="Konfirmasi Password" required>
        <div class="g-recaptcha" data-sitekey="6LecbAQsAAAAAEMSIJDJqhqbvmkxxBLdHsyotHQl"></div>
        <button type="submit" name="register">Daftar</button>
    </form>
    <a href="login.php">Sudah punya akun? Login</a>
    <div class="footer">© 2025 Sistem Registrasi Aman</div>
</div>
</body>
</html>

<?php
include "db_connect.php";

if (isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm'];
    $captcha  = $_POST['g-recaptcha-response'];

    if (!$captcha) {
        echo "<script>alert('Silakan centang reCAPTCHA terlebih dahulu!');</script>";
        exit();
    }

    $secretKey = "6LecbAQsAAAAAHSqvXcah-5ZYNRtAWvw3Zl7OfhW";
    $verify = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret={$secretKey}&response={$captcha}");
    $response = json_decode($verify);

    if (!$response->success) {
        echo "<script>alert('Verifikasi reCAPTCHA gagal!');</script>";
        exit();
    }

    if ($password !== $confirm) {
        echo "<script>alert('Konfirmasi password tidak cocok!');</script>";
        exit();
    }

    $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "<script>alert('Username sudah terdaftar!');</script>";
        exit();
    }

    $hashed = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $username, $hashed);

    if ($stmt->execute()) {
        echo "<script>alert('Pendaftaran berhasil! Silakan login.'); window.location='login.php';</script>";
    } else {
        echo "<script>alert('Terjadi kesalahan!');</script>";
    }
}
?>
