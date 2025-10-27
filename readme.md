# 🔐 Implementasi Enkripsi Password pada Halaman Login dan Daftar Sederhana

## 📘 Deskripsi Proyek

Proyek ini merupakan implementasi sederhana dari sistem **login** dan **daftar akun (register)** menggunakan bahasa pemrograman **PHP** dengan **database MySQL**.  
Fokus utama proyek ini adalah penerapan **enkripsi password** untuk meningkatkan keamanan data pengguna yang tersimpan di database.

Melalui proyek ini, pengguna dapat mempelajari bagaimana cara:

- Membuat halaman register dengan fitur penyimpanan password terenkripsi.
- Membuat halaman login dengan proses verifikasi password terenkripsi.
- Menghubungkan sistem ke database menggunakan `mysqli`.
- Mengimplementasikan keamanan dasar dalam autentikasi pengguna.

---

## 🧩 Fitur Utama

- **Register User**  
  Pengguna dapat membuat akun baru. Password yang dimasukkan akan **dienkripsi menggunakan `password_hash()`** sebelum disimpan ke database. Lalu pemilihan opsi enkripsi anatara :

  - SHA-256
  - MD5
  - RC4

- **Login User**  
  Sistem akan memverifikasi kredensial pengguna menggunakan **`password_verify()`** untuk mencocokkan password terenkripsi.

- **Validasi Input**  
  Pemeriksaan dasar terhadap form input untuk menghindari data kosong atau tidak valid.

- **Koneksi Database Modular**  
  Menggunakan file koneksi terpisah (`koneksi.php`) agar mudah digunakan kembali di berbagai file lain.

---

## 🧠 Teknologi yang Digunakan

| Komponen                       | Deskripsi                                 |
| ------------------------------ | ----------------------------------------- |
| **Bahasa Pemrograman**         | PHP 8.x                                   |
| **Database**                   | MySQL                                     |
| **Server**                     | Apache (via XAMPP)                        |
| **Enkripsi Password**          | `password_hash()` dan `password_verify()` |
| **Desain Tampilan (Opsional)** | HTML, CSS (Bootstrap)                     |

---

## 💻Demo Project

👉 **[Lihat Demo Langsung di sini](https://enkripsilogin.infinityfreeapp.com)**
