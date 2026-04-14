<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rice Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold m-0">🌾 Rice Inventory</h2>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-danger btn-sm">Logout</button>
        </form>
    </div>

    <div class="bento-card mb-4">
        <form action="{{ route('rice.store') }}" method="POST" class="row g-3">
            @csrf
            <div class="col-md-4">
                <input type="text" name="name" class="form-control" placeholder="Rice Name (e.g. Jasmine)" required>
            </div>
            <div class="col-md-3">
                <input type="number" step="0.01" name="price" class="form-control" placeholder="Price per kg" required>
            </div>
            <div class="col-md-2">
                <input type="number" name="stock" class="form-control" placeholder="Stock" required>
            </div>
            <div class="col-md-3">
            <button type="submit" class="btn btn-primary w-100">Add Product</button>            </div>
        </form>
    </div>

    <div class="table-container shadow-sm">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th class="ps-4">ID</th>
                    <th>Rice Name</th>
                    <th>Price/kg</th>
                    <th>Stock</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($riceItems as $item)
                <tr class="align-middle">
                    <td class="ps-4 text-muted">#{{ $item->id }}</td>
                    <td class="fw-bold">{{ $item->name }}</td>
                    <td>₱{{ number_format($item->price, 2) }}</td>
                    <td><span class="badge-stock">{{ $item->stock }} kg</span></td>
                    <td class="text-center">
                        <form action="{{ route('rice.destroy', $item->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete" onclick="return confirm('Delete this item?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">
        <a href="{{ route('orders.index') }}" class="text-decoration-none fw-bold text-primary">→ Go to Order Management</a>
    </div>
</div>
</body>
</html>