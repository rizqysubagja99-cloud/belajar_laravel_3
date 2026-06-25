@extends('layouts.master')

@section('title', 'Detail Kategori')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3"><i class="bi bi-tag"></i> Detail Kategori</h1>
    <div>
        <a href="{{ route('categories.edit', $category) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <a href="{{ route('categories.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <h5 class="card-title mb-3">Informasi Kategori</h5>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="text-muted small">Nama Kategori</label>
                <div class="form-control bg-light">{{ $category->name }}</div>
            </div>
            <div class="col-md-6 mb-3">
                <label class="text-muted small">Slug</label>
                <div class="form-control bg-light text-primary">{{ $category->slug }}</div>
            </div>
            <div class="col-md-6 mb-3">
                <label class="text-muted small">Deskripsi</label>
                <div class="form-control bg-light">{{ $category->description ?? '-' }}</div>
            </div>
            <div class="col-md-3 mb-3">
                <label class="text-muted small">Status</label>
                <div>
                    @if($category->is_active)
                        <span class="badge bg-success fs-6"><i class="bi bi-check-circle"></i> Aktif</span>
                    @else
                        <span class="badge bg-secondary fs-6">Nonaktif</span>
                    @endif
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <label class="text-muted small">Total Produk</label>
                <div>
                    <span class="badge bg-primary fs-6">{{ $category->products->count() }} produk</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-box"></i> Produk dalam Kategori Ini</h5>
        <a href="{{ route('products.create') }}" class="btn btn-sm btn-primary">
            + Tambah Produk
        </a>
    </div>
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($category->products as $product)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->formatted_price }}</td>
                    <td>{{ $product->stock }}</td>
                    <td>
                        <span class="badge bg-success">{{ $product->status->value }}</span>
                    </td>
                    <td>
                        <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-info">
                            <i class="bi bi-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4">
                        <i class="bi bi-inbox fs-1 text-muted d-block"></i>
                        Belum ada produk dalam kategori ini.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
