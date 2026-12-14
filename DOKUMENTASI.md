# Dokumentasi — PengeluaranKu (Catatan Pengeluaran Mahasiswa)

Dokumentasi singkat proyek UAS **Pemrograman CMS**, Program Studi Pendidikan Informatika,
Universitas Trunojoyo Madura, Gasal 2026/2027.

| | |
|---|---|
| Nama | Siti Hindun |
| NIM | 240631100093 |
| Kelas | 5C |
| Dosen | Krisna Raditya Pratama, M.Pd. |
| Tema | Aplikasi Pencatatan Pengeluaran Mahasiswa |

> Letakkan file ini di folder `docs/`. Gambar dipanggil dari `docs/screenshot/`.

---

## 1. Deskripsi Masalah

Mahasiswa sering merasa uang jajan cepat habis tetapi tidak tahu habisnya untuk apa. Pengeluaran kecil
seperti makan, bensin, atau fotokopi jarang dicatat, sehingga sulit mengetahui pos mana yang paling boros.
Pencatatan di buku atau catatan ponsel juga tidak terstruktur dan sulit direkap.

## 2. Tujuan Aplikasi

1. Membantu mahasiswa mencatat pengeluaran harian dengan cepat (tanggal, kategori, keterangan, nominal).
2. Menyimpan data di database MySQL agar rapi dan mudah dicari kembali.
3. Menampilkan total pengeluaran dan rekap per kategori sehingga pengguna tahu pos yang paling boros.
4. Menerapkan CRUD, validasi, dan pola MVC pada CodeIgniter 3 sesuai tujuan pembelajaran mata kuliah.

## 3. Fitur

**Fitur wajib sesuai soal**

| No | Fitur | Keterangan |
|---|---|---|
| 1 | Halaman utama | Nama aplikasi, jumlah catatan, dan total pengeluaran |
| 2 | Daftar data | Diambil dari MySQL, urut tanggal terbaru, dilengkapi total |
| 3 | Tambah data | Form tanggal, kategori, keterangan, jumlah |
| 4 | Ubah data | Form terisi otomatis dengan data lama |
| 5 | Hapus data | Dialog konfirmasi sebelum data dihapus |
| 6 | Validasi | Kolom wajib diisi, jumlah harus angka lebih dari 0 |
| 7 | Pesan notifikasi | Muncul setelah data ditambahkan, diubah, atau dihapus |
| 8 | Responsif | Bootstrap 5, tabel dapat digeser di layar kecil |
| 9 | Struktur MVC | Model, View, dan Controller terpisah |

**Fitur tambahan**

- Halaman **rekap per kategori**: jumlah transaksi, total, dan persentase dalam bentuk batang progres.
- Tampilan kustom (CSS sendiri, font Fraunces dan DM Sans) dengan footer yang dipakai semua halaman.
- URL bersih tanpa `index.php` melalui `.htaccess`.

## 4. Struktur Tabel

Database: `db_pengeluaran` — Tabel: `pengeluaran`

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT, AUTO_INCREMENT | Primary key |
| tanggal | DATE | Tanggal pengeluaran |
| kategori | VARCHAR(50) | Makan, Transport, Kuliah, Hiburan, Lainnya |
| keterangan | VARCHAR(255) | Deskripsi pengeluaran |
| jumlah | DECIMAL(12,2) | Nominal pengeluaran (rupiah) |
| created_at | TIMESTAMP | Waktu data dibuat (otomatis) |

