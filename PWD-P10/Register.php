<?php
require_once 'session.php';
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($email) || empty($password)) {
        $_SESSION['error'] = "Semua kolom wajib diisi.";
        header("Location: registerForm.php");
        exit();
    }

    $cek = $conn->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
    $cek->bind_param("ss", $email, $username);
    $cek->execute();
    $cek->store_result();

    if ($cek->num_rows > 0) {
        $_SESSION['error'] = "Username atau email sudah digunakan.";
        $cek->close();
        header("Location: registerForm.php");
        exit();
    }
    $cek->close();

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $email, $hashedPassword);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Registrasi berhasil! Silakan login.";
        header("Location: loginForm.php");
    } else {
        $_SESSION['error'] = "Terjadi kesalahan saat mendaftar.";
        header("Location: registerForm.php");
    }

    $stmt->close();
    exit();
} else {
    header("Location: registerForm.php");
    exit();
}
?>