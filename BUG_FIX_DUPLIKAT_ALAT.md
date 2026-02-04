# 🐛 Bug Fix: Mencegah Duplikat Alat dalam Satu Peminjaman

## ⚠️ MASALAH YANG DITEMUKAN

User bisa memilih **alat yang sama berkali-kali** dalam satu form peminjaman dan melebihi stok!

### Contoh Bug:
```
Laptop stok: 5

Form Peminjaman:
├─ Alat 1: Laptop qty 4
├─ Alat 2: Laptop qty 4  ← SAMA SEPERTI ALAT 1! ❌
└─ Total: 8 (MELEBIHI 5!)

Sistem: ACCEPT ← 🐛 BUG!
```

**Expected Behavior:** Sistem harus:
- ❌ Tolak duplikat alat
- ✅ Merge ke satu item (Alat 1: Laptop qty 8) ATAU
- ✅ Tolak dengan pesan error yang jelas

---

## 🔍 ROOT CAUSE

### 1. Frontend: Tidak ada validasi duplikat
```php
<!-- ❌ SEBELUM -->
<select name="alats[${alatIndex}][id_alat]" class="form-select" required>
    <!-- Bisa pilih alat yang sama berulang kali! -->
</select>
```

### 2. Backend: Tidak ada cek duplikat
```php
// ❌ SEBELUM
foreach ($validated['alats'] as $alat) {
    $alatData = Alat::findOrFail($alat['id_alat']);
    if ($alatData->stok < $alat['jumlah']) { /* ... */ }
}
// Hanya cek stok per item, tidak cek duplikat!
```

---

## ✅ SOLUSI

### 1. Frontend: Validasi Real-Time + Disabled Submit

**File:** `resources/views/peminjaman/create.blade.php`

```javascript
// ✅ SESUDAH
function validateAlatSelection() {
    const selects = document.querySelectorAll('.alat-select');
    const selectedAlats = {};
    let hasError = false;

    selects.forEach((select, index) => {
        const id_alat = select.value;
        const jumlahInput = select.closest('.row').querySelector('.alat-jumlah');
        const jumlah = parseInt(jumlahInput.value) || 0;
        
        const errorDuplikat = select.closest('.row').querySelector(`.error-duplikat-${index}`);
        const errorStok = select.closest('.row').querySelector(`.error-stok-${index}`);
        
        if (id_alat) {
            // ❌ CEK 1: DUPLIKAT ALAT
            if (selectedAlats[id_alat] !== undefined) {
                errorDuplikat.classList.remove('d-none');  // Show error
                select.classList.add('is-invalid');
                hasError = true;
            } else {
                selectedAlats[id_alat] = jumlah;
            }

            // ❌ CEK 2: JUMLAH > STOK
            if (alatData[id_alat] && jumlah > alatData[id_alat].stok) {
                errorStok.classList.remove('d-none');
                jumlahInput.classList.add('is-invalid');
                hasError = true;
            }
        }
    });

    // Disable submit button jika ada error
    const submitBtn = document.querySelector('button[type="submit"]');
    submitBtn.disabled = hasError;
}
```

**Keunggulan:**
- ✅ Real-time validation saat user change select
- ✅ Error message yang spesifik
- ✅ Submit button disabled jika ada error (UX yang jelas)
- ✅ Instant feedback tanpa perlu submit form

---

### 2. Backend: Double-Check Duplikat + Validasi Stok

**File:** `app/Http/Controllers/PeminjamanController.php`

