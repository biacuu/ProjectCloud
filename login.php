<?php
session_start();
if (isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>
<style>
    * {
        box-sizing: border-box;
        font-family: 'Poppins', sans-serif;
    }

    body {
        background-color: #1f2a38; /* gelap elegan */
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }

    .login-box {
        background: #2c3e50; /* box gelap profesional */
        border-radius: 12px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
        width: 380px;
        padding: 45px 40px;
        text-align: center;
        transition: all 0.3s ease;
        color: #ecf0f1;
    }

    .login-box:hover {
        box-shadow: 0 12px 35px rgba(0, 0, 0, 0.35);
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
        transition: 0.25s;
        background-color: #34495e;
        color: #ecf0f1;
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
<!-- ✅ reCAPTCHA script -->
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>
<body>
    <div class="login-box">
        <h2>Masuk ke Akun</h2>
        <form action="" method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <div class="g-recaptcha" data-sitekey="6LecbAQsAAAAAEMSIJDJqhqbvmkxxBLdHsyotHQl"></div>
            <button type="submit" name="login">Login</button>
        </form>
        <a href="register.php">Belum punya akun? Daftar sekarang</a>
        <div class="footer">© 2025 Sistem Login Aman</div>
    </div>
</body>
</html>

<?php
include "db_connect.php";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $captcha  = $_POST['g-recaptcha-response'];

    if (!$captcha) {
        echo "<script>alert('Silakan centang reCAPTCHA terlebih dahulu!');</script>";
        exit();
    }

    // ✅ Verifikasi ke server Google
    $secretKey = "6LecbAQsAAAAAHSqvXcah-5ZYNRtAWvw3Zl7OfhW";
    $verify = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret={$secretKey}&response={$captcha}");
    $response = json_decode($verify);

    if (!$response->success) {
        echo "<script>alert('Verifikasi reCAPTCHA gagal!');</script>";
        exit();
    }

    // ✅ Jika reCAPTCHA valid, lanjut login
    $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['username'] = $row['username'];
            header("Location: dashboard.php");
            exit();
        } else {
            echo "<script>alert('Password salah!');</script>";
        }
    } else {
        echo "<script>alert('Username tidak ditemukan!');</script>";
    }
}
?>
