@extends('layouts.app')

@section('title', 'Settings')
@section('page_title', 'Settings')

@section('content')
<div class="container-fluid">

    {{-- PAGE HEADER --}}
    <div class="mb-4">
        <h4 class="fw-bold">System Settings</h4>
        <p class="text-gray small">Manage alerts, notifications and future system preferences</p>
    </div>

    {{-- ALERT EMAIL CARD --}}
    <div class="card bg-transparent border-secondary rounded-4 mb-4">
        <div class="card-header bg-transparent border-bottom border-secondary d-flex justify-content-between align-items-center">
            <div>
                <h6 class="mb-0 fw-bold">
                    <i class="fa-solid fa-envelope-circle-check me-2 text-primary"></i>
                    Alert Emails
                </h6>
                <small class="text-gray">Emails that receive transaction notifications</small>
            </div>
        </div>

        <div class="card-body">

            {{-- ADD EMAIL FORM --}}
            <form method="POST" action="{{ route('settings.alert.email.store') }}" class="row g-2 mb-4">
                @csrf
                <div class="col-md-6">
                    <input type="email" name="email" class="form-control bg-dark text-white border-secondary"
                           placeholder="Enter email address" required>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-primary w-100 fw-bold">
                        <i class="fa-solid fa-plus"></i> Add
                    </button>
                </div>
            </form>

            {{-- EMAIL LIST --}}
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle">
                    <thead class="text-gray">
                        <tr>
                            <th>Email</th>
                            <th>Status</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($emails as $email)
                        <tr>
                            <td>{{ $email->email }}</td>
                            <td>
                                @if($email->is_active)
                                    <span class="badge bg-success-soft text-success">Active</span>
                                @else
                                    <span class="badge bg-danger-soft text-danger">Disabled</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <form method="POST" action="{{ url('setting.alert.email.toggle', $email->id) }}" class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-secondary">
                                        {{ $email->is_active ? 'Disable' : 'Enable' }}
                                    </button>
                                </form>

                                <form method="POST" action="{{ url('setting.alert.email.delete', $email->id) }}" class="d-inline"
                                      onsubmit="return confirm('You Can't Delete this email?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center text-gray">No alert emails configured</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    {{-- FUTURE SETTINGS PLACEHOLDER --}}
    <div class="card bg-transparent border-secondary rounded-4 opacity-50">
        <div class="card-body text-center text-gray">
            <i class="fa-solid fa-gear fa-2x mb-2"></i>
            <p class="mb-0">More settings coming soon (Webhooks, Thresholds, Wallet Rules)</p>
        </div>
    </div>

</div>

<style>
.bg-success-soft { background: rgba(40,167,69,0.12); border: 1px solid rgba(40,167,69,0.2); }
.bg-danger-soft { background: rgba(220,53,69,0.12); border: 1px solid rgba(220,53,69,0.2); }
</style>
@endsection
