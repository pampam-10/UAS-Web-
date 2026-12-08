
--create database and tables for Surpin application--
CREATE DATABASE db_surpin;
USE db_surpin;

CREATE TABLE users (
  id_user INT AUTO_INCREMENT PRIMARY KEY,
  nama_lengkap VARCHAR(100),
  email VARCHAR(100) UNIQUE,
  no_wa VARCHAR(20),
  password VARCHAR(255),
  nik VARCHAR(255),
  jenis_pengguna ENUM('mahasiswa','umum'),
  peran ENUM('pengguna','admin') DEFAULT 'pengguna',
  status_akun ENUM('menunggu','disetujui','ditolak','diblokir') DEFAULT 'menunggu',
  alasan_tolak TEXT,
  foto_ktp VARCHAR(255),
  foto_selfie VARCHAR(255),
  foto_ktm VARCHAR(255),
  kode_otp VARCHAR(6),
  otp_kadaluarsa DATETIME,
  skor_kepercayaan INT DEFAULT 0,
  jumlah_terlambat INT DEFAULT 0,
  kota VARCHAR(50),
  tgl_daftar DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE kategori (
  id_kategori INT AUTO_INCREMENT PRIMARY KEY,
  nama_kategori VARCHAR(50),
  jenis ENUM('barang','jasa')
);

CREATE TABLE jasa (
  id_jasa INT AUTO_INCREMENT PRIMARY KEY,
  id_penyedia INT,
  id_kategori INT,
  nama_jasa VARCHAR(100),
  deskripsi TEXT,
  harga_mulai INT,
  satuan ENUM('per project','per jam','per hari'),
  estimasi VARCHAR(50),
  status ENUM('menunggu','aktif','ditolak') DEFAULT 'menunggu',
  alasan_tolak TEXT,
  tgl_diajukan DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_penyedia) REFERENCES users(id_user),
  FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori)
);

CREATE TABLE portofolio_jasa (
  id_portofolio INT AUTO_INCREMENT PRIMARY KEY,
  id_jasa INT,
  file_portofolio VARCHAR(255),
  FOREIGN KEY (id_jasa) REFERENCES jasa(id_jasa)
);

CREATE TABLE request (
  id_request INT AUTO_INCREMENT PRIMARY KEY,
  id_peminta INT,
  id_kategori INT,
  nama_barang VARCHAR(100),
  deskripsi TEXT,
  tgl_mulai DATE,
  tgl_sampai DATE,
  catatan TEXT,
  status ENUM('open','ada_tawaran','disepakati','dibatalkan','selesai') DEFAULT 'open',
  tgl_dipasang DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_peminta) REFERENCES users(id_user),
  FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori)
);

CREATE TABLE tawaran (
  id_tawaran INT AUTO_INCREMENT PRIMARY KEY,
  id_request INT,
  id_penawar INT,
  foto_barang VARCHAR(255),
  catatan TEXT,
  tenggat_usulan DATE,
  status ENUM('diajukan','dipilih','ditolak') DEFAULT 'diajukan',
  tgl_tawaran DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_request) REFERENCES request(id_request),
  FOREIGN KEY (id_penawar) REFERENCES users(id_user)
);

CREATE TABLE peminjaman (
  id_peminjaman INT AUTO_INCREMENT PRIMARY KEY,
  id_tawaran INT,
  id_pemilik INT,
  id_peminjam INT,
  tenggat DATE,
  tgl_diserahkan DATETIME,
  tgl_dikembalikan DATETIME,
  status ENUM('disepakati','diserahkan','dipinjam','dikembalikan','selesai','sengketa') DEFAULT 'disepakati',
  FOREIGN KEY (id_tawaran) REFERENCES tawaran(id_tawaran),
  FOREIGN KEY (id_pemilik) REFERENCES users(id_user),
  FOREIGN KEY (id_peminjam) REFERENCES users(id_user)
);

CREATE TABLE pesanan_jasa (
  id_pesanan INT AUTO_INCREMENT PRIMARY KEY,
  id_jasa INT,
  id_pemesan INT,
  catatan TEXT,
  status ENUM('diajukan','diterima','dikerjakan','selesai','ditolak','dibatalkan') DEFAULT 'diajukan',
  tgl_pesan DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_jasa) REFERENCES jasa(id_jasa),
  FOREIGN KEY (id_pemesan) REFERENCES users(id_user)
);

CREATE TABLE bukti_foto (
  id_bukti INT AUTO_INCREMENT PRIMARY KEY,
  id_peminjaman INT,
  id_pengunggah INT,
  jenis ENUM('serah_terima','pengembalian','lainnya'),
  file_foto VARCHAR(255),
  tgl_unggah DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_peminjaman) REFERENCES peminjaman(id_peminjaman),
  FOREIGN KEY (id_pengunggah) REFERENCES users(id_user)
);

