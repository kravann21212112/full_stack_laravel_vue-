@extends('admin.layout')
@section('title', 'Dashboard')
@section('content')

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="icon" style="background:#eff6ff">
                <i class="bi bi-box-seam-fill" style="color:#3b82f6"></i>
            </div>
            <div>
                <p class="value">{{ $totalProducts }}</p>
                <p class="label">Total Products</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="icon" style="background:#f0fdf4">
                <i class="bi bi-tags-fill" style="color:#22c55e"></i>
            </div>
            <div>
                <p class="value">{{ $totalCategories }}</p>
                <p class="label">Categories</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="icon" style="background:#fffbeb">
                <i class="bi bi-receipt-cutoff" style="color:#f59e0b"></i>
            </div>
            <div>
                <p class="value">{{ $totalOrders }}</p>
                <p class="label">Total Orders</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="icon" style="background:#fdf4ff">
                <i class="bi bi-people-fill" style="color:#a855f7"></i>
            </div>
            <div>
                <p class="value">{{ $totalUsers }}</p>
                <p class="label">Customers</p>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-clock-history me-2 text-warning"></i>Recent Orders</span>
        <a href="/admin/orders" class="btn btn-sm btn-outline-secondary">View All</a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Order #</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentOrders as $order)
                <tr>
                    <td class="ps-4 fw-semibold">#{{ $order->id }}</td>
                    <td>{{ $order->user->name }}</td>
                    <td class="fw-semibold">${{ number_format($order->total, 2) }}</td>
                    <td>
                        @php
                            $colors = ['pending'=>'warning','processing'=>'info','completed'=>'success','cancelled'=>'danger'];
                            $color = $colors[$order->status] ?? 'secondary';
                        @endphp
                        <span class="badge bg-{{ $color }}-subtle text-{{ $color }} border border-{{ $color }}-subtle">
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>
                    <td class="text-muted">{{ $order->created_at->format('M d, Y') }}</td>
                    <td><a href="/admin/orders/{{ $order->id }}" class="btn btn-sm btn-outline-primary">View</a></td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-4 text-muted">No orders yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
