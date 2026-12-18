<?php
require_once 'session.php';
redirectIfLoggedIn();

$error = $_SESSION['error'] ?? '';
unset($_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; }
        body { background-color: #f4f4f5; display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px; }
        .card { background: #ffffff; padding: 32px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.06); width: 100%; max-width: 380px; }
        h2 { font-size: 22px; color: #18181b; margin-bottom: 6px; text-align: center; }
        .subtitle { font-size: 14px; color: #71717a; text-align: center; margin-bottom: 24px; }
        .form-group { margin-bottom: 16px; }
        label { display: block; font-size: 13px; color: #3f3f46; margin-bottom: 6px; font-weight: 500; }
        input { width: 100%; padding: 10px 12px; border: 1px solid #d4d4d8; border-radius: 6px; font-size: 14px; outline: none; transition: border-color 0.2s; }
        input:focus { border-color: #18181b; }
        button { width: 100%; padding: 11px; background-color: #18181b; color: #ffffff; border: none; border-radius: 6px; font-size: 14px; font-weight: 500; cursor: pointer; margin-top: 8px; }
        button:hover { background-color: #27272a; }
        .alert { padding: 10px 12px; border-radius: 6px; font-size: 13px; margin-bottom: 16px; }
        .alert-error { background-color: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }
        .footer-link { text-align: center; margin-top: 20px; font-size: 13px; color: #71717a; }
        .footer-link a { color: #18181b; text-decoration: none; font-weight: 500; }
        .footer-link a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Daftar Akun</h2>
        <p class="subtitle">Buat akun baru untuk melanjutkan</p>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="Register.php" method="POST">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Pilih username" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="nama@email.com" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Buat password" required>
            </div>
            <button type="submit">Daftar</button>
        </form>

        <div class="footer-link">
            Sudah punya akun? <a href="loginForm.php">Login di sini</a>
        </div>
    </div>
</body>
</html>