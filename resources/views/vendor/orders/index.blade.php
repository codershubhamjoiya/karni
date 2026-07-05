@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>Vendor Orders</h1>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($orders->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Items</th>
                        <th>Order Date</th>
                        <th>Status</th>
                        <th>Total</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $orderItem)
                        <tr>
                            <td><strong>#{{ $orderItem->order->id }}</strong></td>
                            <td>{{ $orderItem->order->user->name }}</td>
                            <td>{{ $orderItem->order->items->count() }}</td>
                            <td>{{ $orderItem->order->created_at->format('d M Y') }}</td>
                            <td>
                                <span class="badge bg-{{ $orderItem->order->status_badge }}">
                                    {{ ucfirst($orderItem->order->status) }}
                                </span>
                            </td>
                            <td><strong>₹{{ number_format($orderItem->order->total_amount, 2) }}</strong></td>
                            <td>
                                <a href="{{ route('vendor.orders.show', $orderItem->order) }}" class="btn btn-sm btn-outline-primary">
                                    View
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $orders->links() }}
    @else
        <div class="alert alert-info text-center py-5">
            <h4>No orders yet</h4>
            <p>Your orders will appear here once customers place orders for your products.</p>
        </div>
    @endif
</div>
@endsection
