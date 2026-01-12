# Bengkel JD – Sistem Informasi Bengkel Kendaraan

Bengkel JD adalah aplikasi berbasis web yang digunakan untuk membantu pengelolaan operasional bengkel kendaraan, mulai dari pencatatan layanan servis, transaksi, hingga laporan.  
Aplikasi ini dikembangkan untuk meningkatkan efisiensi, akurasi data, dan kemudahan monitoring aktivitas bengkel.

---

## 🚀 Fitur Utama

- 🔐 **Autentikasi Pengguna**
  - Login sistem untuk mengakses aplikasi
- 🧾 **Manajemen Transaksi**
  - Pencatatan transaksi servis dan order
  - Riwayat transaksi tersimpan rapi
- 🛠️ **Manajemen Layanan Bengkel**
  - Pencatatan layanan servis kendaraan
- 📊 **Invoice**
  - Rekap data transaksi
  - Ekspor laporan (PDF)
- 👥 **Multi Role User**
  - Admin
  - Kasir
  - Owner

---

## 🧩 Teknologi yang Digunakan

- **Framework** : Laravel
- **Bahasa Pemrograman** : PHP
- **Database** : MySQL
- **Frontend** : Blade Template
- **Version Control** : Git & GitHub
- **Web Server** : Apache (XAMPP)

---

## 🖥️ Screenshot Aplikasi

> 📸 *Screenshot akan ditambahkan*

Landing Page
<img width="1847" height="973" alt="image" src="https://github.com/user-attachments/assets/d1f8e9a8-c257-4812-b52e-3aaf1ff6232a" />
Halaman Login
<img width="1734" height="961" alt="image" src="https://github.com/user-attachments/assets/50e53aef-5063-4119-8f1f-2494e4a04e54" />
 
Dashboard Admin
<img width="1845" height="984" alt="image" src="https://github.com/user-attachments/assets/d7f6ffac-6f3c-4692-86bc-c7d40e627865" />

Halaman Transaksi
<img width="1838" height="978" alt="image" src="https://github.com/user-attachments/assets/1fb7febf-3a2c-4a47-ad90-623c4d302a5c" />

Invoice
<img width="1585" height="961" alt="image" src="https://github.com/user-attachments/assets/453a3f14-81c3-4e60-a984-23a7b0a17b94" />
  

---

## ⚙️ Instalasi & Konfigurasi

1. Clone repository:
   ```bash
   git clone https://github.com/jfridanil/bengkelJD.git

   cd (nama project)
   composer install
   php artisan key:generate
   php artisan migrate
   php artisan serve
