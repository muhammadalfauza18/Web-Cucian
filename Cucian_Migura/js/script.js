// Buka atau buat file js/script.js Anda
document.addEventListener('DOMContentLoaded', function() {
    // --- Kode untuk Hamburger Menu (Navbar Interaktif) ---
    const mobileMenu = document.getElementById('mobile-menu'); // ID dari ikon hamburger
    const mainNav = document.getElementById('main-nav'); // ID dari elemen <nav>
    const body = document.body; // Untuk mengontrol body (misalnya, overflow)

    if (mobileMenu && mainNav) {
        mobileMenu.addEventListener('click', function() {
            mainNav.classList.toggle('active'); // Mengaktifkan/menonaktifkan class 'active' pada nav
            mobileMenu.classList.toggle('is-active'); // Mengaktifkan/menonaktifkan class 'is-active' pada hamburger (untuk animasi X)
            body.classList.toggle('menu-open'); // Mengaktifkan/menonaktifkan class 'menu-open' pada body (untuk overlay dan mencegah scroll)
        });

        // Opsional: Tutup menu saat link di dalam menu diklik (berguna untuk navigasi satu halaman)
        const navLinks = mainNav.querySelectorAll('a');
        navLinks.forEach(link => {
            link.addEventListener('click', function() {
                // Hanya tutup di mobile (saat lebar layar <= 768px, sesuai media query CSS Anda)
                if (window.innerWidth <= 768) {
                    mainNav.classList.remove('active');
                    mobileMenu.classList.remove('is-active');
                    body.classList.remove('menu-open');
                }
            });
        });
    }

    // --- Kode untuk Validasi Form ---

    // Fungsi untuk validasi form registrasi
    function validateRegisterForm() {
        const name = document.getElementById('name').value;
        const phoneNumber = document.getElementById('phone_number').value;
        const password = document.getElementById('password').value;
        const confirmPassword = document.getElementById('confirm_password').value;

        // Reset pesan error sebelumnya
        clearErrorMessages();

        let isValid = true;

        if (name.trim() === '') {
            displayErrorMessage('name', 'Nama lengkap harus diisi.');
            isValid = false;
        }

        const phonePattern = /^[0-9]{10,15}$/;
        if (!phonePattern.test(phoneNumber)) {
            displayErrorMessage('phone_number', 'Nomor telepon tidak valid (hanya angka, 10-15 digit).');
            isValid = false;
        }

        if (password.length < 6) { // Minimal 6 karakter
            displayErrorMessage('password', 'Password minimal 6 karakter.');
            isValid = false;
        }

        if (password !== confirmPassword) {
            displayErrorMessage('confirm_password', 'Konfirmasi password tidak cocok.');
            isValid = false;
        }

        return isValid; // Mengembalikan true jika semua validasi berhasil
    }

    // Fungsi untuk validasi form login
    function validateLoginForm() {
        const phoneNumber = document.getElementById('phone_number').value;
        const password = document.getElementById('password').value;

        clearErrorMessages();

        let isValid = true;

        const phonePattern = /^[0-9]{10,15}$/;
        if (!phonePattern.test(phoneNumber)) {
            displayErrorMessage('phone_number', 'Nomor telepon tidak valid.');
            isValid = false;
        }

        if (password.trim() === '') {
            displayErrorMessage('password', 'Password harus diisi.');
            isValid = false;
        }

        return isValid;
    }

    // Fungsi untuk validasi form booking
    function validateBookingForm() {
        const branch = document.getElementById('branch').value;
        const bookingDate = document.getElementById('booking_date').value;
        const bookingTime = document.getElementById('booking_time').value;
        const serviceType = document.getElementById('service_type').value;

        clearErrorMessages();

        let isValid = true;

        if (branch === '') {
            displayErrorMessage('branch', 'Harap pilih cabang.');
            isValid = false;
        }
        if (bookingDate === '') {
            displayErrorMessage('booking_date', 'Harap pilih tanggal booking.');
            isValid = false;
        }
        if (bookingTime === '') {
            displayErrorMessage('booking_time', 'Harap pilih waktu booking.');
            isValid = false;
        }
        if (serviceType === '') {
            displayErrorMessage('service_type', 'Harap pilih jenis layanan.');
            isValid = false;
        }

        // Validasi tanggal di masa lalu
        const selectedDateTime = new Date(`${bookingDate}T${bookingTime}`);
        const now = new Date();
        now.setSeconds(0);
        now.setMilliseconds(0);
        selectedDateTime.setSeconds(0);
        selectedDateTime.setMilliseconds(0);

        if (selectedDateTime < now) {
            displayErrorMessage('booking_date', 'Tanggal dan waktu booking tidak boleh di masa lalu.');
            displayErrorMessage('booking_time', 'Tanggal dan waktu booking tidak boleh di masa lalu.');
            isValid = false;
        }

        return isValid;
    }


    // Fungsi bantuan untuk menampilkan pesan error di bawah input
    function displayErrorMessage(elementId, message) {
        const element = document.getElementById(elementId);
        let errorSpan = document.getElementById(`${elementId}-error`);
        if (!errorSpan) {
            errorSpan = document.createElement('span');
            errorSpan.id = `${elementId}-error`;
            errorSpan.className = 'error-message'; // Tambahkan kelas CSS untuk styling
            element.parentNode.insertBefore(errorSpan, element.nextSibling);
        }
        errorSpan.textContent = message;
        element.classList.add('input-error'); // Tambahkan kelas CSS untuk indikasi error pada input
    }

    // Fungsi bantuan untuk membersihkan pesan error
    function clearErrorMessages() {
        const errorSpans = document.querySelectorAll('.error-message');
        errorSpans.forEach(span => span.remove());
        const errorInputs = document.querySelectorAll('.input-error');
        errorInputs.forEach(input => input.classList.remove('input-error'));
    }


    // Ambil form berdasarkan action-nya atau ID unik
    const registerForm = document.querySelector('form[action="process_register.php"]');
    const loginForm = document.querySelector('form[action="process_login.php"]');
    const bookingForm = document.querySelector('form[action="process_booking.php"]');

    if (registerForm) {
        registerForm.addEventListener('submit', function(event) {
            if (!validateRegisterForm()) {
                event.preventDefault(); // Mencegah form dikirim jika validasi gagal
            }
        });
    }

    if (loginForm) {
        loginForm.addEventListener('submit', function(event) {
            if (!validateLoginForm()) {
                event.preventDefault(); // Mencegah form dikirim jika validasi gagal
            }
        });
    }

    if (bookingForm) {
        bookingForm.addEventListener('submit', function(event) {
            if (!validateBookingForm()) {
                event.preventDefault(); // Mencegah form dikirim jika validasi gagal
            }
        });
    }

});