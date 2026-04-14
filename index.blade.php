<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Rice Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <h2 class="fw-bold m-0">🏠 Control Panel</h2>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-danger">Logout</button>
        </form>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="bento-card h-100 text-center p-5">
                <div class="display-4 mb-3">🌾</div>
                <h3 class="fw-bold">Rice Inventory</h3>
                <p class="text-muted">Manage your rice varieties, prices, and stock levels.</p>
                <a href="{{ route('rice.index') }}" class="btn btn-primary px-4">Manage Rice</a>
            </div>
        </div>

        <div class="col-md-6">
            <div class="bento-card h-100 text-center p-5">
                <div class="display-4 mb-3">🛒</div>
                <h3 class="fw-bold">Order System</h3>
                <p class="text-muted">Create new orders and track customer payment status.</p>
                <a href="{{ route('orders.index') }}" class="btn btn-success px-4">View Orders</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>