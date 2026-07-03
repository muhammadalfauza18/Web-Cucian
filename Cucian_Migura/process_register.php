<?php
session_start();
require_once 'includes/db_config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $phone_number = trim($_POST['phone_number']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    // Validasi input
    if (empty($name) || empty($phone_number) || empty($password) || empty($confirm_password)) {
        $_SESSION['error'] = "Semua kolom harus diisi.";
        header("Location: register.php");
        exit();
    }

    if ($password !== $confirm_password) {
        $_SESSION['error'] = "Konfirmasi password tidak cocok.";
        header("Location: register.php");
        exit();
    }

    // Hash password sebelum disimpan
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Cek apakah nomor telepon sudah terdaftar
    $stmt = $conn->prepare("SELECT id FROM users WHERE no_telepon = ?");
    $stmt->bind_param("s", $phone_number);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $_SESSION['error'] = "Nomor telepon ini sudah terdaftar. Silakan login atau gunakan nomor lain.";
        header("Location: register.php");
        exit();
    }
    $stmt->close();

    // Masukkan data pengguna baru
    $stmt = $conn->prepare("INSERT INTO users (nama, no_telepon, password, created_at) VALUES (?, ?, ?, NOW())");
    $stmt->bind_param("sss", $name, $phone_number, $hashed_password);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Pendaftaran berhasil! Silakan login.";
        header("Location: login.php");
        exit();
    } else {
        $_SESSION['error'] = "Terjadi kesalahan saat mendaftar. Silakan coba lagi. " . $stmt->error;
        header("Location: register.php");
        exit();
    }
    $stmt->close();
    $conn->close();
} else {
    header("Location: register.php");
    exit();
}
?>