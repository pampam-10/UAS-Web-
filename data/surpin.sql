-- Database & Seed Data Surpin (sesuai Figma Wireframe Surpin 2) --
DROP DATABASE IF EXISTS db_surpin;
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

-- Seed Kategori --
INSERT INTO kategori (nama_kategori, jenis) VALUES
('Perlengkapan acara','barang'),
('Elektronik','barang'),
('Alat kuliah','barang'),
('Desain','jasa'),
('Video & Foto','jasa'),
('Les & Mentoring','jasa'),
('Pemrograman','jasa'),
('Penulisan','jasa'),
('Lainnya','jasa');

-- Seed Users --
INSERT INTO users (nama_lengkap,email,no_wa,password,nik,jenis_pengguna,peran,status_akun,foto_ktp,foto_selfie,foto_ktm,skor_kepercayaan,jumlah_terlambat,kota,tgl_daftar) VALUES
('Admin Surpin','admin@surpin.com','081200000000','$2y$10$Y/jFMkd4Kqg6hUKMdyrt2OL1/mLLh2K7aMUHqp7/1Z4l4uDBwRtJ.','','umum','admin','disetujui','','','',0,0,'Jakarta','2026-08-01 09:00:00'),
('Parel','parel@mail.com','081211110001','$2y$10$Y/jFMkd4Kqg6hUKMdyrt2OL1/mLLh2K7aMUHqp7/1Z4l4uDBwRtJ.','','mahasiswa','pengguna','disetujui','','','',98,0,'Jakarta','2026-08-10 10:00:00'),
('Pram','pram@mail.com','081211110002','$2y$10$Y/jFMkd4Kqg6hUKMdyrt2OL1/mLLh2K7aMUHqp7/1Z4l4uDBwRtJ.','','mahasiswa','pengguna','disetujui','','','',115,1,'Jakarta','2026-08-12 10:00:00'),
('Diandra','diandra@mail.com','081211110003','$2y$10$Y/jFMkd4Kqg6hUKMdyrt2OL1/mLLh2K7aMUHqp7/1Z4l4uDBwRtJ.','','mahasiswa','pengguna','disetujui','','','',102,0,'Jakarta','2026-08-15 10:00:00'),
('Arqitama','arqitama@mail.com','081211110004','$2y$10$Y/jFMkd4Kqg6hUKMdyrt2OL1/mLLh2K7aMUHqp7/1Z4l4uDBwRtJ.','','mahasiswa','pengguna','disetujui','','','',74,0,'Jakarta','2026-09-01 10:00:00'),
('Rakha','rakha@mail.com','081211110005','$2y$10$Y/jFMkd4Kqg6hUKMdyrt2OL1/mLLh2K7aMUHqp7/1Z4l4uDBwRtJ.','','mahasiswa','pengguna','disetujui','','','',120,0,'Jakarta','2026-08-05 10:00:00'),
('Dimaz','dimaz@mail.com','081211110006','$2y$10$Y/jFMkd4Kqg6hUKMdyrt2OL1/mLLh2K7aMUHqp7/1Z4l4uDBwRtJ.','','mahasiswa','pengguna','disetujui','','','',110,0,'Jakarta','2026-08-18 10:00:00'),
('Bima','bima@mail.com','081211110007','$2y$10$Y/jFMkd4Kqg6hUKMdyrt2OL1/mLLh2K7aMUHqp7/1Z4l4uDBwRtJ.','','mahasiswa','pengguna','disetujui','','','',64,1,'Jakarta','2026-09-10 10:00:00'),
('Aulia','aulia@mail.com','081211110008','$2y$10$Y/jFMkd4Kqg6hUKMdyrt2OL1/mLLh2K7aMUHqp7/1Z4l4uDBwRtJ.','','mahasiswa','pengguna','disetujui','','','',108,0,'Jakarta','2026-09-12 10:00:00'),
('Salsa Nabila','salsa@mail.com','081211110009','$2y$10$Y/jFMkd4Kqg6hUKMdyrt2OL1/mLLh2K7aMUHqp7/1Z4l4uDBwRtJ.','c4ca4238a0b923820dcc509a6f75849b','mahasiswa','pengguna','menunggu','demo_ktp.png','demo_selfie.png','demo_ktp.png',0,0,'Jakarta','2026-11-15 14:20:00');

