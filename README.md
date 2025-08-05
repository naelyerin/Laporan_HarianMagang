# 📋 **Panduan Lengkap Instalasi & Penggunaan Sistem Laporan Magang**

## 🎯 **Apa itu Sistem Laporan Magang?**

Sistem ini adalah aplikasi web berbasis Laravel untuk mengelola laporan harian magang mahasiswa. Fitur utama:
- ✅ **Mahasiswa**: Buat, lihat, hapus laporan harian
- ✅ **Dosen/Admin**: Review, approve/reject laporan
- ✅ **Admin**: Kelola user, analytics, export data

---

## 🛠️ **Langkah 1: Persiapan Sistem**

### **1.1 Install Software yang Diperlukan**

**A. XAMPP/Laragon (Pilih salah satu):**
- **XAMPP**: Download dari [apachefriends.org](https://www.apachefriends.org/)
- **Laragon**: Download dari [laragon.dev](https://laragon.dev/) *(Rekomendasi)*

**B. Composer:**
- Download dari [getcomposer.org](https://getcomposer.org/)
- Install dengan default settings

**C. Git:**
- Download dari [git-scm.com](https://git-scm.com/)
- Install dengan default settings

**D. Code Editor:**
- **VS Code**: Download dari [code.visualstudio.com](https://code.visualstudio.com/)
- Install extension: PHP, Laravel, Bootstrap

---

## 📥 **Langkah 2: Setup Proyek**

### **2.1 Extract & Letakkan Proyek**
```bash
# Buka file eksplore
C:\xampp\htdocs\    # Jika pakai XAMPP
# atau
C:\laragon\www\     # Jika pakai Laragon

# Extract file ZIP yang diberikan teman
# 1. Extract file ZIP ke folder: laporan-magang
# 2. copy laporan-magang ke dalam htdocs xampp atau www laragon
```

### **2.2 Install Dependencies**
```bash
# Install PHP packages
composer install

# Install Node.js packages (jika ada)
npm install
```

---

## ⚙️ **Langkah 3: Konfigurasi Database**

### **3.1 Buat Database**
1. Buka **phpMyAdmin** (http://localhost/phpmyadmin)
2. Buat database baru: `laporan_magang`
3. Set collation: `utf8mb4_unicode_ci`

### **3.2 Konfigurasi Environment**
1. Copy file `.env.example` menjadi `.env`
2. Edit file `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laporan_magang
DB_USERNAME=root
DB_PASSWORD=
```

### **3.3 Generate Application Key**
```bash
php artisan key:generate
```

---

## 🗄️ **Langkah 4: Setup Database**

### **4.1 Jalankan Migration**
```bash
# Buat tabel database
php artisan migrate

# Jalankan seeder untuk data awal
php artisan db:seed
```

### **4.2 Buat User Admin**
```bash
# Buat user admin pertama
php artisan tinker
```

Di dalam tinker, ketik:
```php
use App\Models\User;
User::create([
    'name' => 'Admin',
    'email' => 'admin@example.com',
    'password' => bcrypt('password123'),
    'role' => 'admin'
]);
exit
```

---

## 🚀 **Langkah 5: Menjalankan Aplikasi**

### **5.1 Cara 1: Menggunakan Laragon**
1. Buka Laragon
2. Klik "Start All"
3. Akses: `http://localhost/laporan-magang/public`

### **5.2 Cara 2: Menggunakan Artisan Serve**
```bash
php artisan serve --host=localhost --port=8000
```
Akses: `http://localhost:8000`

---

## 👤 **Langkah 6: Login & Penggunaan**

### **6.1 Login Admin**
- **Email**: `admin@example.com`
- **Password**: `password123`

### **6.2 Buat User Baru**
1. Login sebagai admin
2. Menu: **User Management**
3. Klik **"Tambah User"**
4. Isi data user (Mahasiswa/Dosen/Admin)

### **6.3 Role & Akses**

**🔵 Admin:**
- Kelola semua user
- Lihat semua laporan
- Review & approve laporan
- Analytics & export data

**🟡 Dosen:**
- Lihat semua laporan mahasiswa
- Review & approve laporan
- Export data

**🟢 Mahasiswa:**
- Buat laporan harian
- Lihat laporan sendiri
- Edit profile

---

## 📝 **Cara Penggunaan untuk Mahasiswa**

### **1. Buat Laporan Harian**
1. Login sebagai mahasiswa
2. Klik **"Buat Laporan"**
3. Isi form:
   - **Tanggal**: Pilih tanggal kegiatan
   - **Kegiatan**: Deskripsi kegiatan magang
   - **Keterangan**: Catatan tambahan (opsional)
   - **File**: Upload bukti kegiatan (opsional)
4. Klik **"Simpan"**

### **2. Lihat Status Laporan**
- Dashboard akan menampilkan statistik laporan
- Status: **Pending** → **Approved/Rejected**
- Dosen akan review dan beri feedback

---

## 👨‍🏫 **Cara Penggunaan untuk Dosen**

### **1. Review Laporan**
1. Login sebagai dosen
2. Menu: **"Kelola Laporan"**
3. Pilih laporan yang akan direview
4. Klik tombol **"Review"**
5. Pilih: **Approve** atau **Reject**
6. Beri feedback (opsional)

### **2. Export Data**
- Menu: **"Kelola Laporan"**
- Klik **"Export Excel"** atau **"Export PDF"**

---

## 🔧 **Troubleshooting**

### **Masalah Umum:**

**❌ Error "Class not found"**
```bash
composer dump-autoload
```

**❌ Error database connection**
- Pastikan MySQL berjalan
- Cek konfigurasi `.env`

**❌ Error permission**
```bash
# Di folder proyek
chmod -R 755 storage/
chmod -R 755 bootstrap/cache/
```

**❌ Halaman tidak tampil**
```bash
php artisan view:clear
php artisan config:clear
php artisan cache:clear
```

---

## 📞 **Dukungan**

Jika ada masalah:
1. Cek error di `storage/logs/laravel.log`
2. Pastikan semua software terinstall dengan benar
3. Restart server (Apache/MySQL)

---

## 🎉 **Selesai!**

Sekarang teman Anda sudah bisa menggunakan sistem laporan magang dengan mudah! 

**Tips untuk pemula:**
- Mulai dengan membuat user mahasiswa
- Test fitur buat laporan
- Coba login sebagai dosen untuk review
- Backup database secara berkala

---

## 📋 **Struktur Proyek**

```
laporan-magang/
├── app/
│   ├── Http/Controllers/
│   │   ├── LaporanController.php
│   │   ├── DashboardController.php
│   │   ├── AnalyticsController.php
│   │   └── UserController.php
│   └── Models/
│       ├── User.php
│       └── Laporan.php
├── database/
│   └── migrations/
├── resources/
│   └── views/
│       ├── dashboard.blade.php
│       ├── laporan/
│       └── layouts/
├── routes/
│   └── web.php
└── README.md
```

---

## 🔄 **Update & Maintenance**

### **Update Dependencies**
```bash
composer update
npm update
```

### **Clear Cache**
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

### **Backup Database**
```bash
php artisan db:backup
```

---

**Semoga membantu! 🚀**
