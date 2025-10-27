@extends('layouts.app')

@section('title', 'Point of Sale')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Transaksi POS</h3>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <div class="input-group">
                                <input type="text" class="form-control" id="search-product" placeholder="Cari produk...">
                                <div class="input-group-append">
                                    <button class="btn btn-primary">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row" id="products-grid">
                        <!-- Products will be loaded here dynamically -->
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Keranjang</h3>
                </div>
                <div class="card-body">
                    <div class="cart-items">
                        <!-- Cart items will be displayed here -->
                    </div>
                    <div class="total-section mt-3">
                        <h4>Total: <span id="cart-total">Rp 0</span></h4>
                    </div>
                    <div class="checkout-section mt-3">
                        <button class="btn btn-success btn-block">
                            <i class="fas fa-cash-register"></i> Proses Pembayaran
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Load products
    loadProducts();
    
    // Search functionality
    const searchInput = document.getElementById('search-product');
    searchInput.addEventListener('input', debounce(function(e) {
        loadProducts(e.target.value);
    }, 300));
});

function loadProducts(search = '') {
    fetch(`/api/products?search=${search}`)
        .then(response => response.json())
        .then(data => {
            const grid = document.getElementById('products-grid');
            grid.innerHTML = data.map(product => `
                <div class="col-md-4 mb-3">
                    <div class="card product-card">
                        <img src="${product.photo_url}" class="card-img-top" alt="${product.name}">
                        <div class="card-body">
                            <h5 class="card-title">${product.name}</h5>
                            <p class="card-text">Rp ${product.price}</p>
                            <button class="btn btn-primary btn-sm" onclick="addToCart(${product.id})">
                                <i class="fas fa-plus"></i> Tambah
                            </button>
                        </div>
                    </div>
                </div>
            `).join('');
        });
}

function addToCart(productId) {
    // Implement add to cart functionality
}

function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}
</script>
@endpush

@push('styles')
<style>
.product-card {
    transition: transform 0.2s;
}
.product-card:hover {
    transform: translateY(-5px);
}
.cart-items {
    max-height: 400px;
    overflow-y: auto;
}
</style>
@endpush