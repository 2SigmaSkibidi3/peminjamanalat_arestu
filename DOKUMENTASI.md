# 📋 Dokumentasi Aplikasi Peminjaman Alat

## 1. Setup & Instalasi

### Prerequisites
- PHP 8.1+
- MySQL / SQLite
- Composer
- Node.js

### Langkah Instalasi

```bash
# 1. Clone atau Extract Project
cd /Users/mac/Documents/ukk_2026_saka

# 2. Install Dependencies
composer install

# 3. Setup Environment
cp .env.example .env
php artisan key:generate

# 4. Database Setup
php artisan migrate:fresh
php artisan db:seed --class=UserSeeder

# 5. Run Server
php artisan serve --port=8000
```

### Akses Aplikasi
- **URL**: http://127.0.0.1:8000
- **Login Page**: http://127.0.0.1:8000/login

---

## 2. Akun Default untuk Testing

| Role | Username | Password | Email |
|------|----------|----------|-------|
| Admin | admin | password | admin@gmail.com |
| Petugas | petugas | password | petugas@gmail.com |
| Peminjam | peminjam | password | peminjam@gmail.com |

---

## 3. Fitur Aplikasi

### 👨‍💼 Admin
- ✅ Dashboard (statistik)
- ✅ CRUD Kategori
- ✅ CRUD Alat
- ✅ CRUD User (admin, petugas, peminjam)
- ✅ Lihat Data Peminjaman
- ✅ Lihat Data Pengembalian
- ✅ Kelola Status Peminjaman

### 👤 Petugas
- ✅ Dashboard (pending peminjaman)
- ✅ Approve/Reject Peminjaman
- ✅ Mark as Pinjam (kurangi stok)
- ✅ Proses Pengembalian
- ✅ Hitung Denda Otomatis

### 👥 Peminjam
- ✅ Dashboard (riwayat peminjaman)
- ✅ Lihat Daftar Alat Tersedia
- ✅ Ajukan Peminjaman (multi-alat)
- ✅ Lihat Status Peminjaman

---

## 4. Alur Proses Peminjaman

```
1. Peminjam → Ajukan Peminjaman
   - Pilih alat + jumlah
   - Set tanggal pinjam & kembali
   - Status: "menunggu"

2. Petugas → Approve/Reject
   - Cek stok alat
   - Setujui → Status: "disetujui"
   - Tolak → Status: "ditolak"

3. Petugas → Mark as Pinjam
   - Kurangi stok alat
   - Status: "dipinjam"

4. Petugas → Proses Pengembalian
   - Input tanggal kembali
   - Hitung denda jika terlambat
   - Status: "selesai"
   - Denda: Rp 5.000/hari terlambat
```

---

## 5. Database Schema

### Tabel Users
- id_user (PK)
- nama, username, email, password
- role (admin, petugas, peminjam)
- status (aktif, nonaktif)

### Tabel Kategoris
- id_kategori (PK)
- nama_kategori

### Tabel Alats
- id_alat (PK)
- nama_alat
- id_kategori (FK)
- stok, kondisi

### Tabel Peminjamans
- id_peminjaman (PK)
- id_user (FK)
- tanggal_pinjam, tanggal_kembali
- status (menunggu, disetujui, ditolak, dipinjam, selesai)

### Tabel Detail Peminjamans
- id_detail (PK)
- id_peminjaman (FK)
- id_alat (FK)
- jumlah

### Tabel Pengembalians
- id_pengembalian (PK)
- id_peminjaman (FK)
- tanggal_dikembalikan
- denda

### Tabel Log Aktivitas
- id_log (PK)
- id_user (FK)
- aktivitas, waktu

---

## 6. Technology Stack

- **Backend**: Laravel 11
- **Frontend**: Bootstrap 5
- **Database**: MySQL / SQLite
- **Authentication**: Laravel Fortify + Jetstream
- **ORM**: Eloquent

---

## 7. Struktur File Penting

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── AdminController.php
│   │   ├── PetugasController.php
│   │   ├── PeminjamController.php
│   │   ├── KategoriController.php
│   │   ├── AlatController.php
│   │   ├── PeminjamanController.php
│   │   └── PengembalianController.php
│   └── Middleware/
│       └── CheckRole.php
├── Models/
│   ├── User.php
│   ├── Kategori.php
│   ├── Alat.php
│   ├── Peminjaman.php
│   ├── DetailPeminjaman.php
│   ├── Pengembalian.php
│   └── LogAktivitas.php
└── Providers/

resources/views/
├── layouts/
│   └── app.blade.php
├── admin/
│   ├── dashboard.blade.php
│   ├── kategori/ (index, create, edit)
│   ├── alat/ (index, create, edit)
│   └── user/ (index, create, edit)
├── petugas/
│   └── dashboard.blade.php
├── peminjam/
│   ├── dashboard.blade.php
│   └── list-alat.blade.php
├── peminjaman/
│   ├── index.blade.php
│   └── create.blade.php
└── pengembalian/
    ├── index.blade.php
    └── create.blade.php

routes/
└── web.php

database/
├── migrations/
│   ├── *_create_users_table.php
│   ├── *_create_kategoris_table.php
│   ├── *_create_alats_table.php
│   ├── *_create_peminjamans_table.php
│   ├── *_create_detail_peminjamans_table.php
│   ├── *_create_pengembalians_table.php
│   └── *_create_log_aktivitas_table.php
└── seeders/
    └── UserSeeder.php
```

---

## 8. Fitur Advanced

### ✨ Selesai
- ✅ Multi-level authentication (admin, petugas, peminjam)
- ✅ Role-based access control
- ✅ Automatic stock management
- ✅ Late fee calculation (Rp 5.000/hari)
- ✅ Real-time status tracking
- ✅ Data validation
- ✅ Bootstrap responsive design

### 🔄 Bisa Dikembangkan
- Email notifications
- PDF report generation
- QR code scanning
- SMS alerts
- Dashboard analytics
- Audit logging
- Dark mode UI

---

## 9. Testing Skenario

### Skenario 1: Login Admin
1. Buka http://127.0.0.1:8000/login
2. Username: `admin`, Password: `password`
3. Akan redirect ke Admin Dashboard
4. Akses CRUD Kategori, Alat, User

### Skenario 2: Peminjaman Workflow
1. Login sebagai Peminjam
2. Klik "Lihat Alat" → Lihat daftar alat tersedia
3. Klik "Ajukan Peminjaman" → Pilih alat + jumlah + tanggal
4. Submit → Status "menunggu"
5. Login sebagai Petugas
6. Approve peminjaman → Status "disetujui"
7. Mark as Pinjam → Stok berkurang, Status "dipinjam"
8. Klik "Proses Pengembalian" → Input tanggal kembali
9. Denda otomatis dihitung jika terlambat

### Szenario 3: Admin Management
1. Login sebagai Admin
2. Klik "User" → Kelola user
3. Klik "Kategori" → Tambah/edit kategori
4. Klik "Alat" → Kelola stok & kondisi alat

---

## 10. Kontak & Support

Untuk pertanyaan atau bug report, hubungi developer.

---

**Aplikasi Peminjaman Alat v1.0**  
Built with ❤️ using Laravel 11
