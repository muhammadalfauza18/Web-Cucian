<?php
$host = "localhost:3307";
$user = "root";
$pass = "";
$db   = "cucian_motor"; // ganti dengan nama database kamu

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Booking</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <div class="container">
        <div class="logo">
            <a href="index.php">Cucian Motor Migura</a>
        </div>
        <nav id="main-nav">
            <ul>
                <li><a href="index.php">Beranda</a></li>
                <li class="dropdown">
                    <a href="#">Booking</a>
                    <ul class="dropdown-menu">
                        <li><a href="booking.php">Booking Baru</a></li>
                        <li><a href="status_booking.php">Status Booking</a></li>
                    </ul>
                </li>
                <li><a href="lokasi_cabang.php">Lokasi</a></li>
                <li><a href="register.php">Daftar</a></li>
                <li><a href="login.php">Login</a></li>
            </ul>
        </nav>
    </div>
</header>

<div class="container">
    <h2>Status Booking</h2>

   <table class="status-table">
    <thead>
        
        <tr>
            <th>nomor</th>
            <th>Tempat</th>
            <th>Tanggal</th>
            <th>Waktu</th>
             <th>Jenis Motor</th>
             <th>Jenis Layanan</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sql = "SELECT * FROM bookings ORDER BY booking_date DESC";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0):
            $no = 1;

            while ($row = mysqli_fetch_assoc($result)):
                $statusClass = strtolower($row['status']) === 'siap' ? 'status-siap' : 'status-belum';
        ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['branch']) ?></td>
                    <td><?= htmlspecialchars($row['booking_date']) ?></td>
                    <td><?= date("H:i", strtotime($row['booking_time'])) ?></td>

                    <td><?= htmlspecialchars($row['type_motor']) ?></td>
                    <td><?= htmlspecialchars($row['type_layanan']) ?></td>
                    <td class="<?= $statusClass ?>"><?= htmlspecialchars($row['status']) ?></td>
                </tr>
        <?php
            endwhile;
        else:
        ?>
            <tr>
                <td colspan="4">Belum ada data booking.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>
<script>
window.onload = function() {
    const cells = document.querySelectorAll("table td:last-child");

    cells.forEach(function(cell) {
        const status = cell.textContent.trim().toLowerCase();
        if (status === "selesai") {
            cell.classList.add("status-siap");
        } else if (status === "pending") {
            cell.classList.add("status-belum");
        }
    });
};
</script>





</div>

<footer>
    <p>&copy; 2025 Cucian Motor Migura. All rights reserved.</p>
</footer>


</body>
</html>
