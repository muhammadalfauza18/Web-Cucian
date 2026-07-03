<?php include 'includes/header.php'; ?>

<main>
    <section>
        <h2>Login ke Akun Anda</h2>
        <form action="process_login.php" method="POST">
            <label for="phone_number">Nomor Telepon:</label>
            <input type="tel" id="phone_number" name="phone_number" pattern="[0-9]{10,15}" placeholder="Contoh: 081234567890" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Login</button>
            <p>Belum punya akun? <a href="register.php">Daftar di sini</a></p>
        </form>
    </section>
</main>

<?php include 'includes/footer.php'; ?>