# Praktikum 10: PHP OOP dan Framework Modular (`Lab10Web`)

**Nama:** Dio Surya Pratama  
**NIM:** 312510484  
**Kelas:** I253C  
**Program Studi:** Teknik Informatika – Fakultas Teknik, Universitas Pelita Bangsa  

---

## 1. Deskripsi Project

Project ini merupakan implementasi konsep **Object-Oriented Programming (OOP)** pada PHP yang dikembangkan menjadi kerangka **Aplikasi Web Modular** sederhana. Materi dan fitur yang diimplementasikan meliputi:
- Penerapan *class*, *object*, *property*, *method*, *constructor* (`__construct`), serta *visibility* (`public`, `private`, `protected`).
- Pembuatan *Class Library* yang dapat digunakan kembali (*reusable*), yaitu `Form.php` (generator elemen form dinamis) dan `Database.php` (koneksi MySQLi dengan *prepared statement* untuk mencegah SQL Injection).
- Arsitektur aplikasi modular yang memisahkan `class/`, `module/`, `template/` (`header`, `sidebar`, `footer`), dan `config.php`.
- Penerapan *Front Controller* (`index.php`), *whitelist routing*, halaman error `404`, serta *clean URL rewrite* menggunakan `.htaccess`.

---

## 2. Kebutuhan Perangkat

- **Web Server & PHP:** XAMPP / Apache 2.4 dengan PHP 8.x (aktif `mod_rewrite` dan ekstensi `mysqli`)
- **Database:** MySQL / MariaDB & phpMyAdmin
- **Code Editor:** Visual Studio Code
- **Web Browser:** Google Chrome / Microsoft Edge

---

## 3. Instalasi dan Konfigurasi Database

### A. Instalasi Project
1. Pastikan modul **Apache** dan **MySQL** dalam status aktif (*Running*) pada **XAMPP Control Panel**.
2. Clone atau salin folder project ini ke dalam direktori `htdocs` XAMPP (`C:\xampp\htdocs\lab10_php_oop`).
3. Pastikan modul `mod_rewrite` aktif di Apache agar aturan pada file `.htaccess` berjalan.

### B. Konfigurasi Database
1. Buka `http://localhost/phpmyadmin`, masuk ke tab **SQL**, lalu jalankan *query* berikut untuk membuat database dan tabel `users`:
   ```sql
   CREATE DATABASE IF NOT EXISTS latihan_oop;
   USE latihan_oop;

   CREATE TABLE users (
       id INT AUTO_INCREMENT PRIMARY KEY,
       nama VARCHAR(100) NOT NULL,
       email VARCHAR(120) NOT NULL UNIQUE
   );
   ```
2. Sesuaikan pengaturan koneksi pada file `config.php`:
   ```php
   <?php
   $config = [
       "host"     => "localhost",
       "username" => "root",
       "password" => "",
       "db_name"  => "latihan_oop"
   ];
   ?>
   ```

---

## 4. Struktur Folder

```text
lab10_php_oop/
├── .htaccess               # Aturan URL rewrite Apache ke index.php
├── config.php              # Konfigurasi kredensial database
├── index.php               # Front Controller & Whitelist Router
├── mobil.php               # Praktik dasar Class & Object (Mobil)
├── mahasiswa.php           # Latihan 1: Class Mahasiswa & independensi object
├── form_input.php          # Latihan 2: Penggunaan Class Form dinamis
├── simpan_form.php         # Latihan 2: Pemrosesan POST & escaping HTML
├── tes_db.php              # Latihan 3: Pengujian koneksi Class Database
├── tambah_user.php         # Integrasi Class Form dan Class Database
├── class/
│   ├── Database.php        # Class Library operasi database (Prepared Statement)
│   └── Form.php            # Class Library generator form HTML dinamis
├── module/
│   └── user/
│       ├── index.php       # Halaman tampil daftar pengguna (Read)
│       ├── tambah.php      # Halaman tambah pengguna (Create)
│       ├── ubah.php        # Halaman ubah pengguna (Update)
│       └── hapus.php       # Proses hapus pengguna (Delete)
├── template/
│   ├── header.php          # Komponen kepala dokumen HTML & CSS layout
│   ├── sidebar.php         # Komponen navigasi samping
│   └── footer.php          # Komponen penutup dokumen HTML
└── screenshots/            # Dokumentasi hasil pengujian praktikum
```

