<?php
session_start();
include 'includes/header.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    $_SESSION['error'] = "Anda harus login untuk melakukan booking.";
    header("Location: login.php");
    exit();
}
?>

<main>
    <section>
        <h2>Booking Layanan Cuci Motor</h2>
        <form action="process_booking.php" method="POST">
            <label for="branch">Pilih Cabang:</label>
            <select id="branch" name="branch" required>
                <option value="">-- Pilih Cabang --</option>
                <option value="Migura">Cucian Motor Migura</option>
                <option value="Migura 2">Cucian Motor Migura 2</option>
            </select>

            <label for="booking_date">Tanggal Booking:</label>
            <input type="date" id="booking_date" name="booking_date" required min="<?php echo date('Y-m-d'); ?>">

            <label for="booking_time">Waktu Booking:</label>
            <input type="time" id="booking_time" name="booking_time" min="08:00" max="19:00" required>
            <small>Waktu operasional: 08:00 - 20:00</small>

            <label for="type_motor">Jenis Motor:</label>
            <select id="type_motor" name="type_motor" required>
                <option value="">-- Pilih Motor --</option>
                <option value="Motor Besar">Motor Besar</option>
                <option value="Motor Kecil">Motor Kecil</option>
            </select>

            <label for="type_layanan">Jenis Layanan:</label>
            <select id="type_layanan" name="type_layanan" required>
                <option value="">-- Pilih Layanan --</option>
                <option value="Cuci Motor Standar">Cuci Motor Standar</option>
                <option value="Cuci Motor Premium">Cuci Motor Premium (Wax & Poles)</option>
                <option value="Pembersihan Detailing">Pembersihan Detailing</option>
            </select>

            <button type="submit">Konfirmasi Booking</button>
        </form>
    </section>
</main>

<?php include 'includes/footer.php'; ?>