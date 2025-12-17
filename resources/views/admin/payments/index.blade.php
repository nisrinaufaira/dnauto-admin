@extends('admin.layouts.app')

@section('title', 'Pembayaran')

@push('styles')
<style>
    .payment-filter-card {
        background: white;
        border-radius: 16px;
        border: none;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.06);
        overflow: hidden;
    }
    
    .payment-card {
        border: none;
        border-radius: 20px;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        height: 100%;
        position: relative;
    }
    
    .payment-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 12px 35px rgba(0, 0, 0, 0.15);
    }
    
    .payment-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 6px;
        background: linear-gradient(90deg, var(--status-color-1), var(--status-color-2));
    }
    
    .payment-card.pending {
        --status-color-1: #f093fb;
        --status-color-2: #f5576c;
    }
    
    .payment-card.verified {
        --status-color-1: #43e97b;
        --status-color-2: #38f9d7;
    }
    
    .payment-card.rejected {
        --status-color-1: #fa709a;
        --status-color-2: #fee140;
    }
    
    .payment-image-wrapper {
        position: relative;
        overflow: hidden;
        border-radius: 14px;
        cursor: pointer;
    }
    
    .payment-image-wrapper img {
        width: 100%;
        height: 220px;
        object-fit: cover;
        transition: transform 0.4s ease;
    }
    
    .payment-image-wrapper:hover img {
        transform: scale(1.1);
    }
    
    .payment-image-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    
    .payment-image-wrapper:hover .payment-image-overlay {
        opacity: 1;
    }
    
    .payment-image-overlay i {
        color: white;
        font-size: 2.5rem;
    }
    
    .payment-status-badge {
        padding: 0.5rem 1.25rem;
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        display: inline-block;
    }
    
    .payment-status-badge.pending {
        background: linear-gradient(135deg, #f093fb, #f5576c);
        color: white;
    }
    
    .payment-status-badge.verified {
        background: linear-gradient(135deg, #43e97b, #38f9d7);
        color: white;
    }
    
    .payment-status-badge.rejected {
        background: linear-gradient(135deg, #fa709a, #fee140);
        color: white;
    }
    
    .payment-info-item {
        margin-bottom: 1.25rem;
        padding: 0.75rem;
        background: rgba(0, 0, 0, 0.02);
        border-radius: 10px;
        border-left: 3px solid var(--dn-blue);
    }
    
    .payment-info-label {
        font-size: 0.75rem;
        color: #6c757d;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0.4rem;
    }
    
    .payment-info-value {
        font-size: 0.95rem;
        color: var(--dn-navy);
        font-weight: 600;
        margin: 0;
    }
    
    .payment-actions {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }
    
    .payment-btn {
        border: none;
        border-radius: 12px;
        padding: 0.85rem 1.5rem;
        font-weight: 700;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }
    
    .payment-btn-verify {
        background: linear-gradient(135deg, #43e97b, #38f9d7);
        color: white;
    }
    
    .payment-btn-verify:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(67, 233, 123, 0.4);
    }
    
    .payment-btn-reject {
        background: linear-gradient(135deg, #fa709a, #fee140);
        color: white;
    }
    
    .payment-btn-reject:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(250, 112, 154, 0.4);
    }
    
    .filter-select {
        border-radius: 12px;
        border: 2px solid #e9ecef;
        padding: 0.75rem 1rem;
        font-weight: 600;
        color: var(--dn-navy);
        transition: all 0.3s ease;
    }
    
    .filter-select:focus {
        border-color: var(--dn-blue);
        box-shadow: 0 0 0 0.2rem rgba(50, 115, 186, 0.15);
    }
    
    .empty-payment-state {
        text-align: center;
        padding: 5rem 2rem;
    }
    
    .empty-payment-icon {
        width: 140px;
        height: 140px;
        margin: 0 auto 2rem;
        background: linear-gradient(135deg, #e9ecef, #dee2e6);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .empty-payment-icon i {
        font-size: 4rem;
        color: #adb5bd;
    }
</style>
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1" style="color: var(--dn-navy); font-family: 'Playfair Display', serif; font-weight: 700;">
            <i class="fas fa-file-invoice-dollar me-3" style="color: var(--dn-blue);"></i>Verifikasi Pembayaran
        </h2>
        <p class="text-muted mb-0">Kelola dan verifikasi bukti pembayaran dari pelanggan</p>
    </div>
</div>

<div class="payment-filter-card mb-4">
    <div class="card-body p-4">
        <form method="GET" action="{{ route('admin.payments.index') }}" class="row g-3 align-items-center">
            <div class="col-md-4">
                <label class="form-label fw-bold" style="color: var(--dn-navy);">
                    <i class="fas fa-filter me-2" style="color: var(--dn-blue);"></i>Filter Status Pembayaran
                </label>
                <select name="status" class="form-select filter-select" onchange="this.form.submit()">
                    <option value="">🔍 Semua Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>⏳ Pending</option>
                    <option value="verified" {{ request('status') == 'verified' ? 'selected' : '' }}>✅ Verified</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>❌ Rejected</option>
                </select>
            </div>
            <div class="col-md-8">
                <div class="d-flex gap-3 align-items-end h-100">
                    <div class="flex-grow-1">
                        <div class="p-3 rounded-3" style="background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <small class="text-muted d-block mb-1">Total Pembayaran</small>
                                    <h5 class="mb-0" style="color: var(--dn-navy); font-weight: 700;">{{ $payments->total() }} Transaksi</h5>
                                </div>
                                <i class="fas fa-receipt fa-2x" style="color: var(--dn-blue); opacity: 0.3;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="row g-4">
    @forelse($payments as $payment)
    <div class="col-lg-4 col-md-6">
        <div class="payment-card {{ $payment->status }}">
            <div class="card-header bg-white border-0 py-3 px-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted d-block mb-1">Invoice</small>
                        <strong style="color: var(--dn-navy); font-size: 1rem;">#{{ $payment->order->invoice_number }}</strong>
                    </div>
                    @if($payment->status == 'pending')
                        <span class="payment-status-badge pending">⏳ Pending</span>
                    @elseif($payment->status == 'verified')
                        <span class="payment-status-badge verified">✅ Verified</span>
                    @else
                        <span class="payment-status-badge rejected">❌ Rejected</span>
                    @endif
                </div>
            </div>
            
            <div class="card-body p-4">
                <div class="payment-image-wrapper mb-4">
                    <img src="{{ asset('storage/' . $payment->payment_proof_path) }}" 
                         alt="Bukti Pembayaran"
                         onclick="showImageModal('{{ asset('storage/' . $payment->payment_proof_path) }}')">
                    <div class="payment-image-overlay">
                        <i class="fas fa-search-plus"></i>
                    </div>
                </div>
                
                <div class="payment-info-item">
                    <div class="payment-info-label">
                        <i class="fas fa-user me-1"></i>Pelanggan
                    </div>
                    <p class="payment-info-value">{{ $payment->order->user->full_name }}</p>
                </div>
                
                <div class="payment-info-item">
                    <div class="payment-info-label">
                        <i class="fas fa-money-bill-wave me-1"></i>Total Pembayaran
                    </div>
                    <p class="payment-info-value" style="font-size: 1.25rem;">
                        Rp {{ number_format($payment->order->total_amount, 0, ',', '.') }}
                    </p>
                </div>
                
                <div class="payment-info-item">
                    <div class="payment-info-label">
                        <i class="fas fa-calendar-alt me-1"></i>Tanggal Upload
                    </div>
                    <p class="payment-info-value">{{ $payment->uploaded_at->format('d M Y, H:i') }} WIB</p>
                </div>
                
                @if($payment->notes)
                <div class="payment-info-item">
                    <div class="payment-info-label">
                        <i class="fas fa-sticky-note me-1"></i>Catatan
                    </div>
                    <p class="payment-info-value">{{ $payment->notes }}</p>
                </div>
                @endif
                
                @if($payment->verified_at)
                <div class="payment-info-item">
                    <div class="payment-info-label">
                        <i class="fas fa-check-circle me-1"></i>Diverifikasi
                    </div>
                    <p class="payment-info-value">{{ $payment->verified_at->format('d M Y, H:i') }} WIB</p>
                </div>
                @endif
            </div>
            
            @if($payment->status == 'pending')
            <div class="card-footer bg-white border-0 py-3 px-4">
                <div class="payment-actions">
                    <form action="{{ route('admin.payments.verify', $payment->proof_id) }}" method="POST">
                        @csrf
                        <button type="submit" class="payment-btn payment-btn-verify w-100" onclick="return confirm('Verifikasi pembayaran ini?')">
                            <i class="fas fa-check-circle"></i> Verifikasi Pembayaran
                        </button>
                    </form>
                    <form action="{{ route('admin.payments.reject', $payment->proof_id) }}" method="POST">
                        @csrf
                        <button type="submit" class="payment-btn payment-btn-reject w-100" onclick="return confirm('Tolak pembayaran ini?')">
                            <i class="fas fa-times-circle"></i> Tolak Pembayaran
                        </button>
                    </form>
                </div>
            </div>
            @endif
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="card border-0 shadow-sm" style="border-radius: 20px;">
            <div class="card-body">
                <div class="empty-payment-state">
                    <div class="empty-payment-icon">
                        <i class="fas fa-file-invoice"></i>
                    </div>
                    <h4 style="color: var(--dn-navy); font-weight: 700;">Belum Ada Bukti Pembayaran</h4>
                    <p class="text-muted">Bukti pembayaran dari pelanggan akan muncul di sini</p>
                </div>
            </div>
        </div>
    </div>
    @endforelse
</div>

@if($payments->hasPages())
<div class="mt-4">
    <div class="card border-0 shadow-sm" style="border-radius: 16px;">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-muted">
                    <i class="fas fa-info-circle me-2"></i>
                    Menampilkan {{ $payments->firstItem() }} - {{ $payments->lastItem() }} dari {{ $payments->total() }} pembayaran
                </div>
                {{ $payments->links() }}
            </div>
        </div>
    </div>
</div>
@endif

<!-- Image Modal -->
<div class="modal fade" id="imageModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="border-radius: 20px; overflow: hidden; border: none;">
            <div class="modal-header border-0 bg-white py-3">
                <h5 class="modal-title" style="color: var(--dn-navy); font-weight: 700;">
                    <i class="fas fa-image me-2" style="color: var(--dn-blue);"></i>Bukti Pembayaran
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center p-0">
                <img id="modalImage" src="" alt="Bukti Pembayaran" style="max-width: 100%; height: auto;">
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function showImageModal(imageSrc) {
    document.getElementById('modalImage').src = imageSrc;
    const modal = new bootstrap.Modal(document.getElementById('imageModal'));
    modal.show();
}
</script>
@endpush
@endsection
