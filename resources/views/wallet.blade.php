@extends('layouts.app')

@section('title', 'Wallet Analytics')
@section('page_title', 'Wallet Navigator')

@section('content')
<div class="container-fluid pb-5">

    {{-- ================= VD SECTION ================= --}}
    <h5 class="fw-bold text-warning mb-3">VD Coin Wallet Stats</h5>
    <div class="row g-3 mb-4">
        @php
            $vdLabels = [
                'Today' => $vd['today'],
                'Yesterday' => $vd['yesterday'],
                '7 Days' => $vd['week'],
                '30 Days' => $vd['month'],
                'All Time' => $vd['all'],
            ];
        @endphp

        @foreach($vdLabels as $label => $value)
        <div class="col-md-2">
            <div class="p-3 rounded-4 border border-secondary h-100" style="background: var(--card-bg);">
                <small class="text-gray">{{ $label }}</small>
                <h5 class="mb-0 text-warning">{{ number_format($value, 2) }}</h5>
            </div>
        </div>
        @endforeach
    </div>

    {{-- ================= USDT SECTION ================= --}}
    <h5 class="fw-bold text-info mb-3">USDT Wallet Stats</h5>
    <div class="row g-3 mb-5">
        @php
            $usdtLabels = [
                'Today' => $usdt['today'],
                'Yesterday' => $usdt['yesterday'],
                '7 Days' => $usdt['week'],
                '30 Days' => $usdt['month'],
                'All Time' => $usdt['all'],
            ];
        @endphp

        @foreach($usdtLabels as $label => $value)
        <div class="col-md-2">
            <div class="p-3 rounded-4 border border-secondary h-100" style="background: var(--card-bg);">
                <small class="text-gray">{{ $label }}</small>
                <h5 class="mb-0 text-info">{{ number_format($value, 2) }}</h5>
            </div>
        </div>
        @endforeach
    </div>

    {{-- ================= WALLET LIST ================= --}}
    <h5 class="fw-bold mb-3">Tracked Wallet Addresses</h5>

    <div class="card bg-transparent border-0">
        <div class="table-responsive">
            <table class="table table-dark table-hover custom-table">
                <thead>
                    <tr class="text-gray">
                        <th>#</th>
                        <th>Wallet Address</th>
                        <th>Status</th>
                        <th>Navigator</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($wallets as $index => $wallet)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="fw-bold text-white">
                            {{ $wallet->from_address ?? $wallet->to_address }}
                        </td>
                        <td>
                            <span class="badge bg-success-soft text-success">Active</span>
                        </td>
                        <td>
                            <a href="https://bscscan.com/address/{{ $wallet->from_address ?? $wallet->to_address }}"
                               target="_blank"
                               class="btn btn-sm btn-outline-primary rounded-pill">
                                View Explorer
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>

<style>
.bg-success-soft {
    background: rgba(40, 167, 69, 0.12);
    border: 1px solid rgba(40, 167, 69, 0.25);
}
.custom-table {
    background: var(--card-bg);
    border-radius: 16px;
    border-collapse: separate;
    border-spacing: 0 8px;
}
.custom-table tbody tr {
    background: rgba(255,255,255,0.03);
}
.custom-table tbody tr:hover {
    background: rgba(47,138,245,0.05);
}
</style>
@endsection
