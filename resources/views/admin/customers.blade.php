@extends('layouts.app')

@section('title', 'Customer Management - Grocly')

@section('content')
<div class="container" style="padding-top:40px;padding-bottom:40px;">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;">
        <h1 style="font-size:28px;margin:0;">Customer Management</h1>
        <div style="display:flex;gap:12px;">
            <a href="{{ route('admin.dashboard') }}" style="background:var(--primary);color:white;border:none;padding:10px 20px;border-radius:10px;font-weight:600;cursor:pointer;font-size:14px;text-decoration:none;">Back to Dashboard</a>
            <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                @csrf
                <button type="submit" style="background:#DC2626;color:white;border:none;padding:10px 20px;border-radius:10px;font-weight:600;cursor:pointer;font-size:14px;">Logout</button>
            </form>
        </div>
    </div>

    @if(session('status'))
        <div style="background:#ECFDF5;border:1px solid #BBF7D0;padding:12px;border-radius:10px;margin-bottom:16px;">
            {{ session('status') }}
        </div>
    @endif

    @if(session('error'))
        <div style="background:#FEF2F2;border:1px solid #FECACA;padding:12px;border-radius:10px;margin-bottom:16px;">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div style="background:#FEF2F2;border:1px solid #FECACA;padding:12px;border-radius:10px;margin-bottom:16px;">
            {{ $errors->first() }}
        </div>
    @endif

    <div style="display:grid;gap:10px;">
        @forelse($customers as $customer)
            <div style="border:1px solid var(--border);border-radius:12px;padding:14px;display:flex;justify-content:space-between;align-items:center;gap:16px;">
                <div>
                    <div style="font-weight:700;">
                        {{ $customer->firstname }} {{ $customer->lastname }}
                    </div>
                    <div style="font-size:12px;color:var(--text-light);">
                        {{ $customer->email }}
                        @if($customer->phone)
                            · {{ $customer->phone }}
                        @endif
                        @if($customer->customer && $customer->customer->city)
                            · {{ $customer->customer->city }}
                        @endif
                        · <span style="color:{{ $customer->isactive ? '#16A34A' : '#DC2626' }};font-weight:600;">{{ $customer->isactive ? 'Active' : 'Disabled' }}</span>
                    </div>
                </div>
                <div style="display:flex;gap:8px;align-items:center;">
                    <span style="font-size:11px;color:var(--text-light);">ID: {{ $customer->user_id }}</span>
                    <form method="POST" action="{{ route('admin.customers.toggle-status', $customer->user_id) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn-primary btn-sm" style="background:{{ $customer->isactive ? '#DC2626' : '#16A34A' }};min-width:80px;">
                            {{ $customer->isactive ? 'Disable' : 'Enable' }}
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div style="border:1px solid var(--border);border-radius:12px;padding:24px;text-align:center;color:var(--text-light);">
                No customers found.
            </div>
        @endforelse
    </div>

    <div style="margin-top:24px;font-size:12px;color:var(--text-light);text-align:center;">
        Total customers: {{ $customers->count() }}
    </div>
</div>
@endsection
