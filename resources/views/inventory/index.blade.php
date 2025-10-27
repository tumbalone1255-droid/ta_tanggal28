@extends('layouts.app')

@section('title', 'Manajemen Inventory')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h3 class="card-title">Daftar Produk</h3>
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addProductModal">
                    <i class="fas fa-plus"></i> Tambah Produk
                </button>
            </div>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <div class="input-group">
                        <input type="text" class="form-control" id="search-inventory" placeholder="Cari produk...">
                        <div class="input-group-append">
                            <button class="btn btn-primary">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <select class="form-control" id="category-filter">
                        <option value="">Semua Kategori</option>
                        <!-- Categories will be loaded here -->
                    </select>
                </div>
            </div>
            
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Harga Jual</th>
                            <th>Harga Grosir</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="inventory-table-body">
                        <!-- Product data will be loaded here -->
                    </tbody>
                </table>
                <div id="pagination-container" class="mt-3">
                    <!-- Pagination will be rendered here -->
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Product Modal -->
<div class="modal fade" id="addProductModal" tabindex="-1" role="dialog" aria-labelledby="addProductModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addProductModalLabel">Tambah Produk Baru</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="addProductForm" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="product_code">Kode Produk</label>
                                <input type="text" class="form-control" id="product_code" name="code" required>
                            </div>
                            <div class="form-group">
                                <label for="product_name">Nama Produk</label>
                                <input type="text" class="form-control" id="product_name" name="name" required>
                            </div>
                            <div class="form-group">
                                <label for="category_id">Kategori</label>
                                <select class="form-control" id="category_id" name="category_id" required>
                                    <!-- Categories will be loaded here -->
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="regular_price">Harga Jual</label>
                                <input type="number" class="form-control" id="regular_price" name="regular_price" required>
                            </div>
                            <div class="form-group">
                                <label for="wholesale_price">Harga Grosir</label>
                                <input type="number" class="form-control" id="wholesale_price" name="wholesale_price">
                            </div>
                            <div class="form-group">
                                <label for="initial_stock">Stok Awal</label>
                                <input type="number" class="form-control" id="initial_stock" name="initial_stock" required>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="product_image">Foto Produk</label>
                                <input type="file" class="form-control-file" id="product_image" name="image">
                            </div>
                            <div class="form-group">
                                <label for="description">Deskripsi</label>
                                <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    loadCategories();
    loadProducts();
    
    // Search and filter functionality
    document.getElementById('search-inventory').addEventListener('input', debounce(function(e) {
        loadProducts(e.target.value, document.getElementById('category-filter').value);
    }, 300));
    
    document.getElementById('category-filter').addEventListener('change', function(e) {
        loadProducts(document.getElementById('search-inventory').value, e.target.value);
    });
    
    // Form submission
    document.getElementById('addProductForm').addEventListener('submit', function(e) {
        e.preventDefault();
        submitProduct(new FormData(this));
    });
});

function loadCategories() {
    fetch('/api/categories')
        .then(response => response.json())
        .then(categories => {
            const categoryFilter = document.getElementById('category-filter');
            const categorySelect = document.getElementById('category_id');
            const options = categories.map(cat => 
                `<option value="${cat.id}">${cat.name}</option>`
            ).join('');
            
            categoryFilter.innerHTML += options;
            categorySelect.innerHTML = options;
        });
}

function loadProducts(search = '', category = '') {
    fetch(`/api/products?search=${search}&category=${category}`)
        .then(response => response.json())
        .then(data => {
            const tbody = document.getElementById('inventory-table-body');
            tbody.innerHTML = data.data.map(product => `
                <tr>
                    <td>${product.code}</td>
                    <td>${product.name}</td>
                    <td>${product.category.name}</td>
                    <td>${product.stock}</td>
                    <td>Rp ${product.regular_price}</td>
                    <td>Rp ${product.wholesale_price || '-'}</td>
                    <td>
                        <span class="badge badge-${product.stock > 0 ? 'success' : 'danger'}">
                            ${product.stock > 0 ? 'Tersedia' : 'Habis'}
                        </span>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-info" onclick="editProduct(${product.id})">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-danger" onclick="deleteProduct(${product.id})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `).join('');
            
            renderPagination(data.links);
        });
}

function submitProduct(formData) {
    fetch('/api/products', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            $('#addProductModal').modal('hide');
            document.getElementById('addProductForm').reset();
            loadProducts();
            alert('Produk berhasil ditambahkan');
        }
    })
    .catch(error => {
        alert('Terjadi kesalahan saat menyimpan produk');
    });
}

function renderPagination(links) {
    const container = document.getElementById('pagination-container');
    container.innerHTML = `
        <nav>
            <ul class="pagination">
                ${links.map(link => `
                    <li class="page-item ${link.active ? 'active' : ''} ${link.url ? '' : 'disabled'}">
                        <a class="page-link" href="#" ${link.url ? `onclick="loadPage('${link.url}')"` : ''}>
                            ${link.label}
                        </a>
                    </li>
                `).join('')}
            </ul>
        </nav>
    `;
}

function loadPage(url) {
    fetch(url)
        .then(response => response.json())
        .then(data => {
            loadProducts(data.data);
            renderPagination(data.links);
        });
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
.badge {
    padding: 0.5em 1em;
}
.table td, .table th {
    vertical-align: middle;
}
</style>
@endpush