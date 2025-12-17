@extends('admin.layouts.app')

@section('title', 'Produk')

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Header Section -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1" style="color: var(--dn-navy); font-family: 'Playfair Display', serif; font-weight: 700;">
            <i class="fas fa-box-open"></i> Katalog Produk
        </h4>
        <p class="mb-0" style="color: var(--dn-blue); font-size: 0.875rem;">Produk towing DN Auto</p>
    </div>
</div>

<!-- Read-Only Info Card -->
<div class="alert alert-info border-0 mb-4" style="background: linear-gradient(135deg, #E1EBF7 0%, #F5FAFF 100%); border-left: 4px solid var(--dn-blue) !important; box-shadow: 0 3px 15px rgba(50, 115, 186, 0.1);">
    <div class="d-flex align-items-center">
        <div style="width: 50px; height: 50px; background: linear-gradient(135deg, var(--dn-blue), var(--dn-navy)); border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-right: 1rem;">
            <i class="fas fa-lock" style="color: white; font-size: 1.5rem;"></i>
        </div>
        <div>
            <h6 class="mb-1" style="color: var(--dn-navy); font-weight: 600;">Mode Read-Only</h6>
            <p class="mb-0" style="color: var(--dn-blue); font-size: 0.875rem;">
                Data produk hanya dapat dilihat. Kelola produk melalui <strong>Supabase Dashboard</strong> atau SQL Editor.
            </p>
        </div>
    </div>
</div>

<!-- Search Bar -->
<div class="card mb-4" style="border: none; box-shadow: 0 3px 15px rgba(1, 32, 95, 0.08);">
    <div class="card-body">
        <form action="{{ route('admin.products.index') }}" method="GET" class="d-flex gap-2">
            <div class="input-group">
                <span class="input-group-text" style="background: var(--dn-pale-blue); border-color: var(--dn-light-blue);">
                    <i class="fas fa-search" style="color: var(--dn-blue);"></i>
                </span>
                <input type="text" name="search" class="form-control" 
                       placeholder="Cari nama produk atau deskripsi..." 
                       value="{{ request('search') }}"
                       style="border-color: var(--dn-light-blue);">
            </div>
            <button type="submit" class="btn btn-primary" style="min-width: 120px;">
                <i class="fas fa-search"></i> Cari
            </button>
            @if(request('search'))
                <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-times"></i> Reset
                </a>
            @endif
        </form>
    </div>
</div>

<!-- Products Grid -->
<div class="row g-4">
    @forelse($products as $product)
    <div class="col-md-6 col-lg-4">
        <div class="card h-100 product-card" style="border: none; box-shadow: 0 5px 20px rgba(1, 32, 95, 0.08); transition: all 0.3s ease; overflow: hidden;">
            <div style="background: linear-gradient(135deg, var(--dn-navy) 0%, var(--dn-blue) 100%); padding: 1.5rem; position: relative; overflow: hidden;">
                <div style="position: absolute; top: -30px; right: -30px; width: 100px; height: 100px; background: rgba(255,255,255,0.1); border-radius: 50%;"></div>
                <div style="position: absolute; bottom: -20px; left: -20px; width: 80px; height: 80px; background: rgba(255,255,255,0.05); border-radius: 50%;"></div>
                
                <div style="position: relative; z-index: 1;">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div style="width: 50px; height: 50px; background: rgba(255,255,255,0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-car" style="color: white; font-size: 1.5rem;"></i>
                        </div>
                        @if($product->is_active)
                            <span class="badge" style="background: rgba(40, 167, 69, 0.9); padding: 0.5rem 1rem; border-radius: 20px;">
                                <i class="fas fa-check-circle"></i> Aktif
                            </span>
                        @else
                            <span class="badge" style="background: rgba(108, 117, 125, 0.9); padding: 0.5rem 1rem; border-radius: 20px;">
                                <i class="fas fa-times-circle"></i> Nonaktif
                            </span>
                        @endif
                    </div>
                    
                    <h5 class="mb-2" style="color: white; font-weight: 700; font-size: 1.1rem;">
                        {{ $product->name }}
                    </h5>
                    
                    <div style="background: rgba(255,255,255,0.2); border-radius: 8px; padding: 0.75rem; backdrop-filter: blur(10px);">
                        <div style="color: rgba(255,255,255,0.8); font-size: 0.75rem; margin-bottom: 0.25rem;">HARGA</div>
                        <div style="color: white; font-size: 1.5rem; font-weight: 700;">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card-body" style="padding: 1.5rem;">
                @if($product->description)
                    <p class="text-muted mb-0" style="font-size: 0.875rem; line-height: 1.6;">
                        {{ Str::limit($product->description, 100) }}
                    </p>
                @else
                    <p class="text-muted mb-0" style="font-size: 0.875rem; font-style: italic;">
                        Tidak ada deskripsi
                    </p>
                @endif
            </div>
            
            <div class="card-footer" style="background: var(--dn-pale-blue); border: none; padding: 1rem 1.5rem;">
                <div class="d-flex align-items-center justify-content-between">
                    <span style="color: var(--dn-blue); font-size: 0.875rem; font-weight: 500;">
                        <i class="fas fa-eye"></i> View Only
                    </span>
                    <div style="width: 35px; height: 35px; background: white; border-radius: 8px; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 8px rgba(1, 32, 95, 0.1);">
                        <i class="fas fa-lock" style="color: var(--dn-blue); font-size: 0.875rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="card" style="border: 2px dashed var(--dn-light-blue); background: var(--dn-pale-blue);">
            <div class="card-body text-center py-5">
                <div style="width: 100px; height: 100px; background: linear-gradient(135deg, var(--dn-blue), var(--dn-navy)); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem;">
                    <i class="fas fa-box-open" style="color: white; font-size: 3rem;"></i>
                </div>
                <h5 style="color: var(--dn-navy); font-weight: 600; margin-bottom: 0.5rem;">Belum Ada Produk</h5>
                <p class="text-muted mb-3">Tambahkan produk pertama melalui Supabase Dashboard</p>
                <a href="https://supabase.com" target="_blank" class="btn btn-primary">
                    <i class="fas fa-external-link-alt"></i> Buka Supabase
                </a>
            </div>
        </div>
    </div>
    @endforelse
</div>

@if($products->hasPages())
<div class="card mt-4" style="border: none; box-shadow: 0 3px 15px rgba(1, 32, 95, 0.08);">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
            <div style="color: var(--dn-blue); font-weight: 500;">
                Menampilkan {{ $products->firstItem() }} - {{ $products->lastItem() }} dari {{ $products->total() }} produk
            </div>
            {{ $products->appends(request()->query())->links() }}
        </div>
    </div>
</div>
@endif

<style>
.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(1, 32, 95, 0.15) !important;
}
</style>
@endsection
