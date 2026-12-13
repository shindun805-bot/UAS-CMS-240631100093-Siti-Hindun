# PengeluaranKu — Catatan Pengeluaran Mahasiswa

Aplikasi web untuk mencatat pengeluaran harian mahasiswa (tanggal, kategori, keterangan, dan nominal),
lengkap dengan validasi form, pesan notifikasi, dan rekap total per kategori.

Proyek UAS **Pemrograman CMS** — Program Studi Pendidikan Informatika, Universitas Trunojoyo Madura,
Gasal 2026/2027.

| | |
|---|---|
| Nama | Siti Hindun |
| NIM | 240631100093 |
| Kelas | 5C |
| Dosen | Krisna Raditya Pratama, M.Pd. |
| Tema | Aplikasi Pencatatan Pengeluaran Mahasiswa |

**Repositori:** https://github.com/shindun805-bot/UAS-CMS-240631100093-Siti-Hindun 

## Tampilan Aplikasi

<img width="1917" height="917" alt="Screenshot 2026-12-13 220312" src="https://github.com/user-attachments/assets/098117f9-7759-4eb1-badb-ba360dc3f3e7" />

## Latar Belakang

Mahasiswa sering tidak tahu ke mana uang jajan habis karena pengeluaran kecil tidak dicatat.
Aplikasi ini dibuat agar pencatatan menjadi cepat dan hasilnya bisa dilihat per kategori,
sehingga pos yang paling boros mudah dikenali.

## Teknologi

- **CodeIgniter 3** (3.1.13) — pola MVC
- **PHP** 8.1
- **MySQL / MariaDB** (lewat XAMPP / phpMyAdmin)
- **Bootstrap 5.3** (CDN) dan CSS kustom (`assets/css/tema.css`)
- Font **Fraunces** dan **DM Sans** (Google Fonts)

## Fitur

**Fitur wajib sesuai soal UAS**

- Halaman utama berisi nama aplikasi, jumlah catatan, dan total pengeluaran
- **Create** — form tambah pengeluaran
- **Read** — daftar pengeluaran dari database MySQL, urut dari tanggal terbaru
- **Update** — form ubah dengan data lama terisi otomatis
- **Delete** — konfirmasi sebelum data dihapus
- Validasi di sisi server: semua kolom wajib diisi, jumlah harus angka lebih dari 0
- Pesan sukses setelah data ditambahkan, diubah, atau dihapus (flashdata)
- Tampilan responsif dengan Bootstrap (laptop dan ponsel)
- Struktur kode mengikuti pola MVC CodeIgniter 3

**Fitur tambahan**

- **Rekap per kategori**: jumlah transaksi, total, dan persentase tiap kategori dalam batang progres
- Kategori: Makan, Transport, Kuliah, Hiburan, Lainnya
- Tampilan yang konsisten di semua halaman lewat satu file CSS dan footer terpisah
- URL bersih tanpa `index.php` (memakai `.htaccess`)

## Struktur Tabel

Database: `db_pengeluaran` — Tabel: `pengeluaran`

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT, AUTO_INCREMENT | Primary key |
| tanggal | DATE | Tanggal pengeluaran |
| kategori | VARCHAR(50) | Makan, Transport, Kuliah, Hiburan, Lainnya |
| keterangan | VARCHAR(255) | Deskripsi pengeluaran |
| jumlah | DECIMAL(12,2) | Nominal pengeluaran (rupiah) |
| created_at | TIMESTAMP | Waktu data dibuat (otomatis) |

## Struktur Folder (bagian yang dibuat)

```
pengeluaran_mahasiswa/
├── application/
│   ├── config/
│   │   ├── autoload.php          # memuat database, session, helper url dan form
│   │   ├── config.php            # base_url, index_page kosong
│   │   ├── database.php          # koneksi ke db_pengeluaran
│   │   └── routes.php            # default_controller = pengeluaran/beranda
│   ├── controllers/
│   │   └── Pengeluaran.php       # beranda, index, tambah, edit, hapus, rekap
│   ├── models/
│   │   └── Pengeluaran_model.php # get_all, get_by_id, insert, update, delete, total, rekap_kategori
│   └── views/pengeluaran/
│       ├── beranda.php           # halaman utama
│       ├── index.php             # daftar data
│       ├── form.php              # form tambah dan ubah
│       ├── rekap.php             # rekap per kategori
│       └── footer.php            # footer yang dipakai semua halaman
├── assets/
│   └── css/tema.css              # gaya tampilan
├── database/
│   └── db_pengeluaran.sql        # struktur tabel + data contoh
├── docs/
│   ├── DOKUMENTASI.md
│   └── screenshots/
├── system/                       # inti CodeIgniter 3 (tidak diubah)
├── .htaccess                     # menghilangkan index.php dari URL
├── index.php
└── README.md
```

## Instalasi

1. **Unduh repositori ini** (*Code → Download ZIP* atau `git clone`), lalu ekstrak.
2. **Pindahkan foldernya** ke `htdocs` XAMPP dengan nama `pengeluaran_mahasiswa`:
   `C:\xampp\htdocs\pengeluaran_mahasiswa`
