@extends('admin.layout')
@section('title', 'Categories')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <p class="text-muted mb-0">Manage your product categories</p>
    <a href="/admin/categories/create" class="btn btn-primary d-flex align-items-center gap-2">
        <i class="bi bi-plus-lg"></i> Add Category
    </a>
</div>

<div class="card">
    <div class="card-header"><i class="bi bi-tags-fill me-2 text-warning"></i>All Categories</div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th class="ps-4">#</th>
                    <th>Name</th>
                    <th>Slug</th>
                    <th>Products</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                <tr>
                    <td class="ps-4 text-muted">{{ $category->id }}</td>
                    <td class="fw-semibold">{{ $category->name }}</td>
                    <td><code class="text-muted">{{ $category->slug }}</code></td>
                    <td><span class="badge bg-light text-dark border">{{ $category->products_count ?? $category->products()->count() }}</span></td>
                    <td>
                        <a href="/admin/categories/{{ $category->id }}/edit" class="btn btn-sm btn-outline-warning me-1">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <form action="/admin/categories/{{ $category->id }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Delete this category?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center py-4 text-muted">No categories yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
