@extends('admin.layout')
@section('title', 'Create Category')
@section('content')

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header"><i class="bi bi-plus-circle me-2 text-warning"></i>New Category</div>
            <div class="card-body p-4">
                @if($errors->any())
                    <div class="alert alert-danger d-flex gap-2"><i class="bi bi-exclamation-circle-fill"></i>{{ $errors->first() }}</div>
                @endif
                <form action="/admin/categories" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Category Name</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="e.g. Electronics" required autofocus>
                        <div class="form-text">Slug will be auto-generated.</div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">Create Category</button>
                        <a href="/admin/categories" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
