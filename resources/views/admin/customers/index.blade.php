@extends('admin.layouts.app')

@section('title', 'Manajemen Customer')

@push('styles')
<style>
    .modern-customer-card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        overflow: hidden;
    }
    
    .search-wrapper {
        position: relative;
        max-width: 400px;
    }
    
    .search-wrapper input {
        border-radius: 12px;
        padding: 0.75rem 1rem 0.75rem 3rem;
        border: 2px solid #e9ecef;
        transition: all 0.3s ease;
    }
    
    .search-wrapper input:focus {
        border-color: var(--dn-blue);
        box-shadow: 0 0 0 0.2rem rgba(50, 115, 186, 0.15);
    }
    
    .search-wrapper i {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--dn-blue);
    }
    
    .customer-table {
        border: none;
    }
    
    .customer-table thead {
        background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    }
    
    .customer-table thead th {
        border: none;
        font-weight: 700;
        color: var(--dn-navy);
        padding: 1.25rem 1.5rem;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 1px;
    }
    
    .customer-table tbody tr {
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
    }
    
    .customer-table tbody td {
        border: none;
        padding: 1.25rem 1.5rem;
        vertical-align: middle;
    }
    
    .order-badge {
        background: #e9ecef;
        color: #495057;
        padding: 0.5rem 1rem;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.85rem;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .address-card {
        background: rgba(102, 126, 234, 0.05);
        border-radius: 10px;
        padding: 0.75rem;
        border-left: 3px solid var(--dn-blue);
    }
    
    .empty-state {
        padding: 4rem 2rem;
        text-align: center;
    }
    
    .empty-state-icon {
        width: 120px;
        height: 120px;
        margin: 0 auto 1.5rem;
        background: linear-gradient(135deg, #e9ecef, #dee2e6);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .empty-state-icon i {
        font-size: 3.5rem;
        color: #adb5bd;
    }
</style>
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1" style="color: var(--dn-navy); font-family: 'Playfair Display', serif; font-weight: 700;">
            <i class="fas fa-users me-3" style="color: var(--dn-blue);"></i>Manajemen Customer
        </h2>
        <p class="text-muted mb-0">Kelola dan pantau data pelanggan DN Auto</p>
    </div>
</div>

<div class="modern-customer-card">
    <div class="card-header bg-white border-0 py-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h5 class="mb-1" style="color: var(--dn-navy); font-weight: 700;">
                    <i class="fas fa-address-book me-2" style="color: var(--dn-blue);"></i>Daftar Customer
                </h5>
                <p class="text-muted mb-0 small">Total {{ $customers->total() }} pelanggan terdaftar</p>
            </div>
            <form action="{{ route('admin.customers.index') }}" method="GET" class="search-wrapper">
                <i class="fas fa-search"></i>
                <input type="text" name="search" class="form-control" 
                       placeholder="Cari nama, email, atau alamat..." value="{{ request('search') }}">
                @if(request('search'))
                    <a href="{{ route('admin.customers.index') }}" 
                       class="btn btn-sm btn-outline-secondary" 
                       style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); border-radius: 8px;">
                        <i class="fas fa-times"></i>
                    </a>
                @endif
            </form>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table customer-table mb-0">
                <thead>
                    <tr>
                        <th style="width: 5%">#</th>
                        <th style="width: 25%">Pelanggan</th>
                        <th style="width: 20%">Kontak</th>
                        <th style="width: 35%">Alamat</th>
                        <th style="width: 15%" class="text-center">Total Order</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $customer)
                    <tr>
                        <td class="text-muted fw-bold">{{ ($customers->currentPage() - 1) * $customers->perPage() + $loop->iteration }}</td>
                        <td>
                            <div>
                                <strong style="color: var(--dn-navy); font-size: 1rem;">{{ $customer->full_name }}</strong>
                                <div class="text-muted small">ID: #{{ $customer->user_id }}</div>
                            </div>
                        </td>
                        <td>
                            @if($customer->email)
                                <span>{{ $customer->email }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex">
                                <i class="fas fa-map-marker-alt text-muted mt-1 me-2" style="width: 16px;"></i>
                                <div>
                                    @if($admin_address = $customer->addresses->first())
                                        <span style="color: var(--dn-navy);">{{ $admin_address->full_address }}</span>
                                        <br>
                                        <small class="text-muted">{{ $admin_address->label }}</small>
                                    @else
                                        <span class="text-muted small">Belum ada alamat utama</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="text-center">
                            <span class="order-badge">
                                {{ $customer->orders_count }} Pesanan
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <div class="empty-state-icon">
                                    <i class="fas fa-users"></i>
                                </div>
                                <h5 style="color: var(--dn-navy); font-weight: 600;">Belum Ada Customer</h5>
                                <p class="text-muted">Data pelanggan akan muncul di sini setelah ada yang mendaftar</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($customers->hasPages())
    <div class="card-footer bg-white border-0 py-4">
        <div class="d-flex justify-content-between align-items-center">
            <div class="text-muted">
                <i class="fas fa-info-circle me-2"></i>
                Menampilkan {{ $customers->firstItem() }} - {{ $customers->lastItem() }} dari {{ $customers->total() }} customer
            </div>
            {{ $customers->appends(request()->query())->links() }}
        </div>
    </div>
    @endif
</div>
@endsection
