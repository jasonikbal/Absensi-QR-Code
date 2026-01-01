<?php
// login.php – Halaman login untuk Dosen
session_start();

// Password default: admin
// Anda bisa mengubahnya di sini
$correct_password = 'admin';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';

    if ($password === $correct_password) {
        $_SESSION['is_logged_in'] = true;
        header('Location: admin.php');
        exit;
    } else {
        $error = 'Password salah! Silakan coba lagi.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Dosen - QR Attendance</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container" style="max-width: 400px;">
        <h1 style="text-align: center;">🔐 Login Dosen</h1>
        <p style="text-align: center; color: rgba(255,255,255,0.5); margin-bottom: 20px;">Masukkan password untuk
            melanjutkan</p>

        <?php if ($error): ?>
            <p class="error" style="text-align: center; margin-bottom: 15px;"><?php echo $error; ?></p>
        <?php endif; ?>

        <form method="POST">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required autofocus placeholder="Masukkan password...">
            <button type="submit" class="btn-primary">Masuk ke Panel Dosen</button>
        </form>

        <p style="text-align: center; margin-top: 20px;">
            <a href="index.php" style="color: rgba(255,255,255,0.5); text-decoration: none; font-size: 0.8rem;">&larr;
                Kembali ke Dashboard</a>
        </p>
    </div>
</body>

</html>