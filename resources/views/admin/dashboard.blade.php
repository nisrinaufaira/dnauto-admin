@extends('admin.layouts.app')

@section('title', 'Dashboard')

@push('styles')
<style>
    .modern-stats-card {
        border: none;
        border-radius: 20px;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        background: white;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }
    
    .modern-stats-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 35px rgba(0, 0, 0, 0.15);
    }
    
    .modern-stats-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: linear-gradient(90deg, var(--card-gradient-start), var(--card-gradient-end));
    }
    
    .stats-icon-wrapper {
        width: 70px;
        height: 70px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, var(--card-gradient-start), var(--card-gradient-end));
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    }
    
    .stats-icon-wrapper i {
        font-size: 2rem;
        color: white;
    }
    
    .stats-value {
        font-size: 2.5rem;
        font-weight: 800;
        margin: 0;
        background: linear-gradient(135deg, var(--card-gradient-start), var(--card-gradient-end));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .stats-label {
        font-size: 0.9rem;
        color: #6c757d;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0.75rem;
    }
    
    .stats-footer {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.85rem;
        color: #6c757d;
        margin-top: 1rem;
        padding-top: 1rem;
        border-top: 1px solid rgba(0, 0, 0, 0.05);
    }
    
    .stats-footer i {
        font-size: 1rem;
    }
    
    .modern-table {
        border: none;
    }
    
    .modern-table thead tr {
        background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        border: none;
    }
    
    .modern-table thead th {
        border: none;
        font-weight: 600;
        color: var(--dn-navy);
        padding: 1rem;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 0.5px;
    }
    
    .modern-table tbody tr {
        transition: all 0.3s ease;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
    }
    
    .modern-table tbody tr:hover {
        background: rgba(50, 115, 186, 0.05);
    }
    
    .modern-table tbody td {
        border: none;
        padding: 1rem;
        vertical-align: middle;
    }
    
    .chart-stat-box {
        background: white;
        border-radius: 16px;
        padding: 1.75rem;
        text-align: center;
        transition: all 0.3s ease;
        border: 2px solid transparent;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
    }
    
    .chart-stat-box:hover {
        border-color: var(--dn-blue);
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(50, 115, 186, 0.2);
    }
    
    .chart-stat-value {
        font-size: 2.5rem;
        font-weight: 800;
        color: var(--dn-navy);
        margin-bottom: 0.5rem;
        line-height: 1;
    }
    
    .chart-stat-label {
        font-size: 0.95rem;
        color: var(--dn-blue);
        font-weight: 600;
        text-transform: capitalize;
    }
</style>
@endpush

@section('content')
<!-- Welcome Header -->
<div class="mb-4">
    <h2 class="mb-1" style="color: var(--dn-navy); font-family: 'Playfair Display', serif; font-weight: 700;">
        Dashboard Overview
    </h2>
    <p class="text-muted mb-0">Selamat datang kembali! Berikut ringkasan bisnis Anda hari ini.</p>
</div>

<div class="row g-4 mb-4">
    <!-- Stats Cards -->
    <div class="col-lg-3 col-md-6">
        <div class="modern-stats-card" style="--card-gradient-start: #667eea; --card-gradient-end: #764ba2;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="stats-icon-wrapper">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                </div>
                <p class="stats-label mb-2">Total Pesanan</p>
                <h2 class="stats-value">{{ $stats['total_orders'] }}</h2>
                <div class="stats-footer">
                    <i class="fas fa-chart-line"></i>
                    <span>Semua pesanan masuk</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="modern-stats-card" style="--card-gradient-start: #f093fb; --card-gradient-end: #f5576c;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="stats-icon-wrapper">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>
                <p class="stats-label mb-2">Pending</p>
                <h2 class="stats-value">{{ $stats['pending_orders'] }}</h2>
                <div class="stats-footer">
                    <i class="fas fa-hourglass-half"></i>
                    <span>Menunggu proses</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="modern-stats-card" style="--card-gradient-start: #4facfe; --card-gradient-end: #00f2fe;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="stats-icon-wrapper">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
                <p class="stats-label mb-2">Total Pelanggan</p>
                <h2 class="stats-value">{{ $stats['total_customers'] }}</h2>
                <div class="stats-footer">
                    <i class="fas fa-user-check"></i>
                    <span>Terdaftar aktif</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="modern-stats-card" style="--card-gradient-start: #43e97b; --card-gradient-end: #38f9d7;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="stats-icon-wrapper">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                </div>
                <p class="stats-label mb-2">Total Revenue</p>
                <h2 class="stats-value" style="font-size: 1.75rem;">Rp {{ number_format($stats['total_revenue'] / 1000000, 1) }}JT</h2>
                <div class="stats-footer">
                    <i class="fas fa-check-circle"></i>
                    <span>Pendapatan terbayar</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Orders -->
<div class="card border-0 shadow-sm mb-4" style="border-radius: 20px; overflow: hidden;">
    <div class="card-header bg-white border-0 py-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-1" style="color: var(--dn-navy); font-weight: 700;">
                    <i class="fas fa-receipt me-2" style="color: var(--dn-blue);"></i>Pesanan Terbaru
                </h5>
                <p class="text-muted mb-0 small">Pesanan yang baru masuk hari ini</p>
            </div>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-primary" style="border-radius: 12px; padding: 0.6rem 1.5rem;">
                Lihat Semua <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table modern-table mb-0 datatable no-paging no-search no-info">
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Pelanggan</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentOrders as $order)
                    <tr>
                        <td>
                            <strong style="color: var(--dn-navy); font-size: 0.9rem;">
                                {{ $order->invoice_number }}
                            </strong>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div>
                                    <strong style="color: var(--dn-navy);">{{ $order->user->full_name }}</strong>
                                </div>
                            </div>
                        </td>
                        <td>
                            {{ $order->order_date->format('d M Y') }}
                        </td>
                        <td>
                            <strong style="color: var(--dn-navy); font-size: 0.95rem;">
                                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                            </strong>
                        </td>
                        <td>{!! $order->status_badge !!}</td>
                        <td>
                            <a href="{{ route('admin.orders.show', $order->order_id) }}" class="btn btn-sm btn-info" style="border-radius: 10px; padding: 0.4rem 1rem; color: white;">
                                <i class="fas fa-eye me-1"></i> Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <div class="py-4">
                                <i class="fas fa-inbox fa-4x mb-3" style="color: #e9ecef;"></i>
                                <p class="text-muted mb-0">Belum ada pesanan hari ini</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Orders by Status Chart -->
<div class="card border-0 shadow-sm" style="border-radius: 20px; overflow: hidden;">
    <div class="card-header bg-white border-0 py-4">
        <div class="d-flex align-items-center">
            <div style="width: 48px; height: 48px; background: linear-gradient(135deg, #667eea, #764ba2); border-radius: 14px; display: flex; align-items: center; justify-content: center; margin-right: 1rem;">
                <i class="fas fa-chart-pie" style="color: white; font-size: 1.5rem;"></i>
            </div>
            <div>
                <h5 class="mb-1" style="color: var(--dn-navy); font-weight: 700;">Statistik Pesanan</h5>
                <p class="text-muted mb-0 small">Distribusi status pesanan saat ini</p>
            </div>
        </div>
    </div>
    <div class="card-body p-4">
        <div class="row g-4">
            @foreach($ordersByStatus as $item)
            <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="chart-stat-box">
                    <div class="chart-stat-value">{{ $item->count }}</div>
                    <div class="chart-stat-label">{{ $item->status }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection