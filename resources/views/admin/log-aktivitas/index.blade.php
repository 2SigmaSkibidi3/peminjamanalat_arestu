@extends('layouts.app')

@section('title', 'Log Aktivitas')
@section('header', 'Log Aktivitas')

@section('content')
<style>
    .table-modern {
        border-collapse: collapse;
        width: 100%;
    }
    .table-modern thead {
        background: #1a1a1a;
        color: #F5E6D3;
    }
    .table-modern thead th {
        padding: 16px 12px;
        font-weight: 700;
        letter-spacing: 0.5px;
        font-size: 0.9rem;
        text-transform: uppercase;
        border: none;
    }
    .table-modern tbody tr {
        border-bottom: 1px solid #E8D4B8;
        transition: all 0.3s ease;
    }
    .table-modern tbody tr:nth-child(odd) {
        background: rgba(139, 111, 71, 0.03);
    }
    .table-modern tbody tr:hover {
        background: rgba(139, 111, 71, 0.08);
        box-shadow: inset 0 0 0 1px rgba(139, 111, 71, 0.1);
    }
    .table-modern tbody td {
        padding: 16px 12px;
        font-size: 0.95rem;
        color: #2c3e50;
        vertical-align: middle;
    }
    .table-modern tbody td:first-child {
        font-weight: 600;
        color: #8B6F47;
        text-align: center;
    }
    .user-name {
        font-weight: 600;
        color: #1a1a1a;
        display: block;
    }
    .user-email {
        font-size: 0.85rem;
        color: #999;
    }
    .activity-text {
        color: #4a4a4a;
        font-weight: 500;
    }
    .time-text {
        display: block;
        color: #1a1a1a;
        font-weight: 600;
    }
    .time-relative {
        font-size: 0.85rem;
        color: #999;
        display: block;
    }
    .card {
        border: none;
        border-radius: 14px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    }
    .card-header {
        background: white;
        border: none;
        border-bottom: 2px solid #F5E6D3;
        padding: 20px;
    }
    .card-header h5 {
        color: #1a1a1a;
        font-weight: 700;
    }
    .card-body {
        padding: 0;
    }
    .empty-state {
        padding: 60px 20px;
        text-align: center;
        color: #999;
    }
    .empty-state i {
        font-size: 3rem;
        opacity: 0.3;
        display: block;
        margin-bottom: 15px;
    }
</style>

<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0"><i class="fas fa-history me-2"></i>Riwayat Aktivitas Sistem</h5>
    </div>
    <div class="card-body">
        @if($logAktivitas->count() > 0)
            <div class="table-responsive">
                <table class="table-modern">
                    <thead>
                        <tr>
                            <th style="width: 60px;"><i class="fas fa-hashtag me-2" style="opacity: 0.6;"></i>No</th>
                            <th><i class="fas fa-user me-2" style="opacity: 0.6;"></i>User</th>
                            <th style="width: 35%;"><i class="fas fa-tasks me-2" style="opacity: 0.6;"></i>Aktivitas</th>
                            <th style="width: 25%;"><i class="fas fa-clock me-2" style="opacity: 0.6;"></i>Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($logAktivitas as $log)
                        <tr>
                            <td>{{ $loop->iteration + ($logAktivitas->currentPage() - 1) * $logAktivitas->perPage() }}</td>
                            <td>
                                <span class="user-name">{{ $log->user->nama ?? 'Sistem' }}</span>
                                <span class="user-email">{{ $log->user->email ?? '-' }}</span>
                            </td>
                            <td><span class="activity-text">{{ $log->aktivitas }}</span></td>
                            <td>
                                <span class="time-text">{{ $log->waktu->format('d M Y, H:i') }}</span>
                                <span class="time-relative">{{ $log->waktu->diffForHumans() }}</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div style="padding: 20px; text-align: center;">
                {{ $logAktivitas->links() }}
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <p><strong>Tidak ada log aktivitas</strong></p>
                <small>Aktivitas sistem akan muncul di sini</small>
            </div>
        @endif
    </div>
</div>
@endsection
