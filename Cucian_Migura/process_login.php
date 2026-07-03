<?php
session_start();
require_once 'includes/db_config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $phone_number = trim($_POST['phone_number']);
    $password = trim($_POST['password']);

    if (empty($phone_number) || empty($password)) {
        $_SESSION['error'] = "Nomor telepon dan password harus diisi.";
        header("Location: login.php");
        exit();
    }

    $stmt = $conn->prepare("SELECT id, nama, password FROM users WHERE no_telepon = ?");
    $stmt->bind_param("s", $phone_number);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows == 1) {
        $stmt->bind_result($user_id, $user_name, $hashed_password);
        $stmt->fetch();

        if (password_verify($password, $hashed_password)) {
            // Login berhasil
            $_SESSION['user_id'] = $user_id;
            $_SESSION['user_name'] = $user_name;
            $_SESSION['loggedin'] = true;
            header("Location: index.php"); // Redirect ke halaman utama atau dashboard
            exit();
        } else {
            $_SESSION['error'] = "Password salah.";
            header("Location: login.php");
            exit();
        }
    } else {
        $_SESSION['error'] = "Nomor telepon belum terdaftar.";
        header("Location: login.php");
        exit();
    }
    $stmt->close();
    $conn->close();
} else {
    header("Location: login.php");
    exit();
}
?>