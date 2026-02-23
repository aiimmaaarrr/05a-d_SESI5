# 📚 Quiz Evaluasi: Controller & Routing (Modul 5) 
**Mata Kuliah:** Pemrograman Web Lanjut (Laravel 12)   
**Nama:** Aimar Trophy Sudrajat   
**NIM:** 43240335
**Kampus:** STMIK IKMI Cirebon 

 ## 🎯 Konsep yang Dipahami
- Pemisahan logika dari file route (Clean Architecture)
- Penggunaan Controller sebagai pengatur alur aplikasi
- Data binding antara Controller dan Blade
- URL parameter binding
- Standarisasi CRUD menggunakan Resource Controller

  ## 📂 Struktur Folder Penting
app/Http/Controllers/
├── InfoController.php
├── ProdukController.php
├── KategoriController.php
└── BukuController.php

resources/views/
├── info_dosen.blade.php
├── detail_mahasiswa.blade.php
└── perpus_index.blade.php
 
## 🛠️ Tugas yang Dikerjakan 
Penyelesaian seluruh rangkaian praktikum dan kuis evaluasi dengan rincian sebagai berikut:
1. **Pembuatan Controller Dasar:** Membuat `InfoController` menggunakan Artisan dan menghubungkannya ke route.
2. **Method & Routing:** Mengimplementasikan method `halo()` dan `kampus()` serta mendaftarkan rute `/halo` dan `/ikmi`.
3. **Data Binding ke View:** Mengirim variabel dan array dari Controller ke file Blade menggunakan associative array.
4. **Blade Rendering:** Menampilkan data menggunakan sintaks `{{ }}` dan perulangan `@foreach`.
5. **Controller Parameter:** Menggunakan parameter URL seperti `/mahasiswa/{nama}` untuk menampilkan data dinamis.
6. **Multiple Parameters:** Mengimplementasikan dua parameter sekaligus (`{nama}/{nim}`) dan menangani error jika parameter tidak lengkap.
7. **Resource Controller:** Membuat `ProdukController` dengan flag `--resource` untuk menghasilkan 7 method CRUD standar.
8. **Resource Routing:** Mendaftarkan `Route::resource()` untuk menghasilkan routing otomatis.
9. **Route Inspection:** Menggunakan `php artisan route:list` untuk memverifikasi rute yang dihasilkan.

📚 Quiz Evaluasi – Sistem Informasi Perpustakaan
Implementasi fitur katalog sederhana dengan detail berikut:
1. **Resource Controller:** Membuat `BukuController` untuk manajemen koleksi perpustakaan.
2. **Resource Routing:** Mendaftarkan rute tunggal `/koleksi` yang mencakup 7 method standar CRUD.
3. **Data Binding:** Mengirim data array judul buku dari Controller ke View menggunakan Laravel Blade.
4. **Dynamic URL:** Mengimplementasikan parameter ID pada method `show` untuk menampilkan detail buku secara dinamis.

## 🚀 Cara Menjalankan Proyek 
Untuk memeriksa hasil pekerjaan, silakan ikuti langkah berikut: 
 
### 1️⃣ Menjalankan Server Laravel

Pastikan berada di folder project, lalu jalankan:
```bash
php artisan serve
```

Secara default, aplikasi akan berjalan di:
```
http://127.0.0.1:8000
```

### 2️⃣ Halaman Daftar Buku

Akses URL berikut di browser:
```
http://localhost:8000/koleksi
```

**Output:**
<img width="1919" height="948" alt="image" src="https://github.com/user-attachments/assets/8e5eca46-358d-488d-a6b6-e6821c052abd" />


### 3️⃣ Halaman Detail Buku

Akses URL dengan parameter ID:
```
http://localhost:8000/koleksi/{id}
```

Contoh:
```
http://localhost:8000/koleksi/101
```

**Output:**
Menampilkan teks:
```
Anda sedang melihat detail buku dengan Kode: 101
```

ID dapat diganti dengan nilai lain untuk menghasilkan tampilan dinamis.


### 4️⃣ Cek Daftar Rute

Untuk memastikan Resource Route telah terdaftar dengan benar, jalankan:
```bash
php artisan route:list --path=koleksi
```

Perintah ini akan menampilkan seluruh rute CRUD yang otomatis dibuat oleh `Route::resource()`.



