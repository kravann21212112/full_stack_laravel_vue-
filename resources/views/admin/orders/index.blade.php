@extends('admin.layout')
@section('title', 'Orders')
@section('content')

<div class="mb-4">
    <p class="text-muted mb-0">{{ $orders->count() }} total orders</p>
</div>

<div class="card">
    <div class="card-header"><i class="bi bi-receipt-cutoff me-2 text-warning"></i>All Orders</div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Order</th>
                    <th>Customer</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                @php $colors = ['pending'=>'warning','processing'=>'info','completed'=>'success','cancelled'=>'danger']; @endphp
                <tr>
                    <td class="ps-4 fw-semibold">#{{ $order->id }}</td>
                    <td>
                        <div class="fw-semibold">{{ $order->user->name }}</div>
                        <div class="text-muted small">{{ $order->user->email }}</div>
                    </td>
                    <td><span class="badge bg-light text-dark border">{{ $order->items->count() }} items</span></td>
                    <td class="fw-semibold">${{ number_format($order->total, 2) }}</td>
                    <td>
                        <span class="badge bg-{{ $colors[$order->status] ?? 'secondary' }}-subtle text-{{ $colors[$order->status] ?? 'secondary' }} border border-{{ $colors[$order->status] ?? 'secondary' }}-subtle">
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>
                    <td class="text-muted">{{ $order->created_at->format('M d, Y') }}</td>
                    <td><a href="/admin/orders/{{ $order->id }}" class="btn btn-sm btn-outline-primary">View</a></td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-4 text-muted">No orders yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
