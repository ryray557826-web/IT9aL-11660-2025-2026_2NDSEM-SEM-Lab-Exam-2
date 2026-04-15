<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<div class="container py-5">
    <h2 class="fw-bold mb-4">🛒 Order & Payment</h2>

    <div class="bento-card mb-4">
        <form action="{{ route('orders.store') }}" method="POST" class="row g-3">
            @csrf
            <div class="col-md-5">
                <select name="rice_id" class="form-select" required>
                    <option value="" selected disabled>Select Rice Variety</option>
                    @foreach($riceItems as $rice)
                        <option value="{{ $rice->id }}">{{ $rice->name }} (₱{{ $rice->price }}/kg)</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <input type="number" name="quantity" class="form-control" placeholder="Qty in kg" min="1" required>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-success w-100">Place Order</button>
            </div>
        </form>
    </div>

    <div class="table-container shadow-sm">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th class="ps-4">Customer</th>
                    <th>Variety</th>
                    <th>Qty</th>
                    <th>Total Price</th>
                    <th>Status</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                <tr class="align-middle">
                    <td class="ps-4 text-muted">{{ $order->user->name }}</td>
                    <td class="fw-bold">{{ $order->rice->name }}</td>
                    <td>{{ $order->quantity }}kg</td>
                    <td class="text-primary fw-bold">₱{{ number_format($order->total_price, 2) }}</td>
                    <td class="p-3 border">
                    @if($order->status == 'paid')
                        <span class="badge-paid">PAID</span>
                    @else
                        <span class="badge-unpaid">UNPAID</span>
                    @endif
</td>
                    <td class="text-center">
                        @if($order->status == 'unpaid')
                        <form action="{{ route('orders.pay', $order->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn-edit border-0" style="background: none;">Mark as Paid</button>
                        </form>
                        @else
                            <span class="text-muted small italic">Transaction Closed</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">
        <a href="{{ route('rice.index') }}" class="text-decoration-none fw-bold text-secondary">← Back to Inventory</a>
    </div>
    <div class="mt-4">
        <a href="{{ route('payments.history') }}" class="text-decoration-none fw-bold text-secondary">← Go to Payments</a>
    </div>
</div>
</body>
</html>