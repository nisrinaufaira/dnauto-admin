@extends('admin.layouts.app')

@section('title', 'Detail Customer')

@section('content')
<div class="mb-4">
    <div class="d-flex align-items-center gap-2 mb-2">
        <a href="{{ route('admin.customers.index') }}" class="btn btn-sm btn-outline-primary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
        <h4 class="mb-0" style="color: var(--dn-navy); font-family: 'Playfair Display', serif; font-weight: 700;">Detail Customer</h4>
    </div>
    <p class="mb-0" style="color: var(--dn-blue); font-size: 0.875rem;">Informasi lengkap pelanggan</p>
</div>

<!-- Customer Info Card -->
<div class="card mb-4">
    <div class="card-header" style="background: var(--dn-navy); color: white;">
        <h5 class="mb-0"><i class="fas fa-user"></i> Informasi Customer</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="text-muted">Nama Lengkap</label>
                    <p class="mb-0"><strong>{{ $customer->full_name }}</strong></p>
                </div>
                <div class="mb-3">
                    <label class="text-muted">Email</label>
                    <p class="mb-0">{{ $customer->email ?? '-' }}</p>
                </div>
                <div class="mb-3">
                    <label class="text-muted">Nomor Telepon</label>
                    <p class="mb-0">{{ $customer->phone ?? '-' }}</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="text-muted">Tanggal Bergabung</label>
                    <p class="mb-0">{{ $customer->created_at ? $customer->created_at->format('d M Y, H:i') : '-' }}</p>
                </div>
                <div class="mb-3">
                    <label class="text-muted">Total Pesanan</label>
                    <p class="mb-0"><span class="badge bg-primary">{{ $totalOrders }} Pesanan</span></p>
                </div>
                <div class="mb-3">
                    <label class="text-muted">Total Belanja</label>
                    <p class="mb-0"><strong style="color: var(--dn-navy); font-size: 1.2rem;">Rp {{ number_format($totalSpent, 0, ',', '.') }}</strong></p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistics -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card" style="border-left: 4px solid var(--dn-navy);">
            <div class="card-body">
                <p class="text-muted mb-1">Total Pesanan</p>
                <h3 class="mb-0" style="color: var(--dn-navy);">{{ $totalOrders }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card" style="border-left: 4px solid #28a745;">
            <div class="card-body">
                <p class="text-muted mb-1">Pesanan Selesai</p>
                <h3 class="mb-0" style="color: #28a745;">{{ $completedOrders }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card" style="border-left: 4px solid var(--dn-blue);">
            <div class="card-body">
                <p class="text-muted mb-1">Total Belanja</p>
                <h3 class="mb-0" style="color: var(--dn-blue);">Rp {{ number_format($totalSpent, 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>
</div>

<!-- Order History -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-history"></i> Riwayat Pesanan</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th style="width: 5%">#</th>
                        <th>Order ID</th>
                        <th>Tanggal</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customer->orders as $order)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><code>{{ $order->order_id }}</code></td>
                        <td>{{ $order->created_at ? $order->created_at->format('d M Y') : '-' }}</td>
                        <td>
                            @foreach($order->orderItems as $item)
                                <small>{{ $item->product->name ?? 'Produk Dihapus' }} ({{ $item->quantity }}x)</small><br>
                            @endforeach
                        </td>
                        <td><strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong></td>
                        <td>
                            @if($order->status == 'pending')
                                <span class="badge bg-warning">Pending</span>
                            @elseif($order->status == 'processing')
                                <span class="badge bg-info">Processing</span>
                            @elseif($order->status == 'completed')
                                <span class="badge bg-success">Completed</span>
                            @elseif($order->status == 'cancelled')
                                <span class="badge bg-danger">Cancelled</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">Belum ada pesanan</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
