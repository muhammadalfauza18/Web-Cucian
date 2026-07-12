# 🏍️ Cucian Motor Migura

Website pemesanan (booking) layanan **Cucian Motor Migura** berbasis **PHP Native** dan **MySQL**. Website ini memudahkan pelanggan untuk melihat informasi cabang, melakukan booking layanan cuci motor secara online, serta mengelola autentikasi pengguna.

---

## 📌 Tentang Project

Cucian Motor Migura merupakan website sederhana yang dibuat untuk mempermudah proses pemesanan layanan cuci motor tanpa harus datang langsung ke lokasi.

Website menyediakan informasi mengenai:
- Profil usaha
- Lokasi cabang
- Booking layanan
- Login & Registrasi pelanggan
- Informasi layanan

---

## ✨ Fitur Utama

- 🔐 Login pengguna
- 📝 Registrasi akun pelanggan
- 📅 Booking layanan cuci motor
- 📍 Informasi lokasi cabang
- 🏍️ Pilihan jenis layanan
- 📖 Halaman Tentang Kami
- 📱 Tampilan responsif

---

## 🛠️ Teknologi yang Digunakan

- PHP Native
- MySQL
- HTML5
- CSS3
- JavaScript
- XAMPP / Laragon

---

## 📂 Struktur Folder

```
Cucian_Migura/
│
├── css/
│   ├── style.css
│   └── style2.css
│
├── images/
│
├── includes/
│   ├── db_config.php
│   ├── header.php
│   └── footer.php
│
├── js/
│   └── script.js
│
├── index.php
├── login.php
├── register.php
├── booking.php
├── process_booking.php
├── process_login.php
├── process_register.php
├── about.php
├── lokasi_cabang.php
├── map.php
├── migura.php
├── migura2.php
└── README.md
```

---

## ⚙️ Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/username/Cucian_Migura.git
```

atau download ZIP project.

---

### 2. Pindahkan ke Folder Web Server

Jika menggunakan XAMPP:

```
htdocs/Cucian_Migura
```

---

### 3. Import Database

Buat database baru, misalnya:

```
migura_wash
```

Import file SQL yang tersedia pada project (jika ada).

---

### 4. Atur Konfigurasi Database

Edit file:

```
includes/db_config.php
```

Sesuaikan konfigurasi berikut:

```php
define('DB_SERVER', 'localhost:3307');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'migura_wash');
```

---

### 5. Jalankan Website

Buka browser:

```
http://localhost/Cucian_Migura/
```

---

## 📸 Halaman Website

- Home
- Login
- Register
- Booking
- Tentang Kami
- Lokasi Cabang
- Detail Cabang Migura
- Detail Cabang Migura 2

---



## 📄 Lisensi

Project ini dibuat untuk keperluan pembelajaran dan pengembangan akademik.

Silakan digunakan sebagai referensi dengan tetap mencantumkan sumber apabila diperlukan.
