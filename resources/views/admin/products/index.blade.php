@extends('admin.layout')
@section('title', 'Products')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <p class="text-muted mb-0">{{ $products->count() }} products in your store</p>
    <a href="/admin/products/create" class="btn btn-primary d-flex align-items-center gap-2">
        <i class="bi bi-plus-lg"></i> Add Product
    </a>
</div>

<div class="card">
    <div class="card-header"><i class="bi bi-box-seam-fill me-2 text-warning"></i>All Products</div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Product</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td class="ps-4">
                        <div class="d-flex align-items-center gap-3">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" width="44" height="44"
                                     style="object-fit:cover;border-radius:8px;border:1px solid #e2e8f0">
                            @else
                                <div style="width:44px;height:44px;background:#f1f5f9;border-radius:8px;display:flex;align-items:center;justify-content:center">
                                    <i class="bi bi-image text-muted"></i>
                                </div>
                            @endif
                            <span class="fw-semibold">{{ $product->name }}</span>
                        </div>
                    </td>
                    <td><span class="badge bg-light text-dark border">{{ $product->category->name }}</span></td>
                    <td class="fw-semibold text-success">${{ number_format($product->price, 2) }}</td>
                    <td>
                        <span class="badge {{ $product->stock > 10 ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-danger-subtle text-danger border border-danger-subtle' }}">
                            {{ $product->stock }} left
                        </span>
                    </td>
                    <td>
                        <a href="/admin/products/{{ $product->id }}/edit" class="btn btn-sm btn-outline-warning me-1">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <form action="/admin/products/{{ $product->id }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Delete this product?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center py-4 text-muted">No products yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