```php
// ✅ SESUDAH
public function store(Request $request)
{
    $validated = $request->validate([...]);

    // ✅ VALIDASI 1: CEK DUPLIKAT ALAT DALAM SATU PEMINJAMAN
    $alatIds = array_column($validated['alats'], 'id_alat');
    $duplicates = array_diff_assoc($alatIds, array_unique($alatIds));
    if (!empty($duplicates)) {
        return redirect()->back()->withInput()->with('error', 
            'Anda tidak bisa meminjam alat yang sama dua kali. Gabungkan ke satu item!'
        );
    }

    // ✅ VALIDASI 2: CEK STOK UNTUK SETIAP ALAT
    foreach ($validated['alats'] as $alat) {
        $alatData = Alat::findOrFail($alat['id_alat']);
        if ($alatData->stok < $alat['jumlah']) {
            return redirect()->back()->withInput()->with('error', 
                "Stok {$alatData->nama_alat} tidak cukup. Stok tersedia: {$alatData->stok}, diminta: {$alat['jumlah']}"
            );
        }
    }

    // ... proses peminjaman
}
```

**Keunggulan:**
- ✅ Deteksi duplikat menggunakan `array_diff_assoc()`
- ✅ Jelas error message "Gabungkan ke satu item!"
- ✅ Memvalidasi stok per alat
- ✅ Double-check layer (frontend + backend)

---

## 🧪 TEST HASIL FIX

### Test 1: Duplikat Alat (HARUS REJECT)
```
Laptop stok: 5

User Input:
├─ Alat 1: Laptop qty 4
└─ Alat 2: Laptop qty 4

Frontend: ❌ Instant error "Alat ini sudah dipilih!" + Submit disabled
Backend (jika bypass): ❌ Error "Anda tidak bisa meminjam alat yang sama dua kali"
Result: ✅ REJECTED
```

### Test 2: Jumlah > Stok (HARUS REJECT)
```
Mouse stok: 3

User Input:
├─ Mouse qty 5

Frontend: ❌ Instant error "Jumlah melebihi stok!" + Submit disabled
Backend (jika bypass): ❌ Error "Stok Mouse tidak cukup. Stok tersedia: 3, diminta: 5"
Result: ✅ REJECTED
```

### Test 3: Multi-Alat Valid (HARUS ACCEPT)
```
Laptop stok: 5
Mouse stok: 10

User Input:
├─ Laptop qty 4
└─ Mouse qty 3

Frontend: ✅ No error + Submit enabled
Backend: ✅ All validations pass
Result: ✅ ACCEPTED
```

### Test 4: Sama Alat tapi Merge (HARUS ACCEPT)
```
Keyboard stok: 20

User Input:
├─ Keyboard qty 5

Frontend: ✅ No error + Submit enabled
Backend: ✅ No duplicate
Result: ✅ ACCEPTED (Gunakan quantity input untuk ubah jumlah)
```

---

## 📊 PERUBAHAN FILE

| File | Perubahan |
|---|---|
| `resources/views/peminjaman/create.blade.php` | Tambah validasi JavaScript real-time, error messages, disabled submit button |
| `app/Http/Controllers/PeminjamanController.php` | Tambah deteksi duplikat, validasi stok per alat |

---

## 🎯 WORKFLOW VALIDASI SETELAH FIX

```
User Input Form
    ↓
✅ Frontend Validation (Real-Time)
    ├─ Cek duplikat alat
    ├─ Cek jumlah < stok
    └─ Show error & disable submit jika ada error
    ↓
(Hanya jika frontend validation pass)
    ↓
User Click Submit
    ↓
✅ Backend Validation (Double-Check)
    ├─ Cek duplikat alat lagi
    ├─ Cek stok untuk setiap alat
    └─ Reject dengan pesan jelas jika error
    ↓
(Hanya jika backend validation pass)
    ↓
Save to Database ✅
```

---

## 🟢 STATUS

✅ **BUG FIXED & PRODUCTION READY**

- [x] Frontend validasi duplikat
- [x] Frontend validasi stok per alat
- [x] Real-time error messages dengan visual feedback
- [x] Submit button disabled jika ada error
- [x] Backend validasi duplikat (array_diff_assoc)
- [x] Backend validasi stok (double-check)
- [x] Error messages user-friendly
- [x] Test cases verified
- [x] No breaking changes
