@extends('layouts.app')

@section('title','Activity')
@section('page_title','Transaction Activity')

@section('content')
<div class="container-fluid">

    {{-- FILTER BAR --}}
    <form method="GET" class="row g-2 mb-4">
        <div class="col-md-2">
            <select name="wallet" class="form-select bg-dark text-white">
                <option value="">All Wallets</option>
                @foreach($wallets as $w)
                    <option value="{{ $w }}" {{ request('wallet')==$w?'selected':'' }}>
                        {{ substr($w,0,10) }}...
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <select name="direction" class="form-select bg-dark text-white">
                <option value="">All</option>
                <option value="SENT" {{ request('direction')=='SENT'?'selected':'' }}>Sent</option>
                <option value="RECEIVED" {{ request('direction')=='RECEIVED'?'selected':'' }}>Received</option>
            </select>
        </div>

        <div class="col-md-2">
            <select name="token" class="form-select bg-dark text-white">
                <option value="">All Tokens</option>
                <option value="VD">VD</option>
                <option value="USDT">USDT</option>
            </select>
        </div>

        <div class="col-md-2">
            <input type="date" name="from_date" class="form-control bg-dark text-white" value="{{ request('from_date') }}">
        </div>

        <div class="col-md-2">
            <input type="date" name="to_date" class="form-control bg-dark text-white" value="{{ request('to_date') }}">
        </div>

        <div class="col-md-2">
            <input type="text" name="search" class="form-control bg-dark text-white" placeholder="Search hash/address">
        </div>

        <div class="col-md-2">
            <input type="number" step="any" name="min_amount" class="form-control bg-dark text-white" placeholder="Min Amt">
        </div>

        <div class="col-md-2">
            <input type="number" step="any" name="max_amount" class="form-control bg-dark text-white" placeholder="Max Amt">
        </div>

        <div class="col-md-2">
            <button class="btn btn-primary w-100">Apply</button>
        </div>

        <div class="col-md-2">
            <a href="{{ route('activity.export') }}" class="btn btn-outline-secondary w-100">
                Export CSV
            </a>
        </div>
    </form>

    {{-- TABLE --}}
    <div class="table-responsive">
        <table class="table table-dark table-hover align-middle">
            <thead class="text-gray">
                <tr>
                    <th>Type</th>
                    <th>Token</th>
                    <th>From → To</th>
                    <th>Amount</th>
                    <th>Tx Hash</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transactions as $tx)
                <tr>
                    <td>
                        <span class="badge {{ $tx->direction=='SENT'?'bg-danger-soft text-danger':'bg-success-soft text-success' }}">
                            {{ $tx->direction }}
                        </span>
                    </td>
                    <td class="fw-bold text-warning">{{ $tx->token }}</td>
                    <td style="font-size:11px">
                        F: {{ substr($tx->from_address,0,8) }}...<br>
                        T: {{ substr($tx->to_address,0,8) }}...
                    </td>
                    <td class="{{ $tx->direction=='SENT'?'text-danger':'text-success' }}">
                        {{ $tx->amount }}
                    </td>
                    <td>
                        <a href="https://bscscan.com/tx/{{ $tx->tx_hash }}" target="_blank">
                            {{ substr($tx->tx_hash,0,12) }}...
                        </a>
                    </td>
                    <td class="text-gray">{{ date('d M H:i', strtotime($tx->created_at)) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{ $transactions->links() }}

</div>

<style>
.bg-success-soft{background:rgba(40,167,69,.12)}
.bg-danger-soft{background:rgba(220,53,69,.12)}
</style>
@endsection