---

## 5. Daftar Route Aplikasi Modular

Aplikasi menggunakan *whitelist routing* melalui `index.php` dengan pola URL `http://localhost/lab10_php_oop/{module}/{page}`:

| URL Route | File Tujuan | Keterangan |
| :--- | :--- | :--- |
| `/lab10_php_oop/` atau `/lab10_php_oop/user/index` | `module/user/index.php` | Menampilkan seluruh data pengguna dari database |
| `/lab10_php_oop/user/tambah` | `module/user/tambah.php` | Menampilkan form tambah pengguna dan menyimpan data baru |
| `/lab10_php_oop/user/ubah?id={id}` | `module/user/ubah.php` | Menampilkan form edit dengan data awal dan memperbarui data |
| `/lab10_php_oop/user/hapus?id={id}` | `module/user/hapus.php` | Menghapus data pengguna berdasarkan `id` lalu *redirect* ke index |
| `/lab10_php_oop/{route-tidak-terdaftar}` | *Response HTTP 404* | Menampilkan pesan `404 Modul atau halaman tidak ditemukan` |

---

## 6. Langkah Pengujian dan Dokumentasi Screenshot

### A. Praktik Class `Mobil` & Latihan 1 (`Mahasiswa`)
Mengakses `http://localhost/lab10_php_oop/mobil.php` dan `http://localhost/lab10_php_oop/mahasiswa.php` untuk membuktikan pembuatan beberapa *object* dari satu *class* bersifat independen.

![Class Mobil] <img width="1366" height="768" alt="Screenshot (235)" src="https://github.com/user-attachments/assets/2fe01b4f-758c-45d0-93e2-3a973c467901" />

![Latihan 1 Mahasiswa] <img width="1366" height="768" alt="Screenshot (236)" src="https://github.com/user-attachments/assets/6892cbc2-97f4-4913-8f7c-d59909c4d93a" />


### B. Class `Form` & Penggunaan `Form` (Latihan 2)
Mengakses `http://localhost/lab10_php_oop/form_input.php` untuk menguji rendering field `text`, `date`, `password`, `radio`, `select`, `checkbox`, dan `textarea` beserta nilai *default*, lalu mengirim data ke `simpan_form.php`.

![Form Input Mahasiswa] <img width="1366" height="768" alt="Screenshot (238)" src="https://github.com/user-attachments/assets/f0968861-dd11-45ed-93b8-3a70f0b6d277" />

![Pengisian Form Mahasiswa] <img width="1366" height="768" alt="Screenshot (239)" src="https://github.com/user-attachments/assets/a366afb1-01b7-4fa2-b37b-1781f3945218" />

![Hasil Input Form] <img width="1366" height="768" alt="Screenshot (240)" src="https://github.com/user-attachments/assets/26f754bc-54e7-4383-aafb-9b66df00ac85" />


### C. Koneksi `Database` (Latihan 3) & Integrasi Form-Database
Mengakses `http://localhost/lab10_php_oop/tes_db.php` untuk memverifikasi koneksi MySQLi serta `tambah_user.php` untuk menguji penyimpanan data dari form ke tabel `users`.

![Koneksi Database Berhasil] <img width="1366" height="768" alt="Screenshot (242)" src="https://github.com/user-attachments/assets/8d752c23-1175-45f1-a1dc-0ee2e9b774f9" />

![Integrasi Form dan Database] <img width="1366" height="768" alt="Screenshot (243)" src="https://github.com/user-attachments/assets/befc8367-cce1-462b-88e5-31eaa5e44654" />

