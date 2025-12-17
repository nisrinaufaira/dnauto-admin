@extends('admin.layouts.app')

@section('title', 'Detail Pesanan')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="row">
    <!-- Order Info -->
    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-header bg-white">
                <h5 class="mb-0">Informasi Pesanan</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Invoice:</strong> {{ $order->invoice_number }}
                    </div>
                    <div class="col-md-6">
                        <strong>Tanggal:</strong> {{ $order->order_date->format('d/m/Y') }}
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Pelanggan:</strong> {{ $order->user->full_name }}
                    </div>
                    <div class="col-md-6">
                        <strong>Telepon:</strong> {{ $order->user->phone }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <strong>Status:</strong> {!! $order->status_badge !!}
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Items -->
        <div class="card mb-3">
            <div class="card-header bg-white">
                <h5 class="mb-0">Detail Item</h5>
            </div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Mobil</th>
                            <th>Qty</th>
                            <th>Harga</th>
                            <th>Pemasangan</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                        <tr>
                            <td>{{ $item->product->name }}</td>
                            <td>{{ $item->car_brand }} {{ $item->car_model }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                            <td>
                                @if($item->need_installation)
                                    {{ $item->area->area_name }}<br>
                                    <small>Rp {{ number_format($item->installation_price, 0, ',', '.') }}</small><br>
                                    <small>{{ $item->installation_date?->format('d/m/Y') }} {{ $item->installation_time }}</small>
                                @else
                                    -
                                @endif
                            </td>
                            <td><strong>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</strong></td>
                        </tr>
                        @endforeach
                        <tr>
                            <td colspan="5" class="text-end"><strong>TOTAL:</strong></td>
                            <td><strong class="text-primary">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Shipping Address -->
        @if($order->address)
        <div class="card mb-3">
            <div class="card-header bg-white">
                <h5 class="mb-0">Alamat Pengiriman</h5>
            </div>
            <div class="card-body">
                <p class="mb-1"><strong>{{ $order->address->recipient_name }}</strong></p>
                <p class="mb-1">{{ $order->address->recipient_phone }}</p>
                <p class="mb-0">{{ $order->address->full_address }}</p>
            </div>
        </div>
        @endif
    </div>

    <!-- Sidebar -->
    <div class="col-md-4">
        <!-- Update Status -->
        <div class="card mb-3">
            <div class="card-header bg-white">
                <h5 class="mb-0">Update Status</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.orders.status', $order->order_id) }}" method="POST">
                    @csrf
                    <select name="status" class="form-select mb-2">
                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                        <option value="ready" {{ $order->status == 'ready' ? 'selected' : '' }}>Ready</option>
                        <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-save"></i> Update Status
                    </button>
                </form>
            </div>
        </div>

        <!-- Payment Info -->
        <div class="card mb-3">
            <div class="card-header bg-white">
                <h5 class="mb-0">Informasi Pembayaran</h5>
            </div>
            <div class="card-body">
                <p><strong>Tipe:</strong> {{ $order->payment_type == 'full' ? 'Full Payment' : 'DP' }}</p>
                
                @if($order->payment_type == 'dp')
                    <p><strong>DP:</strong> Rp {{ number_format($order->dp_amount, 0, ',', '.') }}</p>
                    <p><strong>Sisa:</strong> Rp {{ number_format($order->remaining_amount, 0, ',', '.') }}</p>
                @endif

                <hr>

                <p>
                    <strong>Status DP:</strong>
                    @if($order->dp_paid)
                        <span class="badge bg-success">Terbayar</span>
                    @else
                        <span class="badge bg-warning">Belum Bayar</span>
                    @endif
                </p>

                <p>
                    <strong>Status Lunas:</strong>
                    @if($order->full_paid)
                        <span class="badge bg-success">Lunas</span>
                    @else
                        <span class="badge bg-warning">Belum Lunas</span>
                    @endif
                </p>
            </div>
        </div>

        <!-- Payment Proofs -->
        @if($order->paymentProofs->count() > 0)
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">Bukti Pembayaran</h5>
            </div>
            <div class="card-body">
                @foreach($order->paymentProofs as $proof)
                <div class="border-bottom pb-2 mb-2">
                    <p class="mb-1">
                        <strong>{{ strtoupper($proof->payment_type) }}</strong>
                        <span class="badge bg-{{ $proof->status == 'verified' ? 'success' : ($proof->status == 'rejected' ? 'danger' : 'warning') }}">
                            {{ $proof->status }}
                        </span>
                    </p>
                    <p class="mb-1">Rp {{ number_format($proof->amount, 0, ',', '.') }}</p>
                    <small class="text-muted">{{ $proof->uploaded_at->format('d/m/Y H:i') }}</small>
                    @if($proof->proof_image_url)
                    <br>
                    <a href="{{ $proof->proof_image_url }}" target="_blank" class="btn btn-sm btn-info mt-1">
                        <i class="fas fa-image"></i> Lihat Bukti
                    </a>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
@endsection