-- Seed Request --
INSERT INTO request (id_peminta,id_kategori,nama_barang,deskripsi,tgl_mulai,tgl_sampai,catatan,status,tgl_dipasang) VALUES
(2,1,'Pita kuning 2 meter','Butuh pita kuning sekitar 2 meter untuk dekorasi presentasi tugas akhir hari Jumat. Akan dikembalikan dalam kondisi baik.','2026-11-15','2026-12-20','Bisa diambil di gedung FIK','ada_tawaran','2026-11-15 09:00:00'),
(4,2,'Tripod kamera','Untuk rekaman video profil organisasi, dipakai dua hari saja.','2026-11-20','2026-12-22','Ambil di sekretariat BEM','ada_tawaran','2026-11-16 10:00:00'),
(8,3,'Kalkulator scientific','Dipinjam untuk UAS Statistika hari Senin pagi.','2026-11-22','2026-12-24','','open','2026-11-17 11:00:00'),
(7,1,'Jas almamater ukuran L','Untuk acara wisuda kakak tingkat, dikembalikan setelah sesi foto selesai.','2026-11-23','2026-12-25','','open','2026-11-18 08:30:00'),
(6,2,'Proyektor mini','Dipakai untuk nonton bareng himpunan, satu malam.','2026-11-24','2026-12-26','','open','2026-11-18 13:00:00'),
(9,3,'Buku Basis Data (Elmasri)','Untuk belajar UAS, dipinjam seminggu.','2026-11-01','2026-11-10','','disepakati','2026-11-01 09:00:00'),
(5,2,'Kabel HDMI 5 meter','Untuk presentasi di aula, hanya beberapa jam.','2026-11-25','2026-12-28','','open','2026-11-19 09:00:00'),
(3,1,'Stand banner','Untuk booth open recruitment KSM, dua hari.','2026-11-26','2026-12-29','','open','2026-11-19 14:00:00'),
(2,3,'Buku Basis Data (Elmasri)','Dipinjam untuk referensi laporan praktikum.','2026-11-03','2026-11-10','','selesai','2026-11-02 10:00:00');

-- Seed Tawaran --
INSERT INTO tawaran (id_request,id_penawar,foto_barang,catatan,tenggat_usulan,status) VALUES
(1,3,'demo_pita.png','Pitanya masih baru, panjang 2,5 meter. Bisa serah terima di gedung FIK.','2026-12-21','diajukan'),
(1,4,'demo_pita.png','Ada pita kuning satin 2 meter bekas acara himpunan, kondisi masih bagus.','2026-12-20','diajukan'),
(1,5,'demo_pita.png','Pita kuning 3 meter, bisa diantar ke kampus sore hari.','2026-12-22','diajukan'),
(2,8,'demo_tripod.png','Tripod Manfrotto tinggi 160 cm, lengkap dengan tasnya.','2026-12-22','dipilih'),
(9,9,'demo_buku.png','Buku edisi ke-7 kondisi sampul rapi, bisa ketemu di perpustakaan.','2026-11-10','dipilih');

-- Seed Peminjaman & Bukti Foto --
INSERT INTO peminjaman (id_tawaran,id_pemilik,id_peminjam,tenggat,tgl_diserahkan,tgl_dikembalikan,status) VALUES
(4,4,8,'2026-11-22','2026-11-15 13:00:00','2026-11-21 17:30:00','sengketa'),
(5,9,2,'2026-11-10','2026-11-03 10:00:00','2026-11-10 15:00:00','selesai');

INSERT INTO bukti_foto (id_peminjaman,id_pengunggah,jenis,file_foto,tgl_unggah) VALUES
(1,4,'serah_terima','demo_tripod.png','2026-11-15 13:00:00'),
(1,8,'pengembalian','demo_tripod_rusak.png','2026-11-21 17:30:00'),
(2,9,'serah_terima','demo_buku.png','2026-11-03 10:00:00'),
(2,2,'pengembalian','demo_buku.png','2026-11-10 15:00:00');

