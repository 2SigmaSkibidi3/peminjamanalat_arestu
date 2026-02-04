# 🚀 Quick Start Guide

## Setup (5 menit)

```bash
cd /Users/mac/Documents/ukk_2026_saka
php artisan serve --port=8000
```

Buka: http://127.0.0.1:8000/login

---

## Default Accounts

```
Admin:    admin / password
Petugas:  petugas / password  
Peminjam: peminjam / password
```

---

## Fitur Utama ✅

| Feature | Admin | Petugas | Peminjam |
|---------|-------|---------|---------|
| Dashboard | ✅ | ✅ | ✅ |
| CRUD Kategori | ✅ | - | - |
| CRUD Alat | ✅ | - | - |
| CRUD User | ✅ | - | - |
| Lihat Peminjaman | ✅ | ✅ | ✅ |
| Ajukan Peminjaman | - | - | ✅ |
| Approve/Reject | - | ✅ | - |
| Mark as Pinjam | - | ✅ | - |
| Proses Pengembalian | - | ✅ | - |
| Hitung Denda | Auto | Auto | Auto |

---

## Alur Peminjaman

```
Peminjam Ajukan → Petugas Approve → Petugas Pinjamkan → Petugas Kembalikan
   (menunggu)  →  (disetujui)   →   (dipinjam)      →   (selesai)
```

---

## Database

```
✅ Users (admin, petugas, peminjam)
✅ Kategoris (5 default)
✅ Alats (5 default, auto stok management)
✅ Peminjamans (workflow tracking)
✅ Detail Peminjamans (multi-alat support)
✅ Pengembalians (auto denda: Rp 5.000/hari)
✅ Log Aktivitas (audit trail)
```

---

## Routes

```
/login                          → Login
/admin/dashboard               → Admin Dashboard
/admin/users                   → User Management
/kategoris                     → Category Management
/alats                         → Tool Management
/peminjamans                   → Loan Management
/pengembalians                 → Return Management
/petugas/dashboard            → Officer Dashboard
/peminjam/dashboard           → Borrower Dashboard
/peminjam/list-alat           → Available Tools
```

---

## Important Files

```
app/Http/Controllers/     ← Business Logic
app/Models/              ← Database Models
resources/views/         ← UI Templates
routes/web.php           ← URL Routes
database/migrations/     ← Database Schema
database/seeders/        ← Dummy Data
```

---

## API Response

All controllers follow RESTful pattern with status messages:
- Success: `with('success', 'Message')`
- Error: `with('error', 'Message')`

---

## Notes

- ✅ Role-based access control via middleware
- ✅ Automatic stock management on loan approval
- ✅ Late fee: Rp 5.000 per day (customizable in code)
- ✅ Responsive Bootstrap design
- ✅ MySQL/SQLite compatible

---

Generated: 15 January 2026
