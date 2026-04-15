<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment History - Rice Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        .payment-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            border: none;
        }
        .status-paid { background-color: #dcfce7; color: #166534; padding: 4px 12px; border-radius: 20px; font-size: 0.85rem; }
        .status-pending { background-color: #fef9c3; color: #854d0e; padding: 4px 12px; border-radius: 20px; font-size: 0.85rem; }
    </style>
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold m-0">💳 Payment History</h2>
            <p class="text-muted">Track all customer transactions and settlement status.</p>
        </div>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Back to Control Panel</a>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="payment-card p-4 text-center">
                <h6 class="text-muted text-uppercase small fw-bold">Total Collected</h6>
                <h3 class="fw-bold text-success">₱ {{ number_format($totalPaid ?? 0, 2) }}</h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="payment-card p-4 text-center">
                <h6 class="text-muted text-uppercase small fw-bold">Pending Payments</h6>
                <h3 class="fw-bold text-warning">₱ {{ number_format($totalPending ?? 0, 2) }}</h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="payment-card p-4 text-center">
                <h6 class="text-muted text-uppercase small fw-bold">Total Orders</h6>
                <h3 class="fw-bold text-primary">{{ $orders->count() ?? 0 }}</h3>
            </div>
        </div>
    </div>

    <div class="payment-card p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Date</th>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr>
                        <td>{{ $order->created_at->format('M d, Y') }}</td>
                        <td class="fw-bold">#ORD-{{ $order->id }}</td>
                        <td>{{ $order->customer_name ?? 'Walk-in' }}</td>
                        <td>₱ {{ number_format($order->total_price, 2) }}</td>
                        <td>
                            <span class="{{ $order->status == 'paid' ? 'status-paid' : 'status-pending' }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('orders.index', $order->id) }}" class="btn btn-sm btn-light border">Details</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">No payment records found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>