<?php
require_once 'session.php';
requireLogin();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <style>
        body { font-family: sans-serif; background: #f4f4f5; padding: 40px; text-align: center; }
        .box { background: #fff; max-width: 400px; margin: auto; padding: 24px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.06); }
        a { display: inline-block; margin-top: 16px; padding: 8px 16px; background: #dc2626; color: #fff; text-decoration: none; border-radius: 6px; font-size: 14px; }
    </style>
</head>
<body>
    <div class="box">
        <h2>Halo, <?= htmlspecialchars($_SESSION['username']) ?>!</h2>
        <p>Kamu berhasil login.</p>
        <a href="session.php?action=logout">Logout</a>
    </div>
</body>
</html>