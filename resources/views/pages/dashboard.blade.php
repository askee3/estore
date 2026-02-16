@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container">

    <style>
    /* Scoped dashboard styles */
    .dashboard-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }
    .dashboard-title h1 { margin: 0; font-weight:700; letter-spacing:.2px; }
    .dashboard-sub { color: #6b7280; font-size: .95rem; }

    .stats-grid { display:flex; flex-wrap:wrap; gap:1rem; }
    .stat-card { flex:1 1 220px; padding:1rem; border-radius:.75rem; color:#fff; box-shadow:0 6px 18px rgba(15,23,42,.08); }
    .stat-card .icon { float:left; margin-right:.75rem; opacity:.95; }
    .stat-card .meta { overflow:hidden; }
    .stat-card .label { font-size:.9rem; opacity:.9; }
    .stat-card .value { font-size:1.75rem; font-weight:700; margin-top:.25rem; }
    .stat-primary { background: linear-gradient(90deg,#2563eb,#4f46e5); }
    .stat-success { background: linear-gradient(90deg,#10b981,#059669); }
    .stat-accent  { background: linear-gradient(90deg,#f59e0b,#ef4444); }

    .card-panel { background:#fff; border-radius:.6rem; box-shadow:0 6px 20px rgba(2,6,23,.06); padding:1rem; margin-bottom:1.25rem; }
    .card-panel .panel-title { font-weight:600; margin-bottom:.5rem; }

    table.dashboard-table { width:100%; border-collapse:collapse; }
    table.dashboard-table th, table.dashboard-table td { padding:.6rem .75rem; border-bottom:1px solid #eef2f7; }
    table.dashboard-table tbody tr:hover { background:#fbfdff; }
    .actions a, .actions form { margin-right:.35rem; }

    .quick-actions { display:flex; gap:.5rem; flex-wrap:wrap; }
    @media (max-width: 768px) {
        .dashboard-header { flex-direction:column; align-items:flex-start; }
        .quick-actions { width:100%; }
    }
    </style>

    <div class="dashboard-header">
        <div class="dashboard-title">
            <h1>Dashboard</h1>
            <div class="dashboard-sub">Overview of admins, products and recent activity</div>
        </div>

        <div class="quick-actions">
            <a href="{{ route('products.create') }}" class="btn btn-primary">+ Add Product</a>
            <a href="{{ route('admins.create') }}" class="btn btn-outline-secondary">+ Add Admin</a>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="stats-grid mb-3">
        <div class="stat-card stat-primary">
            <i class="fas fa-user-shield fa-2x icon"></i>
            <div class="meta">
                <div class="label">Total Admins</div>
                <div class="value">{{ $totalAdmins }}</div>
            </div>
        </div>

        <div class="stat-card stat-success">
            <i class="fas fa-box-open fa-2x icon"></i>
            <div class="meta">
                <div class="label">Total Products</div>
                <div class="value">{{ $totalProducts }}</div>
            </div>
        </div>

        <div class="stat-card stat-accent">
            <i class="fas fa-users fa-2x icon"></i>
            <div class="meta">
                <div class="label">Recent Admins</div>
                <div class="value">{{ $recentAdmins->count() }}</div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card-panel">
                <div class="panel-title">Recent Admins</div>
                <table class="dashboard-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Registered</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentAdmins as $admin)
                        <tr>
                            <td>{{ $admin->id }}</td>
                            <td>{{ $admin->name }}</td>
                            <td>{{ $admin->email }}</td>
                            <td>{{ $admin->created_at->format('d M Y') }}</td>
                            <td class="actions">
                                <a href="{{ route('admins.show', $admin->id) }}" class="btn btn-sm btn-outline-info">View</a>
                                <a href="{{ route('admins.edit', $admin->id) }}" class="btn btn-sm btn-outline-warning">Edit</a>
                                <form action="{{ route('admins.destroy', $admin->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?');">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card-panel">
                <div class="panel-title">Recent Products</div>
                @php
                    // Group recent products by day label (e.g. "14 Feb") for a small sparkline
                    $prodByDay = $recentProducts->groupBy(function($p) { return $p->created_at->format('d M'); })->map->count();
                @endphp
                <div style="height:110px;margin-bottom:.75rem;">
                    <canvas id="productsChart" width="400" height="110"></canvas>
                </div>
                <table class="dashboard-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Qty</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentProducts as $product)
                        <tr>
                            <td>{{ $product->id }}</td>
                            <td>{{ $product->name }}</td>
                            <td>${{ number_format($product->price, 2) }}</td>
                            <td>{{ $product->quantity }}</td>
                            <td class="actions">
                                <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-outline-warning">Edit</a>
                                <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?');">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    (function(){
        try {
            var ctx = document.getElementById('productsChart');
            if(!ctx) return;
            var labels = @json(array_values($prodByDay->keys()->toArray() ?? []));
            var data = @json(array_values($prodByDay->values()->toArray() ?? []));

            // If there's no data, provide a placeholder
            if(!labels.length) {
                labels = ['No Data']; data = [0];
            }

            var gradient = ctx.getContext('2d').createLinearGradient(0,0,0,110);
            gradient.addColorStop(0, 'rgba(79,70,229,0.6)');
            gradient.addColorStop(1, 'rgba(79,70,229,0.05)');

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Products',
                        data: data,
                        fill: true,
                        backgroundColor: gradient,
                        borderColor: '#4f46e5',
                        pointBackgroundColor: '#fff',
                        pointBorderColor: '#4f46e5',
                        pointRadius: 3,
                        tension: 0.35,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: { x: { display: true, grid: { display: false } }, y: { display: false } }
                }
            });
        } catch(e){ console && console.warn(e); }
    })();
</script>
@endsection