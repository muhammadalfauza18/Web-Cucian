<?php include 'includes/header.php'; ?>

<main>
    <section>
        <h2>Daftar Akun Baru</h2>
        <form action="process_register.php" method="POST">
            <label for="name">Nama Lengkap:</label>
            <input type="text" id="name" name="name" required>

            <label for="phone_number">Nomor Telepon:</label>
            <input type="tel" id="phone_number" name="phone_number" pattern="[0-9]{10,15}" placeholder="Contoh: 081234567890" required>
            <small>Masukkan nomor telepon yang valid (contoh: 081234567890)</small>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>

            <label for="confirm_password">Konfirmasi Password:</label>
            <input type="password" id="confirm_password" name="confirm_password" required>

            <button type="submit">Daftar</button>
            <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
        </form>
    </section>
</main>

<?php include 'includes/footer.php'; ?>