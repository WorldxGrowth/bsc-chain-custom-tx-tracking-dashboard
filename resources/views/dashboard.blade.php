@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid pb-5">

    {{-- ================= VD COIN STATS ================= --}}
    <h5 class="fw-bold mb-3 text-warning">VD Coin Overview</h5>
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="p-3 rounded-4 border border-secondary" style="background: var(--card-bg);">
                <small class="text-gray">Today Sent VD</small>
                <h5 class="text-danger">{{ number_format($vd['today_sent'],2) }}</h5>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-3 rounded-4 border border-secondary" style="background: var(--card-bg);">
                <small class="text-gray">Today Received VD</small>
                <h5 class="text-success">{{ number_format($vd['today_received'],2) }}</h5>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-3 rounded-4 border border-secondary" style="background: var(--card-bg);">
                <small class="text-gray">7 Days Sent VD</small>
                <h5>{{ number_format($vd['week_sent'],2) }}</h5>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-3 rounded-4 border border-secondary" style="background: var(--card-bg);">
                <small class="text-gray">30 Days Sent VD</small>
                <h5>{{ number_format($vd['month_sent'],2) }}</h5>
            </div>
        </div>
    </div>

    {{-- ================= USDT STATS ================= --}}
    <h6 class="fw-bold mb-3 text-info">USDT Overview</h6>
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="p-3 rounded-4 border border-secondary" style="background: var(--card-bg);">
                <small class="text-gray">Today Sent USDT</small>
                <h5 class="text-danger">{{ number_format($usdt['today_sent'],2) }}</h5>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-3 rounded-4 border border-secondary" style="background: var(--card-bg);">
                <small class="text-gray">Today Received USDT</small>
                <h5 class="text-success">{{ number_format($usdt['today_received'],2) }}</h5>
            </div>
        </div>
    </div>

    {{-- ================= PIE CHARTS ================= --}}
    <div class="row g-4 mb-5">
        <div class="col-md-6">
            <div class="p-4 rounded-4 border border-secondary" style="background: var(--card-bg);">
                <h6 class="fw-bold mb-3">VD Distribution</h6>
                <canvas id="vdPie"></canvas>
            </div>
        </div>
        <div class="col-md-6">
            <div class="p-4 rounded-4 border border-secondary" style="background: var(--card-bg);">
                <h6 class="fw-bold mb-3">USDT Distribution</h6>
                <canvas id="usdtPie"></canvas>
            </div>
        </div>
    </div>

    {{-- ================= LINE CHART ================= --}}
    <div class="p-4 rounded-4 mb-5 border border-secondary" style="background: var(--card-bg);">
        <h6 class="fw-bold mb-3">Daily Volume (All Tokens)</h6>
        <canvas id="lineChart"></canvas>
    </div>

    {{-- ================= TRANSACTION ACTIVITY ================= --}}
    <h5 class="fw-bold mb-3">Transaction Activity</h5>
    <div class="table-responsive">
        <table class="table table-dark table-hover custom-table">
            <thead>
                <tr class="text-gray">
                    <th>Token</th>
                    <th>Type</th>
                    <th>Amount</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($activities as $tx)
                <tr>
                    <td class="fw-bold text-warning">{{ $tx->token }}</td>
                    <td>
                        <span class="badge {{ $tx->direction == 'SENT' ? 'bg-danger-soft text-danger' : 'bg-success-soft text-success' }}">
                            {{ $tx->direction }}
                        </span>
                    </td>
                    <td class="{{ $tx->direction == 'SENT' ? 'text-danger' : 'text-success' }}">
                        {{ number_format($tx->amount,4) }}
                    </td>
                    <td><small>{{ substr($tx->from_address,0,8) }}...</small></td>
                    <td><small>{{ substr($tx->to_address,0,8) }}...</small></td>
                    <td class="text-gray">{{ date('M d H:i', strtotime($tx->created_at)) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- ================= CHART JS ================= --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('vdPie'), {
    type: 'doughnut',
    data: {
        labels: ['Sent', 'Received'],
        datasets: [{
            data: [{{ $pie['vd_sent'] }}, {{ $pie['vd_received'] }}],
            backgroundColor: ['#dc3545','#28a745'],
            borderWidth: 0
        }]
    }
});

new Chart(document.getElementById('usdtPie'), {
    type: 'doughnut',
    data: {
        labels: ['Sent', 'Received'],
        datasets: [{
            data: [{{ $pie['usdt_sent'] }}, {{ $pie['usdt_received'] }}],
            backgroundColor: ['#dc3545','#0dcaf0'],
            borderWidth: 0
        }]
    }
});

new Chart(document.getElementById('lineChart'), {
    type: 'line',
    data: {
        labels: @json($chartData->pluck('date')),
        datasets: [{
            data: @json($chartData->pluck('total')),
            borderColor: '#2f8af5',
            backgroundColor: 'rgba(47,138,245,0.15)',
            fill: true,
            tension: 0.4
        }]
    },
    options: { plugins: { legend: { display: false } } }
});
</script>
@endsection
