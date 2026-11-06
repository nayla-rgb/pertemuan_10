# PRAKTIKUM PEMROGRAMAN WEB I
## PERTEMUAN 10 – PHP BASIC DAN CRUD MYSQLI

### Identitas Mahasiswa
- **Nama:** Nayla Husna
- **NIM:** 25012072
- **Kelas:** 25M31
- **Program Studi:** D3 Manajemen Informatika
- **Kampus:** Politeknik Ganesha Medan

### Deskripsi Proyek
Proyek ini merupakan aplikasi pengelolaan data produk menggunakan PHP Native dan MySQLi. Aplikasi dibuat untuk menerapkan operasi CRUD (Create, Read, Update, Delete) yang terhubung dengan database MySQL.

### Teknologi yang Digunakan
- PHP Native
- MySQL
- MySQLi
- HTML dan CSS
- Visual Studio Code
- XAMPP
- phpMyAdmin

### Fitur Website
1. Menampilkan daftar produk beserta kategori.
2. Menambahkan produk baru.
3. Mengedit data produk.
4. Menghapus data produk.
5. Validasi input nama, harga, stok, dan kategori.
6. Menggunakan prepared statement untuk proses CRUD.

### Struktur File
```text
pertemuan-10/
│
├── koneksi.php
├── index.php
├── tambah.php
├── edit.php
├── hapus.php
└── README.md
```

### Database
Nama database: `web1_pertemuan09`

Tabel yang digunakan:
- `kategori`
- `produk`

### Cara Menjalankan Website
1. Aktifkan Apache dan MySQL melalui XAMPP.
2. Simpan folder proyek di dalam `htdocs`.
3. Pastikan database `web1_pertemuan09` sudah tersedia di phpMyAdmin.
4. Buka browser.
5. Masukkan alamat berikut:

`http://localhost/web1/pertemuan-10/`

### Kesimpulan
Melalui praktikum ini, mahasiswa dapat memahami cara menghubungkan PHP dengan database MySQL serta menerapkan proses CRUD untuk mengelola data produk.