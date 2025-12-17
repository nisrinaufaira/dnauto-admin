@extends('admin.layouts.app')

@section('title', 'Detail Produk')

@section('content')
<div class="mb-4">
    <div class="d-flex align-items-center gap-2 mb-2">
        <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-primary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
        <h4 class="mb-0" style="color: var(--dn-navy); font-family: 'Playfair Display', serif; font-weight: 700;">Detail Produk</h4>
    </div>
</div>

<div class="card mb-4">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-info-circle"></i> Informasi Produk</h5>
                    <div>
                        @if($product->is_active)
                            <span class="badge" style="background: #28a745;">Aktif</span>
                        @else
                            <span class="badge" style="background: #6c757d;">Nonaktif</span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong>Nama Produk</strong>
                    </div>
                    <div class="col-md-9">
                        {{ $product->name }}
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong>Deskripsi</strong>
                    </div>
                    <div class="col-md-9">
                        {{ $product->description ?? '-' }}
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong>Harga</strong>
                    </div>
                    <div class="col-md-9">
                        <strong style="color: var(--dn-navy); font-size: 1.5rem;">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </strong>
                    </div>
                </div>

                @if($product->created_at)
                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong>Dibuat</strong>
                    </div>
                    <div class="col-md-9">
                        {{ $product->created_at->format('d M Y, H:i') }}
                    </div>
                </div>
                @endif

                @if($product->updated_at)
                <div class="row">
                    <div class="col-md-3">
                        <strong>Update Terakhir</strong>
                    </div>
                    <div class="col-md-9">
                        {{ $product->updated_at->format('d M Y, H:i') }}
                    </div>
                </div>
                @endif
            </div>
            <div class="card-footer">
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.products.edit', $product->product_id) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Edit Produk
                    </a>
                    <form action="{{ route('admin.products.destroy', $product->product_id) }}" method="POST" 
                          onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash"></i> Hapus Produk
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
