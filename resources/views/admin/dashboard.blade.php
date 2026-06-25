<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Segoe UI',sans-serif; background:#f0f2f5; }

        .sidebar { width:240px; background:#1e293b; position:fixed;
            height:100vh; padding:1.5rem 1.25rem; }
        .sidebar-brand { color:#fff; font-weight:700; font-size:1.2rem;
            padding-bottom:1rem; border-bottom:1px solid rgba(255,255,255,0.1); }
        .sidebar-nav a { display:block; color:rgba(255,255,255,0.7);
            padding:.6rem .75rem; border-radius:.4rem;
            text-decoration:none; font-size:.9rem; margin-top:.3rem; }
        .sidebar-nav a.active, .sidebar-nav a:hover {
            background:rgba(255,255,255,0.1); color:#fff; }

        .main-content { margin-left:240px; padding:2rem; }

        .topbar { display:flex; justify-content:space-between;
            align-items:center; margin-bottom:1.5rem; }

        .filter-bar { background:#fff; border-radius:.6rem; padding:1rem 1.25rem;
            display:flex; gap:1rem; align-items:center; flex-wrap:wrap;
            margin-bottom:1.5rem; box-shadow:0 1px 4px rgba(0,0,0,.06); }
        .period-btn { padding:.35rem .85rem; border:1.5px solid #e2e8f0;
            border-radius:.4rem; background:#fff; cursor:pointer; font-size:.85rem; }
        .period-btn.active { background:#1e293b; color:#fff; border-color:#1e293b; }
        .filter-bar select, .filter-bar input[type=date] {
            padding:.35rem .75rem; border:1.5px solid #e2e8f0;
            border-radius:.4rem; font-size:.85rem; }
        .filter-btn { background:#1e293b; color:#fff; border:none;
            padding:.4rem 1rem; border-radius:.4rem; cursor:pointer; font-size:.85rem; }

        .cards { display:grid; grid-template-columns:repeat(4,1fr);
            gap:1rem; margin-bottom:1rem; }
        .cards-3 { display:grid; grid-template-columns:repeat(3,1fr);
            gap:1rem; margin-bottom:1rem; }
        .card-stat { background:#fff; border-radius:.6rem; padding:1.25rem 1.5rem;
            box-shadow:0 1px 4px rgba(0,0,0,.06);
            display:flex; align-items:center; gap:1rem; }
        .card-stat .icon { width:44px; height:44px; border-radius:.5rem;
            display:flex; align-items:center; justify-content:center; font-size:1.3rem; }
        .card-stat .label { font-size:.78rem; color:#64748b; }
        .card-stat .value { font-size:1.1rem; font-weight:700; color:#1e293b; }

        .grid-2 { display:grid; grid-template-columns:1fr 1fr; gap:1rem; margin-bottom:1rem; }
        .card { background:#fff; border-radius:.6rem;
            box-shadow:0 1px 4px rgba(0,0,0,.06); overflow:hidden; }
        .card-header { padding:1rem 1.25rem; border-bottom:1px solid #f1f5f9;
            font-weight:600; font-size:.95rem; color:#1e293b; }
        .card-body { padding:1rem 1.25rem; }

        table { width:100%; border-collapse:collapse; font-size:.85rem; }
        th { text-align:left; padding:.5rem .75rem;
            background:#f8fafc; color:#64748b; font-weight:600; }
        td { padding:.5rem .75rem; border-bottom:1px solid #f1f5f9; }

        .rank { width:28px; height:28px; border-radius:50%;
            background:#1e293b; color:#fff;
            display:inline-flex; align-items:center;
            justify-content:center; font-size:.75rem; font-weight:700; }
        .rank-1 { background:#f59e0b; }
        .rank-2 { background:#94a3b8; }
        .rank-3 { background:#b45309; }

        .bar-wrap { background:#f1f5f9; border-radius:4px; height:8px; }
        .bar-fill  { background:#1e293b; height:8px; border-radius:4px; }

        .category-item { display:flex; justify-content:space-between;
            align-items:center; padding:.5rem 0;
            border-bottom:1px solid #f1f5f9; }
        .category-item:last-child { border-bottom:none; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-brand">🏪 Toko App</div>
    <nav class="sidebar-nav">
        <a href="{{ route('admin.dashboard') }}" class="active">📊 Dashboard</a>
        <a href="#">📦 Produk</a>
        <a href="#">🏷️ Kategori</a>
    </nav>
</div>

<div class="main-content">

    {{-- TOPBAR --}}
    <div class="topbar">
        <div>
            <h1 style="font-size:1.4rem;color:#1e293b">Dashboard Laporan</h1>
            <div style="font-size:.85rem;color:#64748b">{{ now()->format('l, d F Y') }}</div>
        </div>
        <div style="font-size:.85rem;color:#64748b">
            {{ $startDate->format('d M Y') }} – {{ $endDate->format('d M Y') }}
            <span style="background:#22c55e;color:#fff;padding:.2rem .5rem;
                border-radius:.3rem;font-size:.75rem;margin-left:.5rem;">● Live</span>
        </div>
    </div>

    {{-- FILTER --}}
    <form method="GET" action="{{ route('admin.dashboard') }}">
        <div class="filter-bar">
            <span style="font-size:.85rem;color:#64748b">PERIODE</span>
            @foreach(['7'=>'7 Hari','30'=>'30 Hari','90'=>'90 Hari','custom'=>'Custom'] as $val=>$label)
                <button type="button" class="period-btn {{ $period==$val?'active':'' }}"
                    onclick="setPeriod('{{ $val }}')">{{ $label }}</button>
            @endforeach
            <input type="hidden" name="period" id="periodInput" value="{{ $period }}">
            <div id="customDates" style="display:{{ $period=='custom'?'flex':'none' }};gap:.5rem">
                <input type="date" name="start_date"
                    value="{{ $period=='custom'?$startDate->format('Y-m-d'):'' }}">
                <input type="date" name="end_date"
                    value="{{ $period=='custom'?$endDate->format('Y-m-d'):'' }}">
            </div>
            <select name="category_id">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ $categoryFilter==$cat->id?'selected':'' }}>
                        {{ $cat->name }}</option>
                @endforeach
            </select>
            <select name="status">
                <option value="">Semua Status</option>
                @foreach($statuses as $s)
                    <option value="{{ $s }}" {{ $statusFilter==$s?'selected':'' }}>
                        {{ ucfirst($s) }}</option>
                @endforeach
            </select>
            <button type="submit" class="filter-btn">▼ Terapkan</button>
            <a href="{{ route('admin.dashboard') }}"
                style="font-size:.85rem;color:#64748b;text-decoration:none;">↺ Reset</a>
        </div>
    </form>

    {{-- STAT CARDS --}}
    <div class="cards">
        <div class="card-stat">
            <div class="icon" style="background:#dbeafe">💰</div>
            <div>
                <div class="label">Total Revenue</div>
                <div class="value">Rp {{ number_format($summary['total_revenue'],0,',','.') }}</div>
            </div>
        </div>
        <div class="card-stat">
            <div class="icon" style="background:#dcfce7">🛒</div>
            <div>
                <div class="label">Total Order</div>
                <div class="value">{{ number_format($summary['total_orders']) }}</div>
            </div>
        </div>
        <div class="card-stat">
            <div class="icon" style="background:#fef9c3">📦</div>
            <div>
                <div class="label">Produk Aktif</div>
                <div class="value">{{ number_format($summary['total_products']) }}</div>
            </div>
        </div>
        <div class="card-stat">
            <div class="icon" style="background:#fce7f3">👤</div>
            <div>
                <div class="label">Total User</div>
                <div class="value">{{ number_format($summary['total_users']) }}</div>
            </div>
        </div>
    </div>

    {{-- KUPON CARDS --}}
    <div class="cards-3">
        <div class="card-stat">
            <div class="icon" style="background:#d1fae5">🎟️</div>
            <div>
                <div class="label">Kupon Aktif</div>
                <div class="value">{{ $couponStats['active'] }}</div>
            </div>
        </div>
        <div class="card-stat">
            <div class="icon" style="background:#fee2e2">⏰</div>
            <div>
                <div class="label">Kupon Kadaluarsa</div>
                <div class="value">{{ $couponStats['expired'] }}</div>
            </div>
        </div>
        <div class="card-stat">
            <div class="icon" style="background:#e0e7ff">📊</div>
            <div>
                <div class="label">Total Penggunaan Kupon</div>
                <div class="value">{{ number_format($couponStats['total_used']) }}</div>
            </div>
        </div>
    </div>

    {{-- TOP PRODUK & REVENUE --}}
    <div class="grid-2">
        <div class="card">
            <div class="card-header">🏆 Top 10 Produk Terlaris</div>
            <div class="card-body" style="padding:0">
                <table>
                    <thead>
                        <tr>
                            <th>#</th><th>PRODUK</th><th>QTY</th><th>REVENUE</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($topProducts as $i => $p)
                        <tr>
                            <td><span class="rank rank-{{ $i+1 }}">{{ $i+1 }}</span></td>
                            <td>
                                <div style="font-weight:600">{{ $p->name }}</div>
                                <div style="font-size:.75rem;color:#64748b">{{ $p->category_name }}</div>
                            </td>
                            <td>{{ number_format($p->total_qty) }}</td>
                            <td>Rp {{ number_format($p->total_revenue,0,',','.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">🎯 Revenue per Kategori</div>
            <div class="card-body">
                <canvas id="revenueChart" height="250"></canvas>
            </div>
        </div>
    </div>

    {{-- SENTIMEN & ORDER STATUS --}}
    <div class="grid-2">
        <div class="card">
            <div class="card-header">⭐ Analisis Sentimen Rating</div>
            <div class="card-body">
                <canvas id="sentimentChart" height="250"></canvas>
                <div style="display:flex;justify-content:center;gap:1.5rem;margin-top:1rem;font-size:.85rem">
                    <span>🟢 Positif: {{ $sentimentSummary['Positif'] }}</span>
                    <span>🟡 Netral: {{ $sentimentSummary['Netral'] }}</span>
                    <span>🔴 Negatif: {{ $sentimentSummary['Negatif'] }}</span>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">📦 Revenue per Kategori (Detail)</div>
            <div class="card-body">
                @php $maxRev = $revenueByCategory->max('total_revenue') ?: 1; @endphp
                @foreach($revenueByCategory as $cat)
                <div class="category-item">
                    <div style="flex:1">
                        <div style="display:flex;justify-content:space-between;margin-bottom:.3rem">
                            <span style="font-weight:600">{{ $cat->name }}</span>
                            <span style="font-size:.8rem;color:#64748b">
                                Rp {{ number_format($cat->total_revenue,0,',','.') }}
                            </span>
                        </div>
                        <div class="bar-wrap">
                            <div class="bar-fill"
                                style="width:{{ round(($cat->total_revenue/$maxRev)*100) }}%"></div>
                        </div>
                        <div style="font-size:.75rem;color:#94a3b8;margin-top:.2rem">
                            {{ number_format($cat->total_items) }} item ·
                            {{ number_format($cat->total_orders) }} order
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

</div>

<script>
function setPeriod(val) {
    document.getElementById('periodInput').value = val;
    document.getElementById('customDates').style.display = val === 'custom' ? 'flex' : 'none';
    document.querySelectorAll('.period-btn').forEach(b => b.classList.remove('active'));
    event.target.classList.add('active');
}

// Grafik Revenue per Kategori
const revenueCtx = document.getElementById('revenueChart').getContext('2d');
new Chart(revenueCtx, {
    type: 'bar',
    data: {
        labels: {!! json_encode($revenueByCategory->pluck('name')) !!},
        datasets: [{
            label: 'Revenue',
            data: {!! json_encode($revenueByCategory->pluck('total_revenue')) !!},
            backgroundColor: ['#3b82f6','#10b981','#f59e0b','#ef4444','#8b5cf6'],
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { ticks: { callback: v => 'Rp ' + (v/1000000).toFixed(0) + 'jt' } } }
    }
});

// Grafik Sentimen Rating (Donut)
const sentimentCtx = document.getElementById('sentimentChart').getContext('2d');
new Chart(sentimentCtx, {
    type: 'doughnut',
    data: {
        labels: ['Positif (4-5)', 'Netral (3)', 'Negatif (1-2)'],
        datasets: [{
            data: [
                {{ $sentimentSummary['Positif'] }},
                {{ $sentimentSummary['Netral'] }},
                {{ $sentimentSummary['Negatif'] }}
            ],
            backgroundColor: ['#22c55e', '#f59e0b', '#ef4444'],
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom' } }
    }
});
</script>

</body>
</html>
