<?php
session_start();
require_once 'includes/db_config.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    $_SESSION['error'] = "Anda harus login untuk melakukan booking.";
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $branch = trim($_POST['branch']);
    $booking_date = trim($_POST['booking_date']);
    $booking_time = trim($_POST['booking_time']);
    $type_motor   = trim($_POST['type_motor']);
    $type_layanan = trim($_POST['type_layanan']);
    

    if (empty($branch) || empty($booking_date) || empty($booking_time) || empty($type_motor) || empty($type_layanan)) {
        $_SESSION['error'] = "Semua kolom booking harus diisi.";
        header("Location: booking.php");
        exit();
    }

    // Validasi tanggal dan waktu (contoh sederhana)
    $selected_datetime = strtotime($booking_date . ' ' . $booking_time);
    if ($selected_datetime < time()) {
        $_SESSION['error'] = "Tanggal dan waktu booking tidak boleh di masa lalu.";
        header("Location: booking.php");
        exit();
    }

    // Insert booking data
    $stmt = $conn->prepare("INSERT INTO bookings (user_id, branch, booking_date, booking_time, type_motor, type_layanan, status, created_at) VALUES (?, ?, ?, ?, ?, ?, 'Pending', NOW())");
    $stmt->bind_param("isssss", $user_id, $branch, $booking_date, $booking_time, $type_motor, $type_layanan);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Booking Anda berhasil diajukan! Kami akan segera mengonfirmasi.";
        header("Location: index.php"); // Atau halaman konfirmasi booking
        exit();
    } else {
        $_SESSION['error'] = "Terjadi kesalahan saat menyimpan booking. Silakan coba lagi. " . $stmt->error;
        header("Location: booking.php");
        exit();
    }
    $stmt->close();
    $conn->close();
} else {
    header("Location: booking.php");
    exit();
}
?>