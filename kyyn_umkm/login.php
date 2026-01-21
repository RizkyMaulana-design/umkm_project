<?php
session_start();
if (isset($_SESSION['role'])) {
    // Kalau sudah login, lempar sesuai role
    if ($_SESSION['role'] == 'admin') {
        header("Location: admin/index.php");
    } else {
        header("Location: index.php");
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Login - KYYN UMKM</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }

        .login-box {
            width: 100%;
            max-width: 400px;
            padding: 3rem;
            text-align: center;
        }

        input {
            width: 100%;
            padding: 15px;
            margin: 10px 0;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 30px;
            color: #fff;
            outline: none;
        }

        input::placeholder {
            color: #ddd;
        }
    </style>
</head>

<body>
    <div class="glass-container login-box">
        <h2>Login KYYN</h2>
        <p style="margin-bottom: 20px; color: #ccc;">Masuk untuk melanjutkan</p>

        <form action="auth.php" method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" class="btn-luxury" style="width:100%; margin-top: 20px;">Masuk Sekarang</button>
        </form>
        <p style="margin-top: 20px; font-size: 0.8rem;"><a href="index.php" style="color:var(--gold);">Kembali ke
                Beranda</a></p>
    </div>
</body>

</html>