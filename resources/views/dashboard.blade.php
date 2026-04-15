<x-app-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .bento-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            transition: transform 0.2s, box-shadow 0.2s;
            border: none;
            position: relative; /* Required for stretched-link */
            cursor: pointer;
        }
        .bento-card:hover { 
            transform: translateY(-5px); 
            box-shadow: 0 8px 15px rgba(0,0,0,0.1);
        }
        .bg-rice { border-top: 5px solid #3b82f6; } 
        .bg-order { border-top: 5px solid #22c55e; } 
        .bg-pay { border-top: 5px solid #eab308; } 
    </style>        
    
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="bento-card bg-rice p-4 text-center h-100">
                        <div class="fs-1 mb-2">🌾</div>
                        <h4 class="fw-bold">Rice Menu</h4>
                        <p class="text-muted small">Update varieties and stock.</p>
                        <a href="{{ route('rice.index') }}" class="btn btn-primary w-100 stretched-link">Open Inventory</a>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="bento-card bg-order p-4 text-center h-100">
                        <div class="fs-1 mb-2">🛒</div>
                        <h4 class="fw-bold">Orders</h4>
                        <p class="text-muted small">Track and create new sales.</p>
                        <a href="{{ route('orders.index') }}" class="btn btn-success w-100 stretched-link">Manage Orders</a>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="bento-card bg-pay p-4 text-center h-100">
                        <div class="fs-1 mb-2">💳</div>
                        <h4 class="fw-bold">Payments</h4>
                        <p class="text-muted small">Mark as paid and check totals.</p>
                        <a href="{{ route('payments.history') }}" class="btn btn-warning w-100 text-white stretched-link">View Payments</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>