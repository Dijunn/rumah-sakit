# SIMRS - Sistem Informasi Rumah Sakit

Sistem Informasi Rumah Sakit (SIMRS) berbasis **PHP 8.2 Native** dan **MySQL** yang dirancang modular, responsif, dan mudah digunakan untuk pengujian menggunakan **XAMPP / Laragon**.

---

## Fitur Utama

- **Autentikasi & Akun**: Login session aman dengan password hashing bcrypt.
- **Master Data Pasien**: Penomoran Otomatis Rekam Medis (`RM-XXXX`), pencarian cepat, dan manajemen data pasien lengkap.
- **Master Data Dokter**: Pengelolaan data dokter, spesialisasi, kontak, dan jadwal praktik.
- **Master Data Obat**: Pengelolaan inventaris obat, harga, kategori, serta peringatan otomatis untuk stok rendah (< 10) atau habis.
- **Pelayanan Rekam Medis**: Input rekam medis terintegrasi dengan resep dinamis (multi-obat), pengurangan stok otomatis, dan kalkulasi biaya dokter.
- **Kasir & Pembayaran**: Manajemen tagihan (Lunas / Belum Lunas), proses bayar, serta cetak Nota / Kuitansi resmi.
- **Pelaporan Lengkap**: 
  - Laporan Pasien (Filter rentang tanggal).
  - Laporan Stok Obat (Filter status stok).
  - Laporan Pembayaran & Total Pendapatan.
  - Cetak laporan ramah cetak (*print-friendly*).
- **UI/UX Modern**: Desain medis elegan, icons dari Font Awesome 6, dan notifikasi SweetAlert2 Toast.

---

## Kredensial Akun Default

Setelah mengimpor database, gunakan kredensial berikut untuk login:

* **URL Web**: [http://localhost/rumah-sakit](http://localhost/rumah-sakit)
* **Akun Admin** (Akses Penuh):
  - **Username**: `admin`
  - **Password**: `admin123`
* **Akun Pimpinan** (Akses Dashboard & Laporan):
  - **Username**: `pimpinan`
  - **Password**: `admin123`

---

## Panduan Instalasi & Menjalankan Aplikasi (XAMPP)

Prasyarat: **Git** & **XAMPP / Laragon** dengan versi PHP minimal **8.2** dan MySQL/MariaDB.

### Langkah 1: Clone Repository ke Folder htdocs
Buka terminal / Git Bash / Command Prompt, lalu pindah ke direktori `htdocs` XAMPP dan clone repository:

```bash
cd C:\xampp\htdocs
git clone https://github.com/Dijunn/rumah-sakit.git
```

*(Jika folder proyek bernama `rumah-sakit`, direktori proyek Anda adalah `C:\xampp\htdocs\rumah-sakit`)*.

---

### Langkah 2: Jalankan Web Server & Database
Buka **XAMPP Control Panel**, lalu klik tombol **Start** pada layanan:
- **Apache**
- **MySQL**

---

### Langkah 3: Import Database MySQL
1. Buka browser dan kunjungi phpMyAdmin:
   [http://localhost/phpmyadmin](http://localhost/phpmyadmin)
2. Buat database baru:
   - Klik **New** di menu sebelah kiri.
   - Isikan nama database: `simrs_db`
   - Klik **Create**.
3. Import file `schema.sql`:
   - Pilih database `simrs_db` yang baru dibuat.
   - Klik tab **Import** di bagian atas.
   - Klik **Choose File / Pilih File**, lalu arahkan ke file:
     `C:\xampp\htdocs\rumah-sakit\db\schema.sql`
   - Scroll ke bawah dan klik tombol **Import / Go**.

---

### Langkah 4: Akses Aplikasi
Buka browser dan kunjungi URL aplikasi:

[http://localhost/rumah-sakit](http://localhost/rumah-sakit)

Masukkan kredensial login:
- **Username**: `admin`
- **Password**: `admin123`

---

## Struktur Direktori Proyek

```text
rumah-sakit/
├── assets/
│   └── css/
│       └── style.css            # Stylesheet utama & design system
├── config/
│   └── database.php         # Konfigurasi PDO database adaptif (XAMPP/Local)
├── db/
│   └── schema.sql           # Schema DDL tabel & data default admin
├── dokter/                  # Modul CRUD Data Dokter
│   ├── create.php
│   ├── delete.php
│   ├── edit.php
│   └── index.php
├── includes/
│   ├── footer.php           # Shared footer & Toast script
│   └── header.php           # Shared header & sidebar navigation
├── laporan/                 # Modul Laporan
│   ├── laporan_pasien.php
│   ├── laporan_pembayaran.php
│   └── laporan_stok.php
├── obat/                    # Modul CRUD Data Obat
│   ├── create.php
│   ├── delete.php
│   ├── edit.php
│   └── index.php
├── pasien/                  # Modul CRUD Data Pasien
│   ├── create.php
│   ├── delete.php
│   ├── edit.php
│   └── index.php
├── pembayaran/              # Modul Transaksi Pembayaran & Nota
│   ├── bayar.php
│   ├── index.php
│   └── nota.php
├── rekam_medis/             # Modul Transaksi Rekam Medis & Resep
│   ├── create.php
│   ├── detail.php
│   └── index.php
├── index.php                # Dashboard Statistik SIMRS
├── login.php                # Halaman Autentikasi Login
├── logout.php               # Process Logout
└── README.md                # Dokumentasi & Panduan Proyek
```

---

## Teknologi Yang Digunakan

- **Backend**: PHP 8.2 Native (PDO Prepared Statements)
- **Database**: MySQL 8.0 / MariaDB
- **Frontend**: HTML5, Vanilla CSS3 (Custom Design System, Responsive Layout)
- **Icons**: Font Awesome 6 Icons
- **Notifikasi**: SweetAlert2 Toast Notifications

---

## Lisensi & Hak Cipta

© 2024 **SIMRS - Sistem Informasi Rumah Sakit**. Hak Cipta Dilindungi Undang-Undang.
