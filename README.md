# LeeSinema - Sistem Booking Tiket Bioskop Online

LeeSinema adalah project Laravel Blade Bootstrap sederhana untuk tugas PKL. Project ini **tidak memakai React, tidak memakai TypeScript, dan bukan SPA**. Struktur dibuat mengikuti MVC Laravel: route, controller, model, migration, seeder, dan view Blade.

## Teknologi

- Laravel 11
- Laravel Blade
- Bootstrap 5 CDN
- MySQL
- PHP 8.2+

## Role User

1. Admin
2. Pembeli
3. Keuangan
4. Petugas

## Fitur Utama

### Pembeli
- Lihat beranda, daftar film, detail film, dan jadwal tanpa login
- Login/register untuk booking
- Pilih jadwal dan kursi
- Booking tiket
- Pilih metode pembayaran manual
- Upload bukti pembayaran
- Lihat status pembayaran
- Cetak tiket
- Ajukan cancel
- Ajukan reschedule

### Admin
- Dashboard
- Kelola film
- Kelola jadwal
- Struktur disiapkan untuk CRUD studio, kursi, user, laporan booking, approval cancel, dan approval reschedule

### Keuangan
- Lihat daftar pembayaran
- Detail bukti pembayaran
- Approve pembayaran
- Reject pembayaran
- Jika approve, sistem membuat tiket dan status booking menjadi lunas

### Petugas
- Dashboard tiket
- Cari tiket
- Detail tiket
- Validasi check-in
- Tiket hari ini

## Database Migration

Tabel yang dibuat:

- roles
- users
- films
- studios
- seats
- schedules
- bookings
- booking_details
- payment_methods
- payments
- tickets
- cancel_requests
- reschedule_requests
- notifications

## Relasi Utama

- roles has many users
- users has many bookings
- films has many schedules
- studios has many schedules
- studios has many seats
- schedules has many bookings
- bookings has many booking_details
- bookings has one payment
- bookings has one ticket
- bookings has many cancel_requests
- bookings has many reschedule_requests
- payment_methods has many payments

## Akun Seeder

Semua password: `password123`

| Role | Email |
|---|---|
| Admin | admin@leesinema.test |
| Pembeli | pembeli@leesinema.test |
| Keuangan | keuangan@leesinema.test |
| Petugas | petugas@leesinema.test |

## Cara Menjalankan

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Lalu buka:

```text
http://127.0.0.1:8000
```

## Catatan Untuk PKL

Project ini sengaja dibuat sederhana agar mudah dipahami pemula:

- Tampilan memakai Blade dan Bootstrap 5
- Controller dipisah sesuai role
- Model sudah berisi relasi utama
- Migration menggunakan foreign key
- Seeder berisi role, akun demo, film, studio, kursi, jadwal, dan metode pembayaran
- Cocok untuk dijadikan dasar pengembangan laporan PKL