3. **Jalankan Apache dan MySQL** dari XAMPP Control Panel.
4. **Import database**: buka <http://localhost/phpmyadmin> → buat database `db_pengeluaran`
   → tab **Import** → pilih `database/db_pengeluaran.sql` → **Kirim**.
5. **Cek koneksi** di `application/config/database.php` (default XAMPP: user `root`, password kosong):
   ```php
   'hostname' => 'localhost',
   'username' => 'root',
   'password' => '',
   'database' => 'db_pengeluaran',
   ```
6. **Cek `application/config/config.php`**:
   ```php
   $config['base_url']   = 'http://localhost/pengeluaran_mahasiswa/';
   $config['index_page'] = '';
   ```
7. **Aktifkan mod_rewrite** (agar URL tanpa `index.php`): di `httpd.conf` XAMPP pastikan
   `LoadModule rewrite_module modules/mod_rewrite.so` tidak diberi tanda `#`, dan pada blok
   `<Directory "C:/xampp/htdocs">` tertulis `AllowOverride All`. Restart Apache setelahnya.
8. **Buka** <http://localhost/pengeluaran_mahasiswa/>.

> Jika rewrite tidak bisa diaktifkan, ubah `$config['index_page'] = 'index.php';` lalu akses lewat
> `http://localhost/pengeluaran_mahasiswa/index.php`.
> Bootstrap dan font dimuat dari CDN, jadi komputer perlu terhubung ke internet.
> Saat mengisi kolom jumlah, tulis angka **tanpa titik** (contoh: `20000`).

### URL penting

| Halaman | URL |
|---|---|
| Beranda | `http://localhost/pengeluaran_mahasiswa/` |
| Daftar pengeluaran | `http://localhost/pengeluaran_mahasiswa/pengeluaran` |
| Tambah pengeluaran | `http://localhost/pengeluaran_mahasiswa/pengeluaran/tambah` |
| Ubah pengeluaran | `http://localhost/pengeluaran_mahasiswa/pengeluaran/edit/{id}` |
| Hapus pengeluaran | `http://localhost/pengeluaran_mahasiswa/pengeluaran/hapus/{id}` |
| Rekap per kategori | `http://localhost/pengeluaran_mahasiswa/pengeluaran/rekap` |

## Alur MVC (contoh: tambah data)

1. Pengguna membuka `/pengeluaran/tambah`, **Controller** `tambah()` menampilkan **View** `form.php`.
2. Form dikirim (POST) ke URL yang sama, lalu `form_validation` memeriksa aturan di `_rules()`.
3. Jika tidak valid, form tampil kembali dengan pesan kesalahan dan isian tetap terjaga (`set_value`).
4. Jika valid, Controller memanggil `Pengeluaran_model->insert()` yang menyimpan data ke MySQL.
5. Controller menyimpan pesan lewat `set_flashdata`, lalu `redirect('pengeluaran')`.
6. View `index.php` menampilkan data terbaru beserta pesan sukses.

## Pengujian

| No | Skenario | Hasil |
|---|---|---|
| 1 | Buka halaman utama | Muncul nama aplikasi, jumlah catatan, dan total pengeluaran |
| 2 | Buka daftar pengeluaran | Data tampil dari database, urut tanggal terbaru |
| 3 | Tambah data dengan semua kolom kosong | Muncul pesan "wajib diisi" pada kolom yang kosong |
| 4 | Tambah data dengan jumlah 0 atau huruf | Ditolak dengan pesan jumlah harus angka lebih dari 0 |
| 5 | Tambah data dengan isian lengkap | Tersimpan, muncul pesan "Data berhasil ditambahkan." |
| 6 | Ubah data | Form terisi data lama, perubahan tersimpan, muncul pesan sukses |
| 7 | Hapus data lalu pilih Batal | Data tetap ada |
| 8 | Hapus data lalu pilih OK | Data terhapus, muncul pesan "Data berhasil dihapus." |
| 9 | Buka halaman rekap | Total per kategori dan persentase sesuai data |
| 10 | Hapus semua data | Tabel menampilkan "Belum ada data pengeluaran." |
| 11 | Buka di ukuran layar ponsel | Tabel dapat digeser, tampilan tetap rapi |

## Sumber & Bantuan

- Framework: CodeIgniter 3 (British Columbia Institute of Technology, lisensi MIT)
- Tampilan: Bootstrap 5.3 (lisensi MIT), font Fraunces dan DM Sans (Google Fonts, OFL)
- **Bantuan AI**: kerangka kode, validasi, tampilan, dan dokumentasi disusun dengan bantuan
  Claude (Anthropic), kemudian dipelajari, diuji, dan disesuaikan oleh penulis. Penulis memahami
  dan dapat menjelaskan alur kode saat demonstrasi.
- Seluruh data di `db_pengeluaran.sql` adalah data contoh (dummy).