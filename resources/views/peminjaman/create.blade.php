@extends('layouts.app')

@section('title', 'Ajukan Peminjaman')
@section('header', 'Ajukan Peminjaman Alat')

@section('content')
<style>
    /* Main Container */
    .peminjaman-container {
        max-width: 1200px;
        margin: 0 auto;
    }

    /* Step Indicator */
    .step-indicator {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 48px;
        gap: 20px;
    }
    .step {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 10px;
        position: relative;
        flex: 1;
    }
    .step:not(:last-child)::after {
        content: '';
        position: absolute;
        right: -20px;
        top: 20px;
        width: 100%;
        height: 2px;
        background: #F5E6D3;
        z-index: 0;
    }
    .step.active:not(:last-child)::after {
        background: #8B6F47;
    }
    .step-num {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        color: white;
        background: #ddd;
        flex-shrink: 0;
        position: relative;
        z-index: 1;
    }
    .step.active .step-num {
        background: #8B6F47;
        box-shadow: 0 4px 12px rgba(139, 111, 71, 0.3);
    }
    .step-label {
        font-weight: 700;
        color: #1a1a1a;
        font-size: 0.9rem;
        text-align: center;
        white-space: nowrap;
    }

    /* Date Section Card */
    .date-card {
        background: white;
        border: 2px solid #F5E6D3;
        border-radius: 16px;
        padding: 32px;
        margin-bottom: 40px;
        box-shadow: 0 4px 20px rgba(139, 111, 71, 0.08);
    }
    .date-card h5 {
        font-size: 1.2rem;
        font-weight: 900;
        color: #1a1a1a;
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .date-card h5 i {
        color: #8B6F47;
        font-size: 1.3rem;
    }

    /* Form Labels */
    .form-label {
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 10px;
        font-size: 0.95rem;
    }

    /* Form Inputs */
    .form-control,
    .form-select {
        border: 2px solid #F5E6D3;
        border-radius: 10px;
        padding: 12px 14px;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        background: #FFFBF7;
    }
    .form-control:focus,
    .form-select:focus {
        border-color: #8B6F47;
        background: white;
        box-shadow: 0 0 0 0;
    }

    /* Alat Grid */
    .alat-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 40px;
    }

    /* Alat Card */
    .alat-card {
        background: white;
        border: 2px solid #F5E6D3;
        border-radius: 14px;
        padding: 20px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    .alat-card:hover {
        border-color: #8B6F47;
        box-shadow: 0 12px 32px rgba(139, 111, 71, 0.15);
        transform: translateY(-4px);
    }
    .alat-card.selected {
        background: linear-gradient(135deg, #fef9f3 0%, #f5e6d3 100%);
        border-color: #8B6F47;
        box-shadow: 0 12px 32px rgba(139, 111, 71, 0.2);
    }
    .alat-card.selected::before {
        content: '';
        position: absolute;
        top: 10px;
        right: 10px;
        width: 24px;
        height: 24px;
        background: #8B6F47;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 14px;
    }
    .alat-card.selected::after {
        content: '✓';
        position: absolute;
        top: 10px;
        right: 10px;
        width: 24px;
        height: 24px;
        color: white;
        font-size: 14px;
        font-weight: bold;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .alat-icon {
        font-size: 2.5rem;
        margin-bottom: 12px;
        color: #8B6F47;
    }
    .alat-name {
        font-weight: 700;
        color: #1a1a1a;
        font-size: 0.95rem;
        margin-bottom: 8px;
        line-height: 1.3;
    }
    .alat-stok {
        font-size: 0.85rem;
        color: #999;
        margin-bottom: 12px;
    }
    .alat-stok.available {
        color: #22c55e;
        font-weight: 600;
    }
    .alat-stok.low {
        color: #f59e0b;
        font-weight: 600;
    }
    .alat-stok.out {
        color: #ef4444;
        font-weight: 600;
    }

    /* Selected Items Summary */
    .selected-summary {
        background: white;
        border: 2px solid #8B6F47;
        border-radius: 16px;
        padding: 28px;
        margin-bottom: 32px;
        box-shadow: 0 8px 28px rgba(139, 111, 71, 0.12);
    }
    .selected-summary h5 {
        font-size: 1.1rem;
        font-weight: 900;
        color: #1a1a1a;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .selected-summary h5 i {
        color: #8B6F47;
    }
    .selected-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px;
        background: #FFFBF7;
        border-radius: 8px;
        margin-bottom: 8px;
        border-left: 4px solid #8B6F47;
    }
    .selected-item-info {
        flex: 1;
    }
    .selected-item-name {
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 2px;
    }
    .selected-item-qty {
        font-size: 0.85rem;
        color: #999;
    }
    .selected-item-controls {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .qty-btn {
        width: 28px;
        height: 28px;
        border: none;
        background: white;
        border: 1px solid #F5E6D3;
        border-radius: 6px;
        cursor: pointer;
        font-weight: bold;
        color: #8B6F47;
        transition: all 0.2s ease;
    }
    .qty-btn:hover {
        background: #8B6F47;
        color: white;
    }
    .qty-input {
        width: 50px;
        text-align: center;
        border: 1px solid #F5E6D3;
        border-radius: 6px;
        padding: 4px;
        font-weight: 600;
    }
    .remove-btn {
        color: #ef4444;
        background: none;
        border: none;
        cursor: pointer;
        font-size: 0.9rem;
        transition: all 0.2s ease;
    }
    .remove-btn:hover {
        color: #dc2626;
        text-decoration: underline;
    }

    .empty-state {
        text-align: center;
        color: #999;
        padding: 24px;
        font-size: 0.95rem;
    }

    /* Buttons */
    .action-buttons {
        display: flex;
        gap: 12px;
        justify-content: flex-end;
        margin-top: 32px;
    }
    .btn-primary {
        background: #8B6F47;
        color: white;
        border: none;
        padding: 14px 28px;
        font-weight: 700;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .btn-primary:hover:not(:disabled) {
        background: #7a5f3f;
        transform: translateY(-4px);
        box-shadow: 0 12px 30px rgba(139, 111, 71, 0.3);
    }
    .btn-primary:disabled {
        background: #ccc;
        cursor: not-allowed;
        opacity: 0.6;
    }

    .btn-secondary {
        color: #8B6F47;
        border: 2px solid #8B6F47;
        background: white;
        padding: 12px 24px;
        font-weight: 700;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .btn-secondary:hover {
        background: #8B6F47;
        color: white;
        transform: translateY(-4px);
    }

    /* Section Title */
    .section-title {
        font-size: 1.2rem;
        font-weight: 900;
        color: #1a1a1a;
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .section-title i {
        color: #8B6F47;
        font-size: 1.3rem;
    }

    /* Hide hidden form */
    #form-peminjaman {
        display: none;
    }
</style>

<div class="peminjaman-container">
    <!-- Step Indicator -->
    <div class="step-indicator mb-5">
        <div class="step active">
            <div class="step-num">1</div>
            <div class="step-label">Jadwal</div>
        </div>
        <div class="step active">
            <div class="step-num">2</div>
            <div class="step-label">Pilih Alat</div>
        </div>
        <div class="step">
            <div class="step-num">3</div>
            <div class="step-label">Konfirmasi</div>
        </div>
    </div>

    <!-- Date Selection Card -->
    <div class="date-card">
        <h5><i class="fas fa-calendar-alt"></i> Kapan Anda Ingin Meminjam?</h5>
        <div class="row">
            <div class="col-md-6">
                <label class="form-label">Tanggal Pinjam</label>
                <input type="date" id="tanggal_pinjam" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Tanggal Kembali</label>
                <input type="date" id="tanggal_kembali" class="form-control" required>
            </div>
        </div>
    </div>

    <!-- Tools Grid Section -->
    <div class="section-title">
        <i class="fas fa-cube"></i>
        Pilih Alat yang Ingin Dipinjam
    </div>
    <p style="color: #666; margin-bottom: 24px;">Klik kartu alat untuk menambahkan ke daftar peminjaman Anda</p>

    <!-- Tools Grid -->
    <div class="alat-grid" id="alat-grid">
        @foreach($alats as $a)
            <div class="alat-card" onclick="toggleAlat({{ $a->id_alat }}, '{{ $a->nama_alat }}', {{ $a->stok }})" data-alat-id="{{ $a->id_alat }}">
                <div class="alat-icon">
                    <i class="fas fa-box"></i>
                </div>
                <div class="alat-name">{{ $a->nama_alat }}</div>
                <div class="alat-stok {{ $a->stok > 5 ? 'available' : ($a->stok > 0 ? 'low' : 'out') }}">
                    Stok: {{ $a->stok }} {{ $a->satuan }}
                </div>
            </div>
        @endforeach
    </div>

    <!-- Selected Items Summary -->
    <div class="selected-summary">
        <h5><i class="fas fa-shopping-cart"></i> Alat yang Dipilih</h5>
        <div id="selected-items-list">
            <div class="empty-state">Belum ada alat yang dipilih</div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="action-buttons">
        <a href="{{ route('peminjam.dashboard') }}" class="btn-secondary">
            <i class="fas fa-arrow-left"></i> Batal
        </a>
        <button type="button" id="btn-submit" class="btn-primary" onclick="submitForm()" disabled>
            <i class="fas fa-check-circle"></i> Ajukan Peminjaman
        </button>
    </div>
</div>

<!-- Hidden form -->
<form action="{{ route('peminjamans.store') }}" method="POST" id="form-peminjaman" novalidate>
    @csrf
    <input type="hidden" name="tanggal_pinjam" id="form_tanggal_pinjam">
    <input type="hidden" name="tanggal_kembali" id="form_tanggal_kembali">
    <div id="form-alats"></div>
</form>

<script>
// Selected items storage
let selectedAlats = {};

function toggleAlat(id, nama, stok) {
    if (selectedAlats[id]) {
        delete selectedAlats[id];
        document.querySelector(`[data-alat-id="${id}"]`).classList.remove('selected');
    } else {
        selectedAlats[id] = {
            nama: nama,
            stok: stok,
            jumlah: 1
        };
        document.querySelector(`[data-alat-id="${id}"]`).classList.add('selected');
    }
    
    updateSelectedList();
    updateSubmitButton();
}

function updateSelectedList() {
    const list = document.getElementById('selected-items-list');
    
    if (Object.keys(selectedAlats).length === 0) {
        list.innerHTML = '<div class="empty-state">Belum ada alat yang dipilih</div>';
        return;
    }

    let html = '';
    Object.entries(selectedAlats).forEach(([id, alat]) => {
        html += `
            <div class="selected-item">
                <div class="selected-item-info">
                    <div class="selected-item-name">${alat.nama}</div>
                    <div class="selected-item-qty">Stok tersedia: ${alat.stok} ${alat.satuan || ''}</div>
                </div>
                <div class="selected-item-controls">
                    <button type="button" class="qty-btn" onclick="changeQty(${id}, -1)">−</button>
                    <input type="number" class="qty-input" value="${alat.jumlah}" min="1" max="${alat.stok}" onchange="changeQtyInput(${id}, this.value)">
                    <button type="button" class="qty-btn" onclick="changeQty(${id}, 1)">+</button>
                    <button type="button" class="remove-btn" onclick="removeFromList(${id})">Hapus</button>
                </div>
            </div>
        `;
    });
    
    list.innerHTML = html;
}

function changeQty(id, change) {
    let newQty = selectedAlats[id].jumlah + change;
    if (newQty > 0 && newQty <= selectedAlats[id].stok) {
        selectedAlats[id].jumlah = newQty;
        updateSelectedList();
    }
}

function changeQtyInput(id, value) {
    let qty = parseInt(value) || 1;
    if (qty > 0 && qty <= selectedAlats[id].stok) {
        selectedAlats[id].jumlah = qty;
    } else {
        selectedAlats[id].jumlah = 1;
    }
    updateSelectedList();
}

function removeFromList(id) {
    delete selectedAlats[id];
    document.querySelector(`[data-alat-id="${id}"]`).classList.remove('selected');
    updateSelectedList();
    updateSubmitButton();
}

function updateSubmitButton() {
    const btn = document.getElementById('btn-submit');
    const tanggalPinjam = document.getElementById('tanggal_pinjam').value;
    const tanggalKembali = document.getElementById('tanggal_kembali').value;
    
    const isEnabled = tanggalPinjam && tanggalKembali && Object.keys(selectedAlats).length > 0;
    btn.disabled = !isEnabled;
}

function submitForm() {
    const tanggalPinjam = document.getElementById('tanggal_pinjam').value;
    const tanggalKembali = document.getElementById('tanggal_kembali').value;
    
    // Validate dates
    if (!tanggalPinjam || !tanggalKembali) {
        alert('Silakan isi tanggal pinjam dan kembali!');
        return;
    }
    
    if (tanggalPinjam >= tanggalKembali) {
        alert('Tanggal kembali harus setelah tanggal pinjam!');
        return;
    }
    
    if (Object.keys(selectedAlats).length === 0) {
        alert('Silakan pilih minimal satu alat!');
        return;
    }
    
    // Build form
    document.getElementById('form_tanggal_pinjam').value = tanggalPinjam;
    document.getElementById('form_tanggal_kembali').value = tanggalKembali;
    
    let formAlatsHtml = '';
    let index = 0;
    Object.entries(selectedAlats).forEach(([id, alat]) => {
        formAlatsHtml += `
            <input type="hidden" name="alats[${index}][id_alat]" value="${id}">
            <input type="hidden" name="alats[${index}][jumlah]" value="${alat.jumlah}">
        `;
        index++;
    });
    
    document.getElementById('form-alats').innerHTML = formAlatsHtml;
    
    // Submit
    document.getElementById('form-peminjaman').submit();
}

// Update button state when dates change
document.getElementById('tanggal_pinjam').addEventListener('change', updateSubmitButton);
document.getElementById('tanggal_kembali').addEventListener('change', updateSubmitButton);

// Initial state
document.addEventListener('DOMContentLoaded', updateSubmitButton);
</script>
@endsection