CREATE TABLE ulasan (
  id_ulasan INT AUTO_INCREMENT PRIMARY KEY,
  id_peminjaman INT NULL,
  id_pesanan INT NULL,
  id_pemberi INT,
  id_penerima INT,
  rating TINYINT,
  komentar TEXT,
  tgl_ulasan DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_peminjaman) REFERENCES peminjaman(id_peminjaman),
  FOREIGN KEY (id_pesanan) REFERENCES pesanan_jasa(id_pesanan),
  FOREIGN KEY (id_pemberi) REFERENCES users(id_user),
  FOREIGN KEY (id_penerima) REFERENCES users(id_user)
);

CREATE TABLE laporan (
  id_laporan INT AUTO_INCREMENT PRIMARY KEY,
  id_pelapor INT,
  id_terlapor INT,
  id_peminjaman INT NULL,
  jenis ENUM('sengketa','laporan_pengguna'),
  alasan TEXT,
  status ENUM('baru','diproses','selesai') DEFAULT 'baru',
  keputusan ENUM('selesaikan','peringatan','blokir') NULL,
  catatan_admin TEXT,
  tgl_laporan DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_pelapor) REFERENCES users(id_user),
  FOREIGN KEY (id_terlapor) REFERENCES users(id_user),
  FOREIGN KEY (id_peminjaman) REFERENCES peminjaman(id_peminjaman)
);


--memasukan data tabel kategori, users, tawaran, jasa--
USE db_surpin;

INSERT INTO kategori (nama_kategori, jenis) VALUES
('Perlengkapan acara','barang'),('Elektronik','barang'),('Alat kuliah','barang'),
('Video & Foto','jasa'),('Desain','jasa'),('Les & Mentoring','jasa');

INSERT INTO users (nama_lengkap,email,no_wa,password,jenis_pengguna,peran,status_akun,skor_kepercayaan,jumlah_terlambat,kota) VALUES
('Admin Surpin','admin@surpin.com','081200000000','$2y$10$Y/jFMkd4Kqg6hUKMdyrt2OL1/mLLh2K7aMUHqp7/1Z4l4uDBwRtJ.','umum','admin','disetujui',0,0,'Jakarta'),
('Parel','parel@mail.com','081211110001','$2y$10$Y/jFMkd4Kqg6hUKMdyrt2OL1/mLLh2K7aMUHqp7/1Z4l4uDBwRtJ.','mahasiswa','pengguna','disetujui',98,0,'Jakarta'),
('Pram','pram@mail.com','081211110002','$2y$10$Y/jFMkd4Kqg6hUKMdyrt2OL1/mLLh2K7aMUHqp7/1Z4l4uDBwRtJ.','mahasiswa','pengguna','disetujui',115,1,'Jakarta'),
('Diandra','diandra@mail.com','081211110003','$2y$10$Y/jFMkd4Kqg6hUKMdyrt2OL1/mLLh2K7aMUHqp7/1Z4l4uDBwRtJ.','mahasiswa','pengguna','disetujui',102,0,'Jakarta'),
('Arqitama','arqitama@mail.com','081211110004','$2y$10$Y/jFMkd4Kqg6hUKMdyrt2OL1/mLLh2K7aMUHqp7/1Z4l4uDBwRtJ.','mahasiswa','pengguna','disetujui',74,0,'Jakarta'),
('Rakha','rakha@mail.com','081211110005','$2y$10$Y/jFMkd4Kqg6hUKMdyrt2OL1/mLLh2K7aMUHqp7/1Z4l4uDBwRtJ.','mahasiswa','pengguna','disetujui',120,0,'Jakarta');

INSERT INTO request (id_peminta,id_kategori,nama_barang,deskripsi,tgl_mulai,tgl_sampai,catatan,status) VALUES
(2,1,'Pita kuning 2 meter','Butuh untuk dekorasi presentasi tugas akhir hari Jumat.','2026-11-15','2026-11-20','Bisa diambil di kampus','ada_tawaran'),
(4,2,'Tripod kamera','Untuk rekaman video profil organisasi.','2026-11-20','2026-11-22','','open');

INSERT INTO tawaran (id_request,id_penawar,foto_barang,catatan,tenggat_usulan,status) VALUES
(1,3,'','Pitanya masih baru, panjang 2,5 meter. Bisa serah terima di gedung FIK.','2026-11-21','diajukan'),
(1,4,'','Ada pita kuning satin 2 meter, kondisi masih bagus.','2026-11-20','diajukan'),
(1,5,'','Pita kuning 3 meter, bisa diantar ke kampus sore hari.','2026-11-22','diajukan');

INSERT INTO jasa (id_penyedia,id_kategori,nama_jasa,deskripsi,harga_mulai,satuan,estimasi,status) VALUES
(6,4,'Jasa edit video presentasi','Edit video presentasi tugas, video profil organisasi, atau konten media sosial kampus.',50000,'per project','2-3 hari','aktif');
--Versi Baru