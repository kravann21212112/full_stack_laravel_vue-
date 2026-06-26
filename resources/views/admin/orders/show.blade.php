@extends('admin.layout')
@section('title', 'Order #' . $order->id)
@section('content')

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="/admin/orders" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Back</a>
    <span class="text-muted">Order details</span>
</div>

@php $colors = ['pending'=>'warning','processing'=>'info','completed'=>'success','cancelled'=>'danger']; @endphp

<div class="row g-4">
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-person-fill me-2 text-warning"></i>Customer</div>
            <div class="card-body">
                <p class="fw-semibold mb-1">{{ $order->user->name }}</p>
                <p class="text-muted small mb-3">{{ $order->user->email }}</p>
                <div class="border-top pt-3">
                    <p class="text-muted small mb-1">Delivery Address</p>
                    <p class="mb-0">{{ $order->address }}</p>
                </div>
                <div class="border-top pt-3 mt-3">
                    <p class="text-muted small mb-1">Order Status</p>
                    <span class="badge bg-{{ $colors[$order->status] ?? 'secondary' }}-subtle text-{{ $colors[$order->status] ?? 'secondary' }} border border-{{ $colors[$order->status] ?? 'secondary' }}-subtle fs-6">
                        {{ ucfirst($order->status) }}
                    </span>
                </div>
                <div class="border-top pt-3 mt-3">
                    <p class="text-muted small mb-1">Order Date</p>
                    <p class="mb-0">{{ $order->created_at->format('M d, Y H:i') }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header"><i class="bi bi-bag-fill me-2 text-warning"></i>Order Items</div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Product</th>
                            <th>Unit Price</th>
                            <th>Qty</th>
                            <th class="pe-4 text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                        <tr>
                            <td class="ps-4 fw-semibold">{{ $item->product->name }}</td>
                            <td>${{ number_format($item->price, 2) }}</td>
                            <td>× {{ $item->quantity }}</td>
                            <td class="pe-4 text-end fw-semibold">${{ number_format($item->price * $item->quantity, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="border-top">
                        <tr>
                            <td colspan="3" class="ps-4 fw-bold fs-6">Order Total</td>
                            <td class="pe-4 text-end fw-bold fs-5 text-success">${{ number_format($order->total, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