### D. Struktur Direktori, Template & Routing (404)
Menguji pemisahan layout (`header`, `sidebar`, `footer`) serta menguji rute tidak terdaftar pada `http://localhost/lab10_php_oop/admin/rahasia` untuk memastikan router mengembalikan status `404`.

![Struktur Direktori](screenshots/struktur_direktori.jpg)
![Routing 404] <img width="1366" height="768" alt="Screenshot (251)" src="https://github.com/user-attachments/assets/8491a622-3a4b-4acb-8250-7d645b8f27e6" />


### E. Hasil Pengujian CRUD Modular
1. **Read (`user/index`):** Menampilkan daftar data user yang tersimpan di database.  
   ![Daftar User] <img width="1366" height="768" alt="Screenshot (244)" src="https://github.com/user-attachments/assets/c706f53f-d5d6-4c84-80b0-4b92f9f6affb" />

2. **Create (`user/tambah`):** Menambahkan data user baru melalui form modular hingga tampil di tabel.  
   ![Tambah User] <img width="1366" height="768" alt="Screenshot (245)" src="https://github.com/user-attachments/assets/8b1e7c48-0509-4ad3-9030-06de588c16c6" />

   ![Hasil Tambah User] <img width="1366" height="768" alt="Screenshot (246)" src="https://github.com/user-attachments/assets/7e8377f4-6d85-43e9-97fa-ee657d8e7bc5" />

3. **Update (`user/ubah?id=1`):** Mengubah data pengguna yang dipilih dengan nilai awal otomatis terisi di form.  
   ![Ubah User] <img width="1366" height="768" alt="Screenshot (247)" src="https://github.com/user-attachments/assets/b78646f1-48d2-4d20-8176-848a551260ac" />

   ![Hasil Ubah User] <img width="1366" height="768" alt="Screenshot (248)" src="https://github.com/user-attachments/assets/8b361564-cefa-429e-badc-7f757b4f3a88" />

4. **Delete (`user/hapus?id=...`):** Konfirmasi penghapusan data dan pembaruan daftar tabel setelah data dihapus.  
   ![Konfirmasi Hapus User] <img width="1366" height="768" alt="Screenshot (249)" src="https://github.com/user-attachments/assets/0cfef739-398a-476f-8567-dbdb2d9059c8" />

   ![Hasil Hapus User] <img width="1366" height="768" alt="Screenshot (250)" src="https://github.com/user-attachments/assets/ed3d71a0-7089-4951-be9d-88f3c2abaae7" />


---

## 7. Kendala dan Solusi Selama Praktikum

| No | Kendala yang Ditemui | Penyebab | Solusi yang Dilakukan |
| :--- | :--- | :--- | :--- |
| 1 | Muncul error `404 Not Found` saat mengakses `http://localhost/lab10_php_oop/form_input.php` (`Screenshot (237).jpg`). | File `form_input.php` tersimpan di lokasi direktori yang salah / belum berada di folder utama `lab10_php_oop/`. | Memindahkan dan memastikan file `form_input.php` serta `simpan_form.php` berada tepat di root folder `C:\xampp\htdocs\lab10_php_oop\`. |
| 2 | Muncul pesan `Error: Unknown database 'latihan_oop'` saat menjalankan `tes_db.php` (`Screenshot (241).jpg`). | Konfigurasi `config.php` sudah mengarah ke `latihan_oop`, namun skema database belum dibuat pada server MySQL. | Membuka `phpMyAdmin` dan mengeksekusi perintah `CREATE DATABASE latihan_oop;` beserta `CREATE TABLE users (...)`. |
| 3 | Kesalahan penulisan sintaks pada contoh kode di dokumen modul (seperti `_construct`, `_DIR_`, dan tanda `=` yang hilang). | Kesalahan format penulisan (*typo*) pada dokumen PDF modul praktikum. | Menyesuaikan penulisan menjadi konstanta dan *magic method* PHP yang valid (`__construct`, `__DIR__`) serta melengkapi operator penugasan. |
