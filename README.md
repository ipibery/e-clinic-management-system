# E-Clinic (XAMPP / PHP + MySQL)

Sistem klinik digital yang mengimplementasikan kebutuhan FR-01 s/d FR-14
sesuai dokumen requirement (Pasien, Dokter, Resepsionis, Apoteker).

## Cara Instalasi

1. **Install XAMPP** (https://www.apachefriends.org) lalu jalankan **Apache** dan **MySQL** dari XAMPP Control Panel.
2. **Ekstrak** folder `eclinic` ke dalam direktori `htdocs` XAMPP, contoh:
   - Windows: `C:\xampp\htdocs\eclinic`
   - macOS:   `/Applications/XAMPP/htdocs/eclinic`
   - Linux:   `/opt/lampp/htdocs/eclinic`
3. **Buat database** lewat phpMyAdmin (`http://localhost/phpmyadmin`):
   - Buat database baru bernama `eclinic` (utf8mb4)
   - Pilih tab **Import** lalu pilih file `sql/eclinic.sql` dan klik **Go**.
4. Buka di browser: **http://localhost/eclinic/**

## Konfigurasi Database
Edit `config/db.php` bila user/password MySQL bukan default XAMPP (`root` tanpa password).

## Akun Demo (password semua: `password`)
| Role         | Email                  |
|--------------|------------------------|
| Pasien       | pasien@eclinic.test    |
| Dokter       | dokter@eclinic.test    |
| Dokter Anak  | dokter2@eclinic.test   |
| Resepsionis  | admin@eclinic.test     |
| Apoteker     | apoteker@eclinic.test  |

## Pemetaan Fitur ke Requirement
- **FR-01** Registrasi pasien — `pages/register.php`
- **FR-02** Login multi-role — `pages/login.php`
- **FR-03** Daftar dokter & jadwal — `pages/booking.php`
- **FR-04** Booking + kode tiket — `pages/booking.php` (kode TKTxxxx)
- **FR-05** Notifikasi WA/Email — simulasi pada flash message setelah booking
- **FR-06** Verifikasi kedatangan — `pages/resepsionis_kunjungan.php`
- **FR-07** Rekam medis — `pages/dokter_rekam.php`
- **FR-08** Resep digital multi-obat — `pages/dokter_rekam.php`
- **FR-09** Antrian resep real-time — `pages/apoteker_antrian.php`
- **FR-10** Pengurangan stok otomatis saat status `siap` — `pages/apoteker_antrian.php`
- **FR-11** Tagihan otomatis (konsultasi+obat) — `pages/resepsionis_kasir.php`
- **FR-12** Pembayaran tunai / non-tunai + struk — `pages/resepsionis_kasir.php`
- **FR-13** Riwayat konsultasi & resep — `pages/riwayat.php`, `pages/appointment_detail.php`
- **FR-14** Dashboard harian — `pages/dashboard.php`

## Struktur Folder
```
eclinic/
├── config/db.php          # koneksi PDO MySQL
├── includes/              # auth, header, footer
├── assets/css/style.css   # styling
├── pages/                 # halaman per role
├── sql/eclinic.sql        # schema + seed
├── index.php
└── README.md
```

## Catatan Keamanan
- Password disimpan menggunakan `password_hash` (bcrypt).
- Semua query menggunakan PDO prepared statements.
- Validasi role dilakukan via `require_role()` pada setiap halaman.