```sql
CREATE TABLE pengeluaran (
  id INT AUTO_INCREMENT PRIMARY KEY,
  tanggal DATE NOT NULL,
  kategori VARCHAR(50) NOT NULL,
  keterangan VARCHAR(255),
  jumlah DECIMAL(12,2) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

## 5. Struktur MVC

| Komponen | File | Tugas |
|---|---|---|
| Model | `application/models/Pengeluaran_model.php` | Query database: `get_all`, `get_by_id`, `insert`, `update`, `delete`, `total`, `rekap_kategori` |
| Controller | `application/controllers/Pengeluaran.php` | Mengatur alur: `beranda`, `index`, `tambah`, `edit`, `hapus`, `rekap` |
| View | `application/views/pengeluaran/` | `beranda.php`, `index.php`, `form.php`, `rekap.php`, `footer.php` |

Pembacaan URL: `/pengeluaran/edit/3` berarti Controller `Pengeluaran`, method `edit`, dengan id `3`.

**Alur menambah data**

1. Pengguna membuka `/pengeluaran/tambah`, Controller menampilkan `form.php`.
2. Form dikirim (POST), lalu `form_validation` memeriksa aturan.
3. Jika tidak valid, form tampil kembali dengan pesan kesalahan dan isian tetap terjaga.
4. Jika valid, Model menjalankan `insert()` ke MySQL.
5. Pesan sukses disimpan lewat flashdata, lalu pengguna dialihkan (`redirect`) ke daftar data.
6. `index.php` menampilkan data terbaru beserta pesan sukses.

## 6. Tangkapan Layar

### 6.1 Halaman utama

![Halaman utama](screenshot/beranda.png)

Menampilkan nama aplikasi, jumlah catatan, total pengeluaran, dan tiga langkah penggunaan.

### 6.2 Daftar data (Read)

![Daftar data pengeluaran](screenshot/dataPengeluaran.png)

Data diambil dari database dan diurutkan dari tanggal terbaru, lengkap dengan total di bagian bawah.

### 6.3 Tambah data (Create)

![Form tambah](screenshot/tambah.png)

### 6.4 Validasi form

![Pesan validasi](screenshot/validasi.png)

Kolom yang dikosongkan memunculkan pesan "wajib diisi".

### 6.5 Pesan sukses setelah menambah data

![Pesan sukses tambah](screenshot/validasitambah.png)

### 6.6 Ubah data (Update)

![Form ubah](screenshot/edit.png)

Form terisi otomatis dengan data lama.

![Pesan sukses ubah](screenshot/validasiedit.png)

### 6.7 Hapus data (Delete)

![Konfirmasi hapus](screenshot/konfirmasi.png)

Dialog konfirmasi muncul sebelum data dihapus.

![Pesan sukses hapus](screenshot/hapus.png)

### 6.8 Rekap per kategori

![Rekap per kategori](screenshot/rekap.png)

Total, jumlah transaksi, dan persentase tiap kategori.

## 7. Pengujian

| No | Skenario | Hasil |
|---|---|---|
| 1 | Membuka halaman utama | Tampil jumlah catatan dan total pengeluaran |
| 2 | Membuka daftar data | Data tampil dari database |
| 3 | Menambah data dengan kolom kosong | Muncul pesan "wajib diisi" |
| 4 | Menambah data dengan jumlah 0 atau huruf | Ditolak dengan pesan kesalahan |
| 5 | Menambah data lengkap | Tersimpan dan muncul pesan sukses |
| 6 | Mengubah data | Data lama terisi, perubahan tersimpan |
| 7 | Menghapus data lalu memilih Batal | Data tetap ada |
| 8 | Menghapus data lalu memilih OK | Data terhapus, muncul pesan sukses |
| 9 | Membuka halaman rekap | Total per kategori dan persentase sesuai data |
| 10 | Membuka di ukuran layar kecil | Tabel dapat digeser, tampilan tetap rapi |

## 8. Keterbatasan dan Pengembangan

- Belum ada login, sehingga semua pengguna dapat mengubah data.
- Penghapusan masih memakai tautan GET; perbaikan yang lebih aman adalah POST dengan token CSRF.
- Belum ada pencarian, filter per bulan, dan pagination.

## 9. Penggunaan Bantuan AI

Pengembangan aplikasi ini dibantu oleh Claude (Anthropic) untuk penyusunan kerangka kode, validasi,
tampilan, dan pemecahan masalah konfigurasi. Seluruh kode kemudian dipelajari, diuji, dan disesuaikan
oleh penulis, dan penulis dapat menjelaskan alur kode saat demonstrasi.
