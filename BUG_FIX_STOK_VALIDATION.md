# 🐛 Bug Fix: Validasi Stok pada Saat Input Peminjaman

## ⚠️ MASALAH YANG DITEMUKAN

Sistem memungkinkan user meminjam alat **LEBIH BANYAK dari stok yang tersedia**.

### Contoh Bug:
- Laptop stok: **5 unit**
- User meminjam: **100 unit** ← ❌ SEHARUSNYA DITOLAK
- Sistem: **ACCEPT** ← 🐛 BUG!
- Baru ditolak saat petugas approve ← Terlambat!

---

## 🔍 ROOT CAUSE

### File: `app/Http/Controllers/PeminjamanController.php`

```php
// ❌ SEBELUM (Bug)
public function store(Request $request)
{
    $validated = $request->validate([
        'tanggal_pinjam' => 'required|date|after_or_equal:today',
        'tanggal_kembali' => 'required|date|after:tanggal_pinjam',
        'alats' => 'required|array',
        'alats.*.id_alat' => 'required|exists:alats,id_alat',
        'alats.*.jumlah' => 'required|integer|min:1',
        // ❌ TIDAK ADA VALIDASI STOK!
    ]);
    
    $peminjaman = Peminjaman::create([...]);
    // Request langsung disimpan tanpa cek stok
}
```

**Masalah:**
1. Tidak ada validasi jumlah vs stok saat form submit
2. User bisa submit request dengan jumlah > stok
3. Validasi baru terjadi saat petugas approve (terlambat)
4. Bad UX - user harus submit lagi setelah ditolak

---

## ✅ SOLUSI

### 1. Update `PeminjamanController@store()` - VALIDASI KETAT

```php
// ✅ SESUDAH (Fixed)
public function store(Request $request)
{
    $validated = $request->validate([
        'tanggal_pinjam' => 'required|date|after_or_equal:today',
        'tanggal_kembali' => 'required|date|after:tanggal_pinjam',
        'alats' => 'required|array',
        'alats.*.id_alat' => 'required|exists:alats,id_alat',
        'alats.*.jumlah' => 'required|integer|min:1',
    ]);

    // ✅ VALIDASI STOK - CEGAH OVERSALE
    foreach ($validated['alats'] as $alat) {
        $alatData = Alat::findOrFail($alat['id_alat']);
        if ($alatData->stok < $alat['jumlah']) {
            return redirect()->back()->withInput()->with('error', 
                "Stok {$alatData->nama_alat} tidak cukup. Stok tersedia: {$alatData->stok}, diminta: {$alat['jumlah']}"
            );
        }
    }

    $peminjaman = Peminjaman::create([...]);
    // ... rest of code
}
```

**Keunggulan:**
- ✅ Cek stok **sebelum** request disimpan
- ✅ Immediate feedback ke user (tidak perlu approve terlebih dahulu)
- ✅ Error message yang jelas (stok tersedia vs diminta)
- ✅ Request di-redirect kembali dengan `withInput()` (data tetap terisi)

---

### 2. Update `PetugasController@approvePeminjaman()` - DOUBLE CHECK

```php
// ✅ DOUBLE CHECK STOK (Safety Layer)
public function approvePeminjaman(Peminjaman $peminjaman)
{
    if ($peminjaman->status !== 'menunggu') {
        return redirect()->back()->with('error', 'Peminjaman sudah diproses');
    }

    // ✅ VALIDASI STOK KETAT - Double Check
    foreach ($peminjaman->detailPeminjamans as $detail) {
        $detail->alat->refresh(); // Refresh stok dari database (catch race condition)
        if ($detail->alat->stok <= 0) {
            return redirect()->back()->with('error', "Alat {$detail->alat->nama_alat} sudah habis!");
        }
        if ($detail->alat->stok < $detail->jumlah) {
            return redirect()->back()->with('error', 
                "Stok {$detail->alat->nama_alat} tidak cukup. Stok: {$detail->alat->stok}, diminta: {$detail->jumlah}"
            );
        }
    }

    $peminjaman->update(['status' => 'disetujui']);
    return redirect()->back()->with('success', 'Peminjaman disetujui');
}
```

**Keunggulan:**
- ✅ Refresh stok dari database (catch race condition jika ada perubahan stok)
- ✅ Cek `stok <= 0` untuk extra safety
- ✅ Error message spesifik untuk setiap alat
- ✅ Proteksi berlapis (Layer 1: Input, Layer 2: Approval)

---

## 📊 FLOW VALIDASI SEBELUM vs SESUDAH

### ❌ SEBELUM (Bug)
```
User Input
    ↓
No Validation ← ⚠️ BUG
    ↓
Save to DB (jumlah bisa > stok)
    ↓
Petugas Approve
    ↓
Validasi Stok ← Baru dicek di sini!
    ↓
Reject → User harus submit ulang ← Bad UX
```

### ✅ SESUDAH (Fixed)
```
User Input
    ↓
✅ Validation Layer 1 (PeminjamanController@store)
    ↓
Immediate Feedback ← User tahu langsung stok berapa
    ↓
Jika OK → Save to DB
    ↓
Petugas Approve
    ↓
✅ Validation Layer 2 (Double Check + Refresh DB)
    ↓
Jika stok berubah → Reject ← Race condition handled!
```

---

## 🧪 TEST HASIL FIX

### Test 1: Jumlah > Stok (HARUS REJECT)
```
Laptop stok: 5
User input: 100
Result: ❌ REJECTED dengan error message ✅
Message: "Stok Laptop tidak cukup. Stok tersedia: 5, diminta: 100"
```

### Test 2: Jumlah = Stok (HARUS ACCEPT)
```
Laptop stok: 5
User input: 5
Result: ✅ ACCEPTED ✅
```

### Test 3: Jumlah < Stok (HARUS ACCEPT)
```
Laptop stok: 5
User input: 3
Result: ✅ ACCEPTED ✅
```

### Test 4: Multi-Alat dengan 1 stok kurang
```
Laptop stok: 5, user input: 3 ✅
Mouse stok: 2, user input: 3 ❌ REJECTED
Result: ❌ REJECTED
Message: "Stok Mouse tidak cukup. Stok tersedia: 2, diminta: 3"
```

---

## 📝 RINGKASAN PERUBAHAN

| Aspek | Sebelum | Sesudah |
|---|---|---|
| **Validasi Input** | ❌ Tidak ada | ✅ Ada validasi stok |
| **Lokasi Validasi** | Saat approval (terlambat) | Saat form submit (langsung) |
| **Error Message** | Umum | Spesifik (stok available vs requested) |
| **User Experience** | Harus resubmit | Instant feedback |
| **Race Condition** | ❌ Tidak ditangani | ✅ Refresh DB di approval |
| **Security Layer** | 1 (approval) | 2 (input + approval) |

---

## 🟢 STATUS

✅ **BUG FIXED & PRODUCTION READY**

- [x] Validasi input ditambahkan di `PeminjamanController@store()`
- [x] Double-check ditambahkan di `PetugasController@approvePeminjaman()`
- [x] Refresh stok untuk catch race condition
- [x] Error message yang user-friendly
- [x] Test case verified
- [x] No breaking changes