-- Seed Jasa & Portofolio --
INSERT INTO jasa (id_penyedia,id_kategori,nama_jasa,deskripsi,harga_mulai,satuan,estimasi,status) VALUES
(6,5,'Jasa edit video presentasi','Edit video presentasi tugas, video profil organisasi, atau konten media sosial kampus. Termasuk potong, transisi, teks, musik bebas lisensi, dan color grading sederhana. File mentah dikirim lewat Google Drive.',50000,'per project','2-3 hari','aktif'),
(4,4,'Desain poster acara kampus','Desain poster webinar, open recruitment, dan feed Instagram himpunan siap cetak maupun upload.',35000,'per project','1-2 hari','aktif'),
(3,6,'Les Excel & Google Sheets','Belajar rumus dasar hingga Pivot Table, VLOOKUP/XLOOKUP, dan pembuatan grafik laporan praktikum.',40000,'per jam','1-2 jam','aktif'),
(9,5,'Fotografi wisuda','Sesi foto outdoor wisuda sekitar kampus termasuk edit warna untuk 25 foto pilihan.',150000,'per project','3-4 hari','aktif'),
(7,7,'Mentoring dasar pemrograman web','Pendampingan belajar HTML, CSS, PHP native, dan MySQL untuk tugas praktikum pemrograman web.',45000,'per jam','1-2 jam','aktif'),
(2,8,'Proofreading laporan & jurnal','Pemeriksaan tata bahasa, ejaan PUEBI, dan kerapian format laporan tugas akhir atau makalah.',25000,'per project','1-2 hari','aktif'),
(5,5,'Edit foto produk UMKM','Retouch pencahayaan dan warna foto katalog produk tugas kewirausahaan mahasiswa.',20000,'per project','1-2 hari','menunggu');

INSERT INTO portofolio_jasa (id_jasa,file_portofolio) VALUES
(1,'demo_jasa_video.png'),
(1,'demo_jasa_video_2.png'),
(1,'demo_jasa_produk.png'),
(1,'demo_jasa_wisuda.png'),
(2,'demo_jasa_poster.png'),
(3,'demo_jasa_excel.png'),
(4,'demo_jasa_wisuda.png'),
(5,'demo_jasa_web.png'),
(6,'demo_jasa_proofread.png'),
(7,'demo_jasa_produk.png');

-- Seed Pesanan Jasa --
INSERT INTO pesanan_jasa (id_jasa,id_pemesan,catatan,status,tgl_pesan) VALUES
(1,2,'Edit video presentasi kelompok durasi 4 menit, bahan sudah di Google Drive.','dikerjakan','2026-11-18 11:00:00');

-- Seed Ulasan --
INSERT INTO ulasan (id_peminjaman,id_pesanan,id_pemberi,id_penerima,rating,komentar,tgl_ulasan) VALUES
(2,NULL,2,6,5,'Hasil editnya rapi dan sesuai brief. Komunikasi lewat WhatsApp juga sangat cepat.','2026-11-12 16:00:00'),
(NULL,NULL,9,6,5,'Transisi videonya halus, revisi kecil langsung dikerjakan di hari yang sama.','2026-11-03 14:00:00'),
(NULL,NULL,2,3,5,'Barang sesuai foto, serah terima tepat waktu di gedung FIK.','2026-11-12 10:00:00'),
(NULL,NULL,4,3,4,'Overall oke dan komunikatif saat mengatur jadwal pengembalian.','2026-10-28 15:00:00'),
(NULL,NULL,3,4,5,'Desain posternya keren dan selesai sebelum deadline acara.','2026-11-05 19:00:00'),
(NULL,NULL,2,7,5,'Penjelasan PHP dan MySQL-nya mudah dipahami untuk pemula.','2026-11-10 20:00:00');

-- Seed Laporan & Sengketa (untuk Panel Admin) --
INSERT INTO laporan (id_pelapor,id_terlapor,id_peminjaman,jenis,alasan,status,tgl_laporan) VALUES
(4,8,1,'sengketa','Saat dikembalikan, salah satu kaki tripod lepas. Pada foto serah terima kondisi tripod masih utuh. Mohon ditinjau admin.','baru','2026-11-21 19:40:00'),
(9,5,NULL,'laporan_pengguna','Terlambat merespons chat saat konfirmasi jadwal pertemuan di kampus.','baru','2026-11-20 12:15:00');
