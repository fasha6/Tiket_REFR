CREATE DATABASE cinemabook_db;
USE cinemabook_db;

CREATE TABLE roles (
  id_role INT AUTO_INCREMENT PRIMARY KEY,
  nama_role ENUM('Admin','Pembeli','Keuangan','Petugas') NOT NULL UNIQUE,
  deskripsi VARCHAR(150)
);

CREATE TABLE users (
  id_user INT AUTO_INCREMENT PRIMARY KEY,
  id_role INT NOT NULL,
  nama_lengkap VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  no_hp VARCHAR(20),
  password VARCHAR(255) NOT NULL,
  status_user ENUM('Aktif','Nonaktif') DEFAULT 'Aktif',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_role) REFERENCES roles(id_role)
);

CREATE TABLE films (
  id_film INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(150) NOT NULL,
  genre VARCHAR(100) NOT NULL,
  durasi_menit INT NOT NULL,
  rating_usia VARCHAR(10) NOT NULL,
  sinopsis TEXT,
  poster VARCHAR(255),
  status_film ENUM('Tayang','Tidak Tayang') DEFAULT 'Tayang'
);

CREATE TABLE studios (
  id_studio INT AUTO_INCREMENT PRIMARY KEY,
  nama_studio VARCHAR(50) NOT NULL,
  kapasitas INT NOT NULL,
  status_studio ENUM('Aktif','Maintenance') DEFAULT 'Aktif'
);

CREATE TABLE seats (
  id_kursi INT AUTO_INCREMENT PRIMARY KEY,
  id_studio INT NOT NULL,
  kode_kursi VARCHAR(10) NOT NULL,
  baris VARCHAR(5) NOT NULL,
  nomor INT NOT NULL,
  status_kursi ENUM('Aktif','Rusak') DEFAULT 'Aktif',
  FOREIGN KEY (id_studio) REFERENCES studios(id_studio),
  UNIQUE (id_studio, kode_kursi)
);

CREATE TABLE schedules (
  id_jadwal INT AUTO_INCREMENT PRIMARY KEY,
  id_film INT NOT NULL,
  id_studio INT NOT NULL,
  tanggal_tayang DATE NOT NULL,
  jam_mulai TIME NOT NULL,
  jam_selesai TIME NOT NULL,
  harga_tiket DECIMAL(12,2) NOT NULL,
  status_jadwal ENUM('Aktif','Selesai','Batal') DEFAULT 'Aktif',
  FOREIGN KEY (id_film) REFERENCES films(id_film),
  FOREIGN KEY (id_studio) REFERENCES studios(id_studio)
);

CREATE TABLE bookings (
  id_booking INT AUTO_INCREMENT PRIMARY KEY,
  kode_booking VARCHAR(30) NOT NULL UNIQUE,
  id_user INT NOT NULL,
  id_jadwal INT NOT NULL,
  tanggal_booking DATETIME DEFAULT CURRENT_TIMESTAMP,
  total_bayar DECIMAL(12,2) NOT NULL,
  status_booking ENUM('Aktif','Cancel','Reschedule','Selesai') DEFAULT 'Aktif',
  status_pembayaran ENUM('Menunggu Pembayaran','Menunggu Verifikasi','Lunas','Ditolak') DEFAULT 'Menunggu Pembayaran',
  FOREIGN KEY (id_user) REFERENCES users(id_user),
  FOREIGN KEY (id_jadwal) REFERENCES schedules(id_jadwal)
);

CREATE TABLE booking_details (
  id_detail INT AUTO_INCREMENT PRIMARY KEY,
  id_booking INT NOT NULL,
  id_kursi INT NOT NULL,
  harga DECIMAL(12,2) NOT NULL,
  FOREIGN KEY (id_booking) REFERENCES bookings(id_booking) ON DELETE CASCADE,
  FOREIGN KEY (id_kursi) REFERENCES seats(id_kursi),
  UNIQUE (id_booking, id_kursi)
);

CREATE TABLE payments (
  id_pembayaran INT AUTO_INCREMENT PRIMARY KEY,
  id_booking INT NOT NULL UNIQUE,
  bukti_pembayaran VARCHAR(255) NOT NULL,
  catatan_pembeli TEXT,
  catatan_verifikasi TEXT,
  tanggal_upload DATETIME DEFAULT CURRENT_TIMESTAMP,
  verified_by INT,
  status_pembayaran ENUM('Menunggu Verifikasi','Disetujui','Ditolak') DEFAULT 'Menunggu Verifikasi',
  FOREIGN KEY (id_booking) REFERENCES bookings(id_booking),
  FOREIGN KEY (verified_by) REFERENCES users(id_user)
);

CREATE TABLE tickets (
  id_tiket INT AUTO_INCREMENT PRIMARY KEY,
  kode_tiket VARCHAR(40) NOT NULL UNIQUE,
  id_booking INT NOT NULL,
  qr_code VARCHAR(255),
  status_tiket ENUM('Aktif','Digunakan','Cancel') DEFAULT 'Aktif',
  checkin_at DATETIME,
  checkin_by INT,
  FOREIGN KEY (id_booking) REFERENCES bookings(id_booking),
  FOREIGN KEY (checkin_by) REFERENCES users(id_user)
);

CREATE TABLE cancel_requests (
  id_cancel INT AUTO_INCREMENT PRIMARY KEY,
  id_booking INT NOT NULL,
  alasan TEXT NOT NULL,
  status_pengajuan ENUM('Menunggu','Disetujui','Ditolak') DEFAULT 'Menunggu',
  approved_by INT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_booking) REFERENCES bookings(id_booking),
  FOREIGN KEY (approved_by) REFERENCES users(id_user)
);

CREATE TABLE reschedule_requests (
  id_reschedule INT AUTO_INCREMENT PRIMARY KEY,
  id_booking INT NOT NULL,
  id_jadwal_baru INT NOT NULL,
  alasan TEXT NOT NULL,
  status_pengajuan ENUM('Menunggu','Disetujui','Ditolak') DEFAULT 'Menunggu',
  approved_by INT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_booking) REFERENCES bookings(id_booking),
  FOREIGN KEY (id_jadwal_baru) REFERENCES schedules(id_jadwal),
  FOREIGN KEY (approved_by) REFERENCES users(id_user)
);